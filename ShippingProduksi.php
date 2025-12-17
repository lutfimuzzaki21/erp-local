<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\ShippingProduksiModel;
use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\JenisModel;
use App\Models\WarnaModel;
use App\Models\UkuranModel;
use App\Models\SupplierModel;
use App\Models\PembelianModel;
use App\Models\PembelianDetailModel;
use App\Models\BarangKategoriModel;

class ShippingProduksi extends BaseController
{
    protected $shippingProduksiModel;
    protected $barangModel;
    protected $kategoriModel;
    protected $jenisModel;
    protected $warnaModel;
    protected $ukuranModel;
    protected $supplierModel;
    protected $pembelianModel;
    protected $pembelianDetailModel;
    protected $barangKategoriModel;

    public function __construct()
    {
        $this->shippingProduksiModel = new ShippingProduksiModel();
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriModel();
        $this->jenisModel = new JenisModel();
        $this->warnaModel = new WarnaModel();
        $this->ukuranModel = new UkuranModel();
        $this->supplierModel = new SupplierModel();
        $this->pembelianModel = new PembelianModel();
        $this->pembelianDetailModel = new PembelianDetailModel();
        $this->barangKategoriModel = new BarangKategoriModel();
    }

    // List penerimaan barang dari produksi
    public function index()
    {
        if (!hasPermission('view_shipping')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $user = session('user');
        $branchId = $user['branch_id'] ?? session('branch_filter');

        if (!$branchId) {
            return redirect()->to('/inventarisasi/pilih-cabang');
        }

        $data = [
            'shipping' => $this->shippingProduksiModel->getShippingByBranch($branchId)
        ];

        return view('inventarisasi/shipping_produksi/index', $data);
    }

    // Terima barang dari produksi - now with jenis selection
    public function terima($shippingId)
    {
        if (!hasPermission('process_shipping')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $shipping = $this->shippingProduksiModel->select('shipping_produksi.*, data_barang_produksi.nama_barang')
            ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id')
            ->where('shipping_produksi.id', $shippingId)
            ->first();
        if (!$shipping) {
            return redirect()->to(site_url('inventarisasi/shipping-produksi'))->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan'
            ]);
        }

        // Check if already received
        if ($shipping['status'] === 'received') {
            return redirect()->to(site_url('inventarisasi/shipping-produksi'))->with('swal', [
                'icon' => 'warning',
                'title' => 'Sudah Diterima',
                'text' => 'Barang ini sudah diterima sebelumnya'
            ]);
        }

        // Get jenis from POST data (barang_baru or restok)
        $jenis = $this->request->getPost('jenis');
        if (!$jenis) {
            // Show selection form
            $data = [
                'shipping' => $shipping,
                'action' => site_url('inventarisasi/shipping-produksi/terima/' . $shippingId)
            ];
            return view('inventarisasi/shipping_produksi/select_jenis', $data);
        }

        if ($jenis === 'restok') {
            // Create pembelian restok - don't create barang data
            $result = $this->createRestokPembelian($shipping, 'restok');
        } else {
            // Create barang_baru - create master data and barang
            $result = $this->autoCreateBarang($shipping, 'barang_baru');
        }

        if (!$result['success']) {
            return redirect()->to(site_url('inventarisasi/shipping-produksi'))->with('swal', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => $result['message']
            ]);
        }

        // Reduce stock from data_barang_produksi
        $this->reduceDataBarangProduksiStock($shipping['data_barang_produksi_id'], $shipping['qty']);

        // Update shipping status
        $this->shippingProduksiModel->update($shippingId, [
            'status' => 'received',
            'tanggal_terima' => date('Y-m-d H:i:s'),
            'user_terima_id' => session('user')['id']
        ]);

        $message = $jenis === 'restok'
            ? 'Barang restok berhasil diterima. Pembelian telah dibuat.'
            : 'Barang baru berhasil diterima. Master data dan pembelian telah dibuat.';

        // Redirect to resi penerimaan
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => $message
        ]);
        
        return redirect()->to(site_url('inventarisasi/shipping-produksi/resi/' . $shippingId));
    }

    private function autoCreateBarang($shipping, $jenis = 'barang_baru')
    {
        try {
            // Get shipping details with product info
            $shippingDetails = $this->shippingProduksiModel->select('
                shipping_produksi.*,
                data_barang_produksi.nama_barang, data_barang_produksi.hpp,
                data_barang_produksi.msku, data_barang_produksi.sku,
                resep_barang_produksi.warna_id, resep_barang_produksi.ukuran_id,
                resep.nama_barang as nama_resep_master, resep.jenis_id,
                jenis.nama as nama_jenis,
                warna.nama as nama_warna,
                ukuran.nama as nama_ukuran
            ')
            ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id')
            ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
            ->join('resep', 'resep.id = resep_barang_produksi.resep_master_id', 'left')
            ->join('jenis', 'jenis.id = resep.jenis_id', 'left')
            ->join('warna', 'warna.id = resep_barang_produksi.warna_id', 'left')
            ->join('ukuran', 'ukuran.id = resep_barang_produksi.ukuran_id', 'left')
            ->where('shipping_produksi.id', $shipping['id'])
            ->get()->getFirstRow('array');

            if (!$shippingDetails) {
                return ['success' => false, 'message' => 'Data shipping tidak lengkap'];
            }

            // 1. Create master data if needed
            $kategoriId = $this->createOrGetKategori($shippingDetails);
            $jenisId = $this->createOrGetJenis($shippingDetails);
            $warnaId = $this->createOrGetWarna($shippingDetails);
            $ukuranId = $this->createOrGetUkuran($shippingDetails, $jenisId);

            // 1.1. Get kategori from data_barang_produksi if available
            $kategoriFromProduksi = $this->getKategoriFromDataBarangProduksi($shipping['data_barang_produksi_id']);

            // 2. Generate MSKU and SKU
            $msku = $this->generateMSKU($shippingDetails, $jenisId);
            $sku = $this->generateSKU($msku, $warnaId, $ukuranId);

            // 3. Update data_barang_produksi with generated codes
            $db = \Config\Database::connect();
            $db->table('data_barang_produksi')
                ->where('id', $shipping['data_barang_produksi_id'])
                ->update([
                    'msku' => $msku,
                    'sku' => $sku
                ]);

            // 4. Create master barang entry (if doesn't exist)
            $masterBarang = $this->barangModel->where('msku', $msku)->first();
            if (!$masterBarang) {
                $masterBarangId = $this->barangModel->insert([
                    'jenis_barang' => 'master',
                    'msku' => $msku,
                    'sku' => $msku, // Master SKU is same as MSKU
                    'nama' => $shippingDetails['nama_resep_master'] ?? $shippingDetails['nama_barang'],
                    'jenis_id' => $jenisId,
                    'harga_beli' => 0, // Master doesn't have stock
                    'harga_jual' => 0,
                    'stok' => 0,
                    'keterangan' => 'Master item dari produksi',
                    'branch_id' => session('branch_filter'),
                    'user_id' => session('user')['id']
                ]);
            } else {
                $masterBarangId = $masterBarang['id'];
            }

            // 4.1. Add kategori to master barang (barang_kategori table) - use kategori from produksi if available
            $kategoriToUse = !empty($kategoriFromProduksi) ? $kategoriFromProduksi : 'Produksi';
            $this->addKategoriToBarang($masterBarangId, $kategoriToUse);

            // 5. Create variant barang entry (without stock, will be added to pembelian)
            $existingVariant = $this->barangModel->where('sku', $sku)->first();
            if ($existingVariant) {
                $variantBarangId = $existingVariant['id'];
            } else {
                $variantBarangId = $this->barangModel->insert([
                    'jenis_barang' => 'variasi',
                    'parent_id' => $masterBarangId, // Link to master
                    'msku' => $msku, // Same MSKU as master
                    'sku' => $sku, // Unique variant SKU
                    'nama' => $shippingDetails['nama_barang'],
                    'jenis_id' => $jenisId,
                    'warna_id' => $warnaId,
                    'ukuran_id' => $ukuranId,
                    'harga_beli' => $shippingDetails['hpp'] + ($shippingDetails['biaya_layanan'] ?? 0),
                    'harga_jual' => 0, // Will be set by user during pembelian input
                    'stok' => 0, // Stock will be added through pembelian
                    'keterangan' => 'Barang dari produksi',
                    'branch_id' => session('branch_filter'),
                    'user_id' => session('user')['id']
                ]);

                // 5.1. Add kategori to variant barang (inherit from master)
                $this->addKategoriToBarang($variantBarangId, $kategoriFromProduksi);
            }

            // 6. Create pembelian entry with Casandra supplier (ID 69) - this will add stock
            $this->createPembelianEntry($shipping, $shippingDetails, $variantBarangId, $jenis);

            return ['success' => true, 'message' => 'Barang berhasil dibuat'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    private function createOrGetKategori($data)
    {
        // Auto-create kategori "Produksi"
        $kategori = $this->kategoriModel->where('nama', 'Produksi')->first();
        if (!$kategori) {
            return $this->kategoriModel->insert([
                'nama' => 'Produksi',
                'branch_id' => session('branch_filter')
            ]);
        }
        return $kategori['id'];
    }

    private function createOrGetJenis($data)
    {
        $jenisName = $data['nama_jenis'] ?? 'Produksi';
        $jenis = $this->jenisModel->where('nama', $jenisName)->first();
        if (!$jenis) {
            return $this->jenisModel->insert([
                'nama' => $jenisName,
                'branch_id' => session('branch_filter')
            ]);
        }
        return $jenis['id'];
    }

    private function createOrGetWarna($data)
    {
        $warnaName = $data['nama_warna'] ?? 'Default';
        $warna = $this->warnaModel->where('nama', $warnaName)->first();
        if (!$warna) {
            return $this->warnaModel->insert([
                'nama' => $warnaName,
                'kode_hex' => '#000000',
                'branch_id' => session('branch_filter')
            ]);
        }
        return $warna['id'];
    }

    private function createOrGetUkuran($data, $jenisId)
    {
        $ukuranName = $data['nama_ukuran'] ?? 'Default';
        $ukuran = $this->ukuranModel->where('nama', $ukuranName)->where('jenis_id', $jenisId)->first();
        if (!$ukuran) {
            return $this->ukuranModel->insert([
                'jenis_id' => $jenisId,
                'nama' => $ukuranName,
                'branch_id' => session('branch_filter')
            ]);
        }
        return $ukuran['id'];
    }

    private function generateMSKU($data, $jenisId)
    {
        // Use the existing generateMSKUMaster method from BarangModel
        return $this->barangModel->generateMSKUMaster();
    }

    private function generateSKU($msku, $warnaId, $ukuranId)
    {
        // Use the existing generateSKU method from BarangModel with MSKU for variant
        return $this->barangModel->generateSKU(null, $msku);
    }

    private function createPembelianEntry($shipping, $shippingDetails, $barangId, $jenis = 'barang_baru')
    {
        // Generate no_faktur first
        $noFaktur = $this->pembelianModel->generateNoFaktur(session('branch_filter'));

        // Create pembelian header with Casandra supplier (ID 69) - pending for user input
        $pembelianId = $this->pembelianModel->insert([
            'no_faktur' => $noFaktur,
            'tanggal' => date('Y-m-d'),
            'supplier_id' => 69, // Casandra supplier
            'total' => $shipping['qty'] * $shippingDetails['hpp'],
            'status_verifikasi' => 'pending', // Changed to pending for user input
            'tanggal_verifikasi' => null, // Will be set when user approves
            'branch_id' => session('branch_filter'),
            'user_id' => session('user')['id'],
            'keterangan' => 'Barang dari produksi (' . $jenis . ') - ' . $shippingDetails['nama_barang']
        ]);

        // Get the actual barang data to use correct SKU and MSKU
        $barang = $this->barangModel->find($barangId);

        // Create pembelian detail for the variant barang
        $hargaBeli = $shippingDetails['hpp'] + ($shippingDetails['biaya_layanan'] ?? 0);
        $this->pembelianDetailModel->insert([
            'pembelian_id' => $pembelianId,
            'barang_id' => $barangId,
            'supplier_id' => 69, // Casandra supplier
            'sku' => $barang['sku'] ?? $shippingDetails['sku'],
            'sku_supplier' => $barang['sku'] ?? $barang['sku_supplier'] ?? $shippingDetails['sku'],
            'nama_barang' => $shippingDetails['nama_barang'],
            'harga_beli' => $hargaBeli,
            'qty' => $shipping['qty'],
            'subtotal' => $shipping['qty'] * $hargaBeli,
            'jenis_pembelian' => $jenis,
            'msku' => $barang['msku'] ?? $shippingDetails['msku']
        ]);

        // Jika barang baru & bukan master, tambahkan baris master otomatis (qty 0)
        if ($jenis === 'barang_baru') {
            $barang = $this->barangModel->find($barangId);
            if ($barang && ($barang['jenis_barang'] ?? '') !== 'master') {
                $barangMaster = $this->barangModel
                    ->where('msku', $barang['msku'])
                    ->where('jenis_barang', 'master')
                    ->first();

                if ($barangMaster) {
                    $this->pembelianDetailModel->insert([
                        'pembelian_id' => $pembelianId,
                        'barang_id' => $barangMaster['id'],
                        'supplier_id' => 69, // Casandra supplier
                        'sku' => $barangMaster['sku'] ?? null,
                        'sku_supplier' => $barangMaster['sku'] ?? null,
                        'nama_barang' => $barangMaster['nama'] ?? null,
                        'harga_beli' => 0,
                        'qty' => 0,
                        'subtotal' => 0,
                        'jenis_pembelian' => 'barang_master_auto',
                        'msku' => $barang['msku'] ?? null,
                    ]);
                }
            }
        }

        // DON'T add stock to barang here - stock will be added when pembelian is verified
        // This prevents double counting since pembelian verification will add the stock
    }

    private function reduceDataBarangProduksiStock($dataBarangProduksiId, $qty)
    {
        // Get current stock
        $db = \Config\Database::connect();
        $dataBarang = $db->table('data_barang_produksi')->where('id', $dataBarangProduksiId)->get()->getFirstRow('array');

        if ($dataBarang && $dataBarang['stok'] >= $qty) {
            $newStock = $dataBarang['stok'] - $qty;
            $db->table('data_barang_produksi')
                ->where('id', $dataBarangProduksiId)
                ->update(['stok' => $newStock]);
        }
    }

    private function getKategoriFromDataBarangProduksi($dataBarangProduksiId)
    {
        $db = \Config\Database::connect();

        // Get kategori from resep_kategori via resep_master_id
        $kategoriData = $db->table('data_barang_produksi')
            ->select('kategori.nama')
            ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
            ->join('resep', 'resep.id = resep_barang_produksi.resep_master_id', 'left')
            ->join('resep_kategori', 'resep_kategori.resep_id = resep.id', 'left')
            ->join('kategori', 'kategori.id = resep_kategori.kategori_id', 'left')
            ->where('data_barang_produksi.id', $dataBarangProduksiId)
            ->get()
            ->getResultArray();

        return array_column($kategoriData, 'nama');
    }

    private function addKategoriToBarang($barangId, $kategoriNama)
    {
        // Handle multiple kategori if array is passed
        if (is_array($kategoriNama)) {
            foreach ($kategoriNama as $kategori) {
                $this->addSingleKategoriToBarang($barangId, $kategori);
            }
        } else {
            $this->addSingleKategoriToBarang($barangId, $kategoriNama);
        }
    }

    private function addSingleKategoriToBarang($barangId, $kategoriNama)
    {
        // Find or create kategori
        $kategori = $this->kategoriModel->where('nama', $kategoriNama)->first();
        if (!$kategori) {
            $kategoriId = $this->kategoriModel->insert([
                'nama' => $kategoriNama,
                'branch_id' => session('branch_filter')
            ]);
        } else {
            $kategoriId = $kategori['id'];
        }

        // Check if barang already has this kategori
        $db = \Config\Database::connect();
        $existing = $db->table('barang_kategori')
            ->where('barang_id', $barangId)
            ->where('kategori_id', $kategoriId)
            ->get()
            ->getFirstRow('array');

        if (!$existing) {
            // Add kategori to barang
            $db->table('barang_kategori')->insert([
                'barang_id' => $barangId,
                'kategori_id' => $kategoriId
            ]);
        }
    }

    private function createRestokPembelian($shipping, $jenis = 'restok')
    {
        try {
            // Get shipping details with product info
            $shippingDetails = $this->shippingProduksiModel->select('
                shipping_produksi.*,
                data_barang_produksi.nama_barang, data_barang_produksi.hpp,
                data_barang_produksi.msku, data_barang_produksi.sku,
                resep_barang_produksi.warna_id, resep_barang_produksi.ukuran_id,
                resep.nama_barang as nama_resep_master, resep.jenis_id,
                jenis.nama as nama_jenis,
                warna.nama as nama_warna,
                ukuran.nama as nama_ukuran
            ')
            ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id')
            ->join('resep_barang_produksi', 'resep_barang_produksi.id = data_barang_produksi.resep_barang_produksi_id', 'left')
            ->join('resep', 'resep.id = resep_barang_produksi.resep_master_id', 'left')
            ->join('jenis', 'jenis.id = resep.jenis_id', 'left')
            ->join('warna', 'warna.id = resep_barang_produksi.warna_id', 'left')
            ->join('ukuran', 'ukuran.id = resep_barang_produksi.ukuran_id', 'left')
            ->where('shipping_produksi.id', $shipping['id'])
            ->get()->getFirstRow('array');

            if (!$shippingDetails) {
                return ['success' => false, 'message' => 'Data shipping tidak lengkap'];
            }

            // Check if barang exists by SKU
            $existingBarang = $this->barangModel->where('sku', $shippingDetails['sku'])
                                                ->where('branch_id', session('branch_filter'))
                                                ->first();

            if (!$existingBarang) {
                return ['success' => false, 'message' => 'Barang dengan SKU ' . $shippingDetails['sku'] . ' tidak ditemukan di inventaris. Gunakan "Barang Baru" jika ini item baru.'];
            }

            // Generate no_faktur
            $noFaktur = $this->pembelianModel->generateNoFaktur(session('branch_filter'));

            // Create pembelian header with Casandra supplier (ID 69) - pending for user input
            $pembelianId = $this->pembelianModel->insert([
                'no_faktur' => $noFaktur,
                'tanggal' => date('Y-m-d'),
                'supplier_id' => 69, // Casandra supplier
                'total' => $shipping['qty'] * $shippingDetails['hpp'],
                'status_verifikasi' => 'pending', // Changed to pending for user input
                'tanggal_verifikasi' => null, // Will be set when user approves
                'branch_id' => session('branch_filter'),
                'user_id' => session('user')['id'],
                'keterangan' => 'Restok barang dari produksi (' . $jenis . ') - ' . $shippingDetails['nama_barang']
            ]);

            // Create pembelian detail for existing barang
            $hargaBeli = $shippingDetails['hpp'] + ($shippingDetails['biaya_layanan'] ?? 0);
            $this->pembelianDetailModel->insert([
                'pembelian_id' => $pembelianId,
                'barang_id' => $existingBarang['id'],
                'supplier_id' => 69, // Casandra supplier
                'sku' => $existingBarang['sku'],
                'sku_supplier' => $existingBarang['sku'] ?? $existingBarang['sku_supplier'],
                'nama_barang' => $shippingDetails['nama_barang'],
                'harga_beli' => $hargaBeli,
                'qty' => $shipping['qty'],
                'subtotal' => $shipping['qty'] * $hargaBeli,
                'jenis_pembelian' => $jenis,
                'msku' => $existingBarang['msku']
            ]);

            return ['success' => true, 'message' => 'Restok pembelian berhasil dibuat'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Riwayat Penerimaan Barang (Status: received)
    public function riwayat()
    {
        if (!hasPermission('view_riwayat_penerimaan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $user = session('user');
        $branchId = $user['branch_id'] ?? session('branch_filter');

        if (!$branchId) {
            return redirect()->to('/select-branch');
        }

        // Get all received shipments
        $data['shipping'] = $this->shippingProduksiModel->getShippingByBranch($branchId, 'received');

        return view('inventarisasi/shipping_produksi/riwayat', $data);
    }

    // Lihat Resi Penerimaan
    public function resi($id)
    {
        if (!hasPermission('view_resi_penerimaan')) {
            return redirect()->to('/inventarisasi/no-access');
        }
        
        $shipping = $this->shippingProduksiModel
            ->select('shipping_produksi.id,
                      shipping_produksi.data_barang_produksi_id,
                      shipping_produksi.qty,
                      shipping_produksi.biaya_layanan,
                      shipping_produksi.tanggal_kirim,
                      shipping_produksi.tanggal_terima,
                      shipping_produksi.branch_id,
                      shipping_produksi.plant_id,
                      shipping_produksi.user_kirim_id,
                      shipping_produksi.user_terima_id,
                      shipping_produksi.status,
                      shipping_produksi.notes,
                      data_barang_produksi.nama_barang, 
                      data_barang_produksi.sku,
                      data_barang_produksi.msku,
                      data_barang_produksi.hpp,
                      branches.name as branch_name,
                      branches.address as branch_address,
                      plants.name as plant_name,
                      plants.location as plant_address,
                      u1.username as user_kirim_name,
                      u2.username as user_terima_name')
            ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id')
            ->join('branches', 'branches.id = shipping_produksi.branch_id')
            ->join('plants', 'plants.id = shipping_produksi.plant_id')
            ->join('users u1', 'u1.id = shipping_produksi.user_kirim_id', 'left')
            ->join('users u2', 'u2.id = shipping_produksi.user_terima_id', 'left')
            ->where('shipping_produksi.id', $id)
            ->where('shipping_produksi.branch_id', session('branch_filter'))
            ->first();

        if (!$shipping) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan'
            ]);
        }

        if ($shipping['status'] !== 'received') {
            return redirect()->back()->with('swal', [
                'icon' => 'warning',
                'title' => 'Belum Diterima',
                'text' => 'Resi penerimaan hanya tersedia untuk barang yang sudah diterima'
            ]);
        }

        $data = ['shipping' => $shipping];
        return view('inventarisasi/shipping_produksi/resi', $data);
    }
}