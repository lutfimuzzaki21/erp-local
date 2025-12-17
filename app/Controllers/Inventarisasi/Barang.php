<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangLogModel;
use App\Models\KategoriModel;
use App\Models\JenisModel;
use App\Models\SupplierModel;
use App\Models\WarnaModel;
use App\Models\UkuranModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class Barang extends BaseController
{
    protected $barangModel;
    protected $logModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->logModel    = new BarangLogModel();
    }

    public function index()
    {
        if (!hasPermission('view_barang')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $kategori = (new KategoriModel())->findAll();
        $jenis    = (new JenisModel())->findAll();
        $warna    = (new WarnaModel())->findAll();
        $ukuran   = (new UkuranModel())->findAll();

        $filter   = $this->request->getGet();
        $query    = $this->barangModel->withRelations();

        // ✅ filter branch
        $branchId = session('branch_filter');
        if ($branchId) {
            $query->where('barang.branch_id', $branchId);
        }

        if (!empty($filter['kategori'])) {
            $query->join('barang_kategori', 'barang_kategori.barang_id = barang.id')
                  ->where('barang_kategori.kategori_id', $filter['kategori'])
                  ->groupBy('barang.id'); // To avoid duplicates
        }
        if (!empty($filter['jenis']))    $query->where('barang.jenis_id', $filter['jenis']);
        if (!empty($filter['warna']))    $query->where('barang.warna_id', $filter['warna']);
        if (!empty($filter['ukuran']))   $query->where('barang.ukuran_id', $filter['ukuran']);
        // Handle filter stok dengan master variasi
        // Handle filter fitur stok_variasi_master (checkbox terpisah)
        if (!empty($filter['stok_variasi_master']) && $filter['stok_variasi_master'] === 'master_variasi') {
            // Cari semua variasi yang memiliki stok > 0, lalu tampilkan master + variasi tersebut
            $db = \Config\Database::connect();
            $builder = $db->table('barang');
            $variasiWithStock = $builder
                ->select('barang.id, barang.parent_id')
                ->where('barang.jenis_barang', 'variasi')
                ->where('barang.stok >', 0)
                ->where('barang.parent_id IS NOT NULL')
                ->get()
                ->getResultArray();

            $allIds = [];
            foreach ($variasiWithStock as $variasi) {
                $allIds[] = $variasi['id']; // ID variasi
            }

            // Tambahkan master IDs secara terpisah untuk memastikan master muncul
            $masterIds = array_unique(array_column($variasiWithStock, 'parent_id'));
            $allIds = array_merge($allIds, array_filter($masterIds));

            if (!empty($allIds)) {
                $query->whereIn('barang.id', array_unique($allIds));
            } else {
                // Jika tidak ada data, tampilkan query kosong
                $query->where('barang.id', 0);
            }
        } elseif (!empty($filter['stok'])) {
            if ($filter['stok'] === '=0') $query->where('barang.stok', 0);
            elseif ($filter['stok'] === '>0') $query->where('barang.stok >', 0);
        }

        // ✅ filter status
        if (empty($filter['status']) || $filter['status'] === 'aktif') {
            $query->where('barang.hidden', 0);
        } elseif ($filter['status'] === 'hidden') {
            $query->where('barang.hidden', 1);
        }

        // ✅ filter keyword
        if (!empty($filter['keyword'])) {
            $keyword = $filter['keyword'];
            $query->groupStart()
                ->like('barang.nama', $keyword)
                ->orLike('barang.sku', $keyword)
                ->orLike('barang.msku', $keyword)
                ->groupEnd();
        }

        // Handle sorting by created_at
        if (!empty($filter['sort_created'])) {
            if ($filter['sort_created'] === 'terbaru') {
                $query->orderBy('barang.created_at', 'DESC');
            } elseif ($filter['sort_created'] === 'terlama') {
                $query->orderBy('barang.created_at', 'ASC');
            }
        }

        // Handle per-page setting
        $perPageOptions = [20, 50, 100, 200];
        $perPage = (int) ($filter['per_page'] ?? 20);
        if (!in_array($perPage, $perPageOptions)) {
            $perPage = 20; // default
        }

        $barangData = $query->paginate($perPage, 'barang');

        // Jika menggunakan filter stok_variasi_master, urutkan berdasarkan parent_id
        if (!empty($filter['stok_variasi_master'])) {
            // Debug: cek data sebelum sorting
            // file_put_contents('debug_before.txt', print_r($barangData, true));

            // Urutkan data berdasarkan parent_id untuk mengelompokkan master dan variasi
            usort($barangData, function($a, $b) {
                // Untuk variasi, gunakan parent_id sebagai grup
                // Untuk master, gunakan id sendiri sebagai grup
                $aGroup = ($a['jenis_barang'] === 'variasi') ? ($a['parent_id'] ?? $a['id']) : $a['id'];
                $bGroup = ($b['jenis_barang'] === 'variasi') ? ($b['parent_id'] ?? $b['id']) : $b['id'];

                if ($aGroup !== $bGroup) {
                    return $aGroup <=> $bGroup;
                }

                // Dalam grup yang sama, master dulu (id yang sama dengan grup), lalu variasi
                if ($a['jenis_barang'] === 'master') return -1;
                if ($b['jenis_barang'] === 'master') return 1;

                // Variasi urut berdasarkan ID
                return $a['id'] <=> $b['id'];
            });

            // Debug: cek data setelah sorting
            // file_put_contents('debug_after.txt', print_r($barangData, true));
        }

        // Load categories for each barang
        foreach ($barangData as &$b) {
            $kategoriList = $this->barangModel->getKategori($b['id']);
            if (!empty($kategoriList)) {
                $b['kategori_nama'] = implode(', ', array_column($kategoriList, 'nama'));
            } else {
                // Fallback to old kategori_id for backward compatibility
                if (!empty($b['kategori_id'])) {
                    $kategoriModel = new \App\Models\KategoriModel();
                    $oldKategori = $kategoriModel->find($b['kategori_id']);
                    $b['kategori_nama'] = $oldKategori ? $oldKategori['nama'] : '-';
                } else {
                    $b['kategori_nama'] = '-';
                }
            }
        }

        $data['barang']         = $barangData;
        $data['pager']          = $this->barangModel->pager;

        // Ensure pager has the correct per-page setting
        if ($data['pager'] && method_exists($data['pager'], 'setPerPage')) {
            $data['pager']->setPerPage($perPage);
        }
        $data['kategori']       = $kategori;
        $data['jenis']          = $jenis;
        $data['warna']          = $warna;
        $data['ukuran']         = $ukuran;
        $data['filter']         = $filter;
        $data['per_page']       = $perPage;
        $data['perPageOptions'] = $perPageOptions;

        return view('inventarisasi/barang/index', $data);
    }

    public function create()
    {
        if (!hasPermission('create_barang')) {
            return redirect()->to('/inventarisasi/barang')->with('error', 'Anda tidak memiliki akses untuk membuat barang.');
        }

        $kategori = (new KategoriModel())->findAll();
        $jenis    = (new JenisModel())->findAll();
        $supplier = (new SupplierModel())->findAll();
        $warna    = (new WarnaModel())->findAll();
        $ukuran   = (new UkuranModel())->findAll();
        $masters  = $this->barangModel->where('jenis_barang','master')->findAll();
        $msku     = $this->barangModel->generateMSKUMaster();

        return view('inventarisasi/barang/create', compact(
            'kategori','jenis','supplier','warna','ukuran','masters','msku'
        ));
    }

    public function storeMaster()
    {
        $data = $this->request->getPost();
        $msku = $this->barangModel->generateMSKUMaster();

        $data['jenis_barang'] = 'master';
        $data['msku']         = $msku;
        $data['sku']          = $msku;
        $data['branch_id']    = session('branch_filter');

        // Bersihkan field yang kosong untuk foreign key
        if (empty($data['warna_id']) || $data['warna_id'] === '') {
            $data['warna_id'] = null;
        }
        if (empty($data['ukuran_id']) || $data['ukuran_id'] === '') {
            $data['ukuran_id'] = null;
        }
        if (empty($data['supplier_id']) || $data['supplier_id'] === '') {
            $data['supplier_id'] = null;
        }

        $id = $this->barangModel->insert($data);

        // Handle kategori
        $kategoriIds = $this->request->getPost('kategori_ids');
        if (is_string($kategoriIds)) {
            $kategoriIds = json_decode($kategoriIds, true) ?? [];
        } elseif (!is_array($kategoriIds)) {
            $kategoriIds = [$kategoriIds]; // Convert single value to array
        }
        // Filter out empty values
        $kategoriIds = array_filter($kategoriIds);

        if (!empty($kategoriIds)) {
            $barangKategoriModel = new \App\Models\BarangKategoriModel();
            $barangKategoriModel->setKategoriForBarang($id, $kategoriIds);
        }

        $this->logModel->insert([
            'barang_id' => $id,
            'aksi'      => 'create',
            'stok_awal' => 0,
            'stok_akhir'=> 0,
            'user_id'   => $this->currentUserId(),
            'keterangan'=> 'Barang Master ditambahkan'
        ]);

        // Return JSON response untuk AJAX
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Barang Master berhasil ditambahkan!',
            'master_id' => $id,
            'master_nama' => $data['nama'],
            'master_msku' => $msku,
            'jenis_id' => $data['jenis_id']
        ]);
    }

    public function storeVariasi()
    {
        $data   = $this->request->getPost();
        $master = $this->barangModel->find($data['parent_id']);
        if (!$master) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Master tidak ditemukan'
            ]);
        }

        $data['jenis_barang'] = 'variasi';
        $data['msku']         = $master['msku'];
        $data['sku']          = $this->barangModel->generateSKU(null, $master['msku']);
        $data['jenis_id']     = $master['jenis_id'];
        $data['supplier_id']  = $master['supplier_id'];
        $data['sku_supplier'] = $master['sku_supplier'];
        $data['deskripsi']    = $master['deskripsi'];
        $data['berat']        = $master['berat'];
        $data['panjang']      = $master['panjang'];
        $data['lebar']        = $master['lebar'];
        $data['tinggi']       = $master['tinggi'];
        $data['tags']         = $master['tags'];
        
        // Bersihkan field yang kosong untuk foreign key
        if (empty($data['warna_id']) || $data['warna_id'] === '') {
            $data['warna_id'] = null;
        }
        if (empty($data['ukuran_id']) || $data['ukuran_id'] === '') {
            $data['ukuran_id'] = null;
        }
        
        // Build nama dengan prefix warna dan ukuran (jika ada)
        $prefix = '';
        if (!empty($data['warna_id'])) {
            $warna = (new WarnaModel())->find($data['warna_id']);
            $prefix .= $warna['nama'] ?? '';
        }
        if (!empty($data['ukuran_id'])) {
            $ukuran = (new UkuranModel())->find($data['ukuran_id']);
            $prefix .= ($prefix ? ' ' : '') . ($ukuran['nama'] ?? '');
        }
        
        $data['nama'] = $master['nama'] . ($prefix ? ' ' . $prefix : '');
        $data['branch_id'] = session('branch_filter');

        $id = $this->barangModel->insert($data);

        // Handle kategori (can be overridden for variasi)
        $kategoriIds = $this->request->getPost('kategori_ids');
        if (is_string($kategoriIds)) {
            $kategoriIds = json_decode($kategoriIds, true) ?? [];
        } elseif (!is_array($kategoriIds)) {
            $kategoriIds = [$kategoriIds]; // Convert single value to array
        }
        // Filter out empty values
        $kategoriIds = array_filter($kategoriIds);

        if (!empty($kategoriIds)) {
            $barangKategoriModel = new \App\Models\BarangKategoriModel();
            $barangKategoriModel->setKategoriForBarang($id, $kategoriIds);
        } else {
            // Copy categories from master if none specified
            $masterKategoriIds = $this->barangModel->getKategoriIds($master['id']);
            if (!empty($masterKategoriIds)) {
                $barangKategoriModel = new \App\Models\BarangKategoriModel();
                $barangKategoriModel->setKategoriForBarang($id, $masterKategoriIds);
            }
        }

        $this->logModel->insert([
            'barang_id' => $id,
            'aksi'      => 'create',
            'stok_awal' => 0,
            'stok_akhir'=> 0,
            'user_id'   => $this->currentUserId(),
            'keterangan'=> 'Barang Variasi ditambahkan'
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Barang Variasi berhasil ditambahkan!',
            'variasi_nama' => $data['nama']
        ]);
    }

    public function storeSingle()
    {
        $data = $this->request->getPost();
        $msku = $this->barangModel->generateMSKUMaster();

        $data['jenis_barang'] = 'single';
        $data['msku']         = $msku;
        $data['sku']          = $msku;
        $data['nama']         = $data['nama'] ?: $data['nama_prefix'];
        $data['branch_id']    = session('branch_filter');

        // Bersihkan field yang kosong untuk foreign key
        if (empty($data['warna_id']) || $data['warna_id'] === '') {
            $data['warna_id'] = null;
        }
        if (empty($data['ukuran_id']) || $data['ukuran_id'] === '') {
            $data['ukuran_id'] = null;
        }
        if (empty($data['supplier_id']) || $data['supplier_id'] === '') {
            $data['supplier_id'] = null;
        }

        $id = $this->barangModel->insert($data);

        // Handle kategori
        $kategoriIds = $this->request->getPost('kategori_ids');
        if (is_string($kategoriIds)) {
            $kategoriIds = json_decode($kategoriIds, true) ?? [];
        } elseif (!is_array($kategoriIds)) {
            $kategoriIds = [$kategoriIds]; // Convert single value to array
        }
        // Filter out empty values
        $kategoriIds = array_filter($kategoriIds);

        if (!empty($kategoriIds)) {
            $barangKategoriModel = new \App\Models\BarangKategoriModel();
            $barangKategoriModel->setKategoriForBarang($id, $kategoriIds);
        }

        $this->logModel->insert([
            'barang_id' => $id,
            'aksi'      => 'create',
            'stok_awal' => 0,
            'stok_akhir'=> 0,
            'user_id'   => $this->currentUserId(),
            'keterangan'=> 'Barang Single ditambahkan'
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Barang Single berhasil ditambahkan!'
        ]);
    }

    public function getUkuranByJenis($jenisId)
    {
        $ukuranModel = new \App\Models\UkuranModel();
        $ukuran = $ukuranModel->where('jenis_id', $jenisId)->findAll();
        return $this->response->setJSON($ukuran);
    }

    private function getPrefix($data)
    {
        return $this->buildVariasiSuffix($data['warna_id'] ?? null, $data['ukuran_id'] ?? null);
    }

    public function edit($id)
    {
        if (!hasPermission('edit_barang')) {
            return redirect()->to('/inventarisasi/barang')->with('error', 'Anda tidak memiliki akses untuk mengedit barang.');
        }

        // Debug: Cek ID yang diterima
        log_message('debug', "ID yang diminta untuk edit: " . $id);
        
        // Cek apakah ID valid
        if (!is_numeric($id) || $id <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("ID barang tidak valid");
        }
        
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");
        }

        // Debug: Log data barang yang ditemukan
        log_message('debug', "Data barang ditemukan: ID=" . $barang['id'] . ", Nama=" . $barang['nama'] . ", Jenis=" . $barang['jenis_barang']);
        
        // Tambahan debug sementara - hapus setelah masalah teratasi
        echo "<div style='background: yellow; padding: 10px; margin: 10px;'>";
        echo "<strong>DEBUG INFO:</strong><br>";
        echo "ID yang diminta: " . $id . "<br>";
        echo "ID barang ditemukan: " . $barang['id'] . "<br>";
        echo "Nama barang: " . $barang['nama'] . "<br>";
        echo "Jenis barang: " . $barang['jenis_barang'] . "<br>";
        if ($barang['jenis_barang'] === 'variasi') {
            echo "Parent ID: " . ($barang['parent_id'] ?? 'NULL') . "<br>";
        }
        echo "</div>";

        $kategori = (new KategoriModel())->findAll();
        $jenis    = (new JenisModel())->findAll();
        $supplier = (new SupplierModel())->findAll();
        $warna    = (new WarnaModel())->findAll();
        
        // Untuk variasi, load ukuran berdasarkan jenis dari master
        $ukuran = [];
        if ($barang['jenis_barang'] === 'variasi') {
            if (!empty($barang['parent_id'])) {
                $master = $this->barangModel->find($barang['parent_id']);
                if ($master && !empty($master['jenis_id'])) {
                    $ukuran = (new UkuranModel())->where('jenis_id', $master['jenis_id'])->findAll();
                }
            } else {
                // MASALAH: Parent ID NULL untuk barang variasi
                log_message('error', "Barang variasi ID {$barang['id']} tidak memiliki parent_id");
                
                // Coba cari master berdasarkan MSKU yang sama
                $masterByMsku = $this->barangModel
                    ->where('msku', $barang['msku'])
                    ->where('jenis_barang', 'master')
                    ->first();
                    
                if ($masterByMsku) {
                    log_message('info', "Menemukan master dengan MSKU yang sama: " . $masterByMsku['id']);
                    // Update parent_id otomatis
                    $this->barangModel->update($barang['id'], ['parent_id' => $masterByMsku['id']]);
                    $barang['parent_id'] = $masterByMsku['id'];
                    
                    $ukuran = (new UkuranModel())->where('jenis_id', $masterByMsku['jenis_id'])->findAll();
                } else {
                    // Jika tidak ditemukan master, load semua ukuran atau berdasarkan jenis_id saat ini
                    if (!empty($barang['jenis_id'])) {
                        $ukuran = (new UkuranModel())->where('jenis_id', $barang['jenis_id'])->findAll();
                    } else {
                        $ukuran = (new UkuranModel())->findAll();
                    }
                }
            }
        } elseif (!empty($barang['jenis_id'])) {
            $ukuran = (new UkuranModel())->where('jenis_id', $barang['jenis_id'])->findAll();
        } else {
            $ukuran = (new UkuranModel())->findAll();
        }
        
        $masters = $this->barangModel->where('jenis_barang', 'master')->findAll();
        
        // Untuk barang variasi, cari master yang sesuai berdasarkan MSKU
        if ($barang['jenis_barang'] === 'variasi') {
            $correctMaster = null;
            
            // 1. Cari berdasarkan parent_id jika ada
            if (!empty($barang['parent_id'])) {
                $correctMaster = $this->barangModel->find($barang['parent_id']);
            }
            
            // 2. Jika tidak ada parent_id atau parent tidak ditemukan, cari berdasarkan MSKU
            if (!$correctMaster) {
                $correctMaster = $this->barangModel
                    ->where('msku', $barang['msku'])
                    ->where('jenis_barang', 'master')
                    ->first();
                    
                // Update parent_id jika master ditemukan
                if ($correctMaster) {
                    $this->barangModel->update($barang['id'], ['parent_id' => $correctMaster['id']]);
                    $barang['parent_id'] = $correctMaster['id'];
                    log_message('info', "Auto-updated parent_id untuk barang variasi ID {$barang['id']} -> master ID {$correctMaster['id']}");
                }
            }
            
            // Debug info untuk master yang benar
            if ($correctMaster) {
                echo "<div style='background: lightgreen; padding: 5px; margin: 5px;'>";
                echo "<strong>Master yang benar ditemukan:</strong><br>";
                echo "Master ID: " . $correctMaster['id'] . "<br>";
                echo "Master MSKU: " . $correctMaster['msku'] . "<br>";
                echo "Master Nama: " . $correctMaster['nama'] . "<br>";
                echo "</div>";
            }
        }

        // Get selected kategori IDs for this barang
        $selectedKategoriIds = $this->barangModel->getKategoriIds($barang['id']);
        $barang['selected_kategori_ids'] = $selectedKategoriIds;

        return view('inventarisasi/barang/edit', compact('barang', 'kategori', 'jenis', 'supplier', 'warna', 'ukuran', 'masters'));
    }

    public function show($id)
    {
        $barang = $this->barangModel->withRelations()->find($id);
        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");
        }

        // Get categories
        $kategoriList = $this->barangModel->getKategori($barang['id']);
        $barang['kategori_nama'] = !empty($kategoriList) ? implode(', ', array_column($kategoriList, 'nama')) : '-';

        // Get photo links
        $barang['photo_links'] = $this->barangModel->getPhotoLinks($barang['id']);

        return view('inventarisasi/barang/show', compact('barang'));
    }

    public function update($id)
    {
        if (!hasPermission('edit_barang')) {
            return redirect()->to('/inventarisasi/barang')->with('error', 'Anda tidak memiliki akses untuk mengupdate barang.');
        }

        $barang = $this->barangModel->find($id);
        if (!$barang) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");

        $jenisBarang = $this->request->getPost('jenis_barang');
        $data        = $this->request->getPost();

        // Bersihkan field yang kosong untuk foreign key
        if (empty($data['warna_id']) || $data['warna_id'] === '') {
            $data['warna_id'] = null;
        }
        if (empty($data['ukuran_id']) || $data['ukuran_id'] === '') {
            $data['ukuran_id'] = null;
        }
        if (empty($data['supplier_id']) || $data['supplier_id'] === '') {
            $data['supplier_id'] = null;
        }

        if ($jenisBarang === 'variasi') {
            $master = $this->barangModel->find($data['parent_id']);
            if (!$master) {
                return redirect()->back()->with('swal', [
                    'icon' => 'error',
                    'title' => 'Error',
                    'text' => 'Master barang tidak ditemukan'
                ]);
            }

            // Inherit data dari master
            $data['msku']         = $master['msku'];
            $data['jenis_id']     = $master['jenis_id'];
            $data['supplier_id']  = $master['supplier_id'];
            $data['sku_supplier'] = $master['sku_supplier'];
            $data['deskripsi']    = $master['deskripsi'];
            $data['berat']        = $master['berat'];
            $data['panjang']      = $master['panjang'];
            $data['lebar']        = $master['lebar'];
            $data['tinggi']       = $master['tinggi'];
            $data['tags']         = $master['tags'];
            
            // Build nama variasi dengan format: Nama Master + Warna + Ukuran
            $namaVariasi = $master['nama'];
            $suffix = $this->buildVariasiSuffix($data['warna_id'] ?? null, $data['ukuran_id'] ?? null);
            
            if ($suffix) {
                $namaVariasi .= ' ' . $suffix;
            }
            
            $data['nama'] = $namaVariasi;
            
        } elseif ($jenisBarang === 'single') {
            // Untuk single, gunakan nama yang diinput + suffix warna/ukuran jika ada
            $baseName = $data['nama'] ?? $barang['nama'];
            $suffix = $this->buildVariasiSuffix($data['warna_id'] ?? null, $data['ukuran_id'] ?? null);
            
            if ($suffix) {
                // Hapus suffix lama jika ada
                $baseName = $this->removeExistingSuffix($baseName);
                $data['nama'] = $baseName . ' ' . $suffix;
            } else {
                $data['nama'] = $baseName;
            }
        }

        // Pastikan branch_id tetap sama
        $data['branch_id'] = $barang['branch_id'];

        // Handle Admin Stock Update
        $userRole = session('user')['role'] ?? 'user';
        $stokUpdated = false;
        
        if (in_array($userRole, ['admin', 'owner']) && isset($data['stok'])) {
            // Validate stok value
            $newStok = (int) $data['stok'];
            if ($newStok < 0) {
                return redirect()->back()->with('swal', [
                    'icon' => 'error',
                    'title' => 'Error',
                    'text' => 'Stok tidak boleh negatif'
                ]);
            }
            
            // Check if stok actually changed
            if ($newStok != $barang['stok']) {
                $stokUpdated = true;
                $data['stok'] = $newStok;
            } else {
                // Remove stok from data if unchanged (to avoid unnecessary update)
                unset($data['stok']);
            }
        } else {
            // Non-admin users cannot update stok
            unset($data['stok']);
        }

        // Handle kategori for all types
        $kategoriIds = $this->request->getPost('kategori_ids');
        if (is_string($kategoriIds)) {
            $kategoriIds = json_decode($kategoriIds, true) ?? [];
        } elseif (!is_array($kategoriIds)) {
            $kategoriIds = [$kategoriIds]; // Convert single value to array
        }
        // Filter out empty values
        $kategoriIds = array_filter($kategoriIds);
        // Save kategori relationships
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        $barangKategoriModel->setKategoriForBarang($id, $kategoriIds);

        // If this is a master barang, update all variations with the same MSKU
        if ($jenisBarang === 'master') {
            $variations = $this->barangModel
                ->where('msku', $barang['msku'])
                ->where('jenis_barang', 'variasi')
                ->findAll();

            if (!empty($variations)) {
                log_message('info', "Updating " . count($variations) . " variations for master MSKU: {$barang['msku']}");

                // Update kategori for all variations to match master
                foreach ($variations as $variation) {
                    $barangKategoriModel->setKategoriForBarang($variation['id'], $kategoriIds);

                    // Log the update
                    $this->logModel->insert([
                        'barang_id'  => $variation['id'],
                        'aksi'       => 'sync_with_master',
                        'stok_awal'  => $variation['stok'],
                        'stok_akhir' => $variation['stok'],
                        'user_id'    => $this->currentUserId(),
                        'keterangan' => 'Sync kategori dengan master (MSKU: ' . $barang['msku'] . ')'
                    ]);
                }

                // Update jenis_id for all variations to match master
                if (isset($data['jenis_id']) && $data['jenis_id'] !== $barang['jenis_id']) {
                    foreach ($variations as $variation) {
                        $this->barangModel->update($variation['id'], ['jenis_id' => $data['jenis_id']]);

                        // Log the jenis update
                        $this->logModel->insert([
                            'barang_id'  => $variation['id'],
                            'aksi'       => 'sync_jenis_with_master',
                            'stok_awal'  => $variation['stok'],
                            'stok_akhir' => $variation['stok'],
                            'user_id'    => $this->currentUserId(),
                            'keterangan' => 'Sync jenis dengan master (MSKU: ' . $barang['msku'] . ')'
                        ]);
                    }
                }
            }
        }

        // Handle photo_links
        $photoLinks = $this->request->getPost('photo_links');
        if (is_array($photoLinks)) {
            // Filter out empty links
            $photoLinks = array_filter($photoLinks, function($link) {
                return !empty(trim($link));
            });
            // Re-index array
            $photoLinks = array_values($photoLinks);
            $data['photo_links'] = json_encode($photoLinks);
        }

        // Hapus field yang tidak boleh diupdate
        unset($data['_token']); // CSRF token
        unset($data['photo_links']); // Remove from data array since we handle it separately

        $this->barangModel->update($id, $data);

        // Log the update
        $this->logModel->insert([
            'barang_id' => $id,
            'aksi'      => 'update',
            'stok_awal' => $barang['stok'],
            'stok_akhir'=> $stokUpdated ? $data['stok'] : $barang['stok'],
            'user_id'   => $this->currentUserId(),
            'keterangan'=> $stokUpdated
                ? 'Update data barang ' . $jenisBarang . ' + update stok dari ' . $barang['stok'] . ' ke ' . $data['stok']
                : 'Update data barang ' . $jenisBarang
        ]);

        $message = 'Data barang berhasil diperbarui';

        // Add info about synced variations if this was a master update
        if ($jenisBarang === 'master') {
            $variationCount = $this->barangModel
                ->where('msku', $barang['msku'])
                ->where('jenis_barang', 'variasi')
                ->countAllResults();

            if ($variationCount > 0) {
                $message .= " ($variationCount variasi dengan MSKU yang sama telah disinkronkan)";
            }
        }

        return redirect()->to('/inventarisasi/barang')->with('swal', [
            'icon'=>'success',
            'title'=>'Berhasil',
            'text'=>$message
        ]);
    }

    private function buildVariasiSuffix($warnaId, $ukuranId)
    {
        $suffix = '';
        
        if (!empty($warnaId)) {
            $warna = (new WarnaModel())->find($warnaId);
            if ($warna) {
                $suffix .= $warna['nama'];
            }
        }
        
        if (!empty($ukuranId)) {
            $ukuran = (new UkuranModel())->find($ukuranId);
            if ($ukuran) {
                $suffix .= ($suffix ? ' ' : '') . $ukuran['nama'];
            }
        }
        
        return trim($suffix);
    }

    private function removeExistingSuffix($nama)
    {
        // Implementasi sederhana: hapus 2 kata terakhir jika mengandung warna/ukuran
        // Ini bisa diperbaiki dengan logic yang lebih sophisticated jika diperlukan
        $words = explode(' ', $nama);
        if (count($words) > 2) {
            // Ambil hanya 2 kata pertama (asumsi nama dasar max 2 kata)
            return implode(' ', array_slice($words, 0, -2));
        }
        return $nama;
    }

    public function delete($id)
    {
        if (!hasPermission('delete_barang')) {
            return redirect()->to('/inventarisasi/barang')->with('error', 'Anda tidak memiliki akses untuk menghapus barang.');
        }

        $barang = $this->barangModel->find($id);
        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");
        }

        // Check user role for stock > 0 deletion
        $userRole = session('user')['role'] ?? 'user';
        if ($barang['stok'] > 0 && !in_array($userRole, ['admin', 'owner'])) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Tidak Dapat Dihapus',
                'text' => 'Barang dengan stok > 0 hanya dapat dihapus oleh Admin atau Owner.'
            ]);
        }

        // Check if this is a master barang with variations
        if ($barang['jenis_barang'] === 'master') {
            $variations = $this->barangModel
                ->where('msku', $barang['msku'])
                ->where('jenis_barang', 'variasi')
                ->findAll();

            if (!empty($variations)) {
                return redirect()->back()->with('swal', [
                    'icon' => 'error',
                    'title' => 'Tidak Dapat Dihapus',
                    'text' => 'Master barang dengan variasi tidak dapat dihapus. Hapus semua variasi terlebih dahulu.'
                ]);
            }
        }

        // For variations, check if there are related pembelian/pembelian_detail records
        if ($barang['jenis_barang'] === 'variasi') {
            $pembelianDetailModel = new \App\Models\PembelianDetailModel();
            $relatedPembelian = $pembelianDetailModel->where('barang_id', $id)->findAll();

            if (!empty($relatedPembelian)) {
                return redirect()->back()->with('swal', [
                    'icon' => 'error',
                    'title' => 'Tidak Dapat Dihapus',
                    'text' => 'Barang variasi dengan transaksi pembelian tidak dapat dihapus.'
                ]);
            }
        }

        // Delete related records first to avoid foreign key constraints
        // Delete from barang_kategori
        $db = \Config\Database::connect();
        $db->table('barang_kategori')->where('barang_id', $id)->delete();

        // Delete from barang_log (will cascade if set up properly)
        $this->logModel->where('barang_id', $id)->delete();

        // Finally delete the barang
        $this->barangModel->delete($id);

        // Preserve current filters and redirect back to the same filtered page
        $currentUrl = $_SERVER['HTTP_REFERER'] ?? '/inventarisasi/barang';
        return redirect()->to($currentUrl)->with('swal', [
            'icon'=>'success',
            'title'=>'Berhasil',
            'text'=>'Data barang berhasil dihapus'
        ]);
    }

    public function nextSku($masterId)
    {
        $master = $this->barangModel->find($masterId);
        if(!$master) return $this->response->setJSON(['sku'=>'']);

        // Generate SKU with MSKU reference for variants
        $nextSku = $this->barangModel->generateSKU(null, $master['msku']);

        return $this->response->setJSON(['sku'=>$nextSku]);
    }

    private function currentUserId()
    {
        $id = session('user.id');
        if (!$id) return null;

        $user = (new \App\Models\UserModel())->find($id);
        return $user ? $id : null;
    }

    public function hide($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");
        }

        $this->barangModel->update($id, ['hidden' => 1]);

        $this->logModel->insert([
            'barang_id'  => $id,
            'aksi'       => 'hide',
            'stok_awal'  => $barang['stok'],
            'stok_akhir' => $barang['stok'],
            'user_id'    => $this->currentUserId(),
            'keterangan' => 'Barang disembunyikan'
        ]);

        return redirect()->to('/inventarisasi/barang')->with('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Barang berhasil disembunyikan'
        ]);
    }

    public function unhide($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang tidak ditemukan");
        }

        $this->barangModel->update($id, ['hidden' => 0]);

        $this->logModel->insert([
            'barang_id'  => $id,
            'aksi'       => 'unhide',
            'stok_awal'  => $barang['stok'],
            'stok_akhir' => $barang['stok'],
            'user_id'    => $this->currentUserId(),
            'keterangan' => 'Barang ditampilkan kembali'
        ]);

        return redirect()->to('/inventarisasi/barang')->with('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Barang berhasil ditampilkan kembali'
        ]);
    }

    public function import()
    {
        // Increase execution time for large imports
        set_time_limit(300);

        $file = $this->request->getFile('file_import');
        if (!$file->isValid()) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'File tidak valid'
            ]);
        }

        $ext = $file->getClientExtension();
        if ($ext === 'xlsx') {
            $reader = new Xlsx();
        } else {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'Format file harus XLSX'
            ]);
        }

        $spreadsheet = $reader->load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        // ambil semua master utk validasi
        $kategoriModel = new KategoriModel();
        $jenisModel    = new JenisModel();
        $supplierModel = new SupplierModel();
        $warnaModel    = new WarnaModel();
        $ukuranModel   = new UkuranModel();

        foreach ($sheet as $i => $row) {
            if ($i == 0) continue; // header
            if (empty($row[0])) continue; // kosong

            $kategoriId = !empty($row[4]) && $kategoriModel->find($row[4]) ? $row[4] : null;
            $jenisId    = !empty($row[5]) && $jenisModel->find($row[5]) ? $row[5] : null;
            $supplierId = !empty($row[6]) && $supplierModel->find($row[6]) ? $row[6] : null;
            $warnaId    = !empty($row[7]) && $warnaModel->find($row[7]) ? $row[7] : null;
            $ukuranId   = !empty($row[8]) && $ukuranModel->find($row[8]) ? $row[8] : null;

            $data = [
                'branch_id'   => session('branch_filter'),
                'jenis_barang'=> $row[0],
                'msku'        => $row[1],
                'sku'         => $row[2],
                'nama'        => $row[3],
                'kategori_id' => $kategoriId,
                'jenis_id'    => $jenisId,
                'supplier_id' => $supplierId,
                'warna_id'    => $warnaId,
                'ukuran_id'   => $ukuranId,
                'harga_beli'  => $row[9],
                'harga_jual'  => $row[10],
                'stok'        => $row[11],
                'deskripsi'   => $row[12],
            ];

            $id = $this->barangModel->insert($data);

            $this->logModel->insert([
                'barang_id' => $id,
                'aksi'      => 'import',
                'stok_awal' => 0,
                'stok_akhir'=> $data['stok'],
                'user_id'   => $this->currentUserId(),
                'keterangan'=> 'Barang diimport'
            ]);
        }

        return redirect()->to('/inventarisasi/barang')->with('swal', [
            'icon'=>'success','title'=>'Berhasil','text'=>'Data barang berhasil diimport'
        ]);
    }

    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header sesuai urutan mapping import
        $headers = [
            'Jenis Barang',
            'MSKU',
            'SKU',
            'Nama',
            'Kategori ID',
            'Jenis ID',
            'Supplier ID',
            'Warna ID',
            'Ukuran ID',
            'Harga Beli',
            'Harga Jual',
            'Stok',
            'Deskripsi'
        ];

        // set header ke baris pertama
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col.'1', $header);
            $col++;
        }

        // contoh data baris kedua biar user ngerti
        $sheet->setCellValue('A2', 'master');
        $sheet->setCellValue('B2', 'M-001');
        $sheet->setCellValue('C2', 'M-001');
        $sheet->setCellValue('D2', 'Kaos Polos');
        $sheet->setCellValue('E2', '1');
        $sheet->setCellValue('F2', '2');
        $sheet->setCellValue('G2', '3');
        $sheet->setCellValue('H2', '4');
        $sheet->setCellValue('I2', '5');
        $sheet->setCellValue('J2', '35000');
        $sheet->setCellValue('K2', '55000');
        $sheet->setCellValue('L2', '100');
        $sheet->setCellValue('M2', 'Kaos bahan cotton');

        // auto-size kolom
        foreach (range('A','M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // download file
        $filename = 'template_barang.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function updateKategori()
    {
        $id = $this->request->getPost('barang_id');
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]);
        }

        // Handle kategori
        $kategoriIds = $this->request->getPost('kategori_ids');
        if (is_string($kategoriIds)) {
            $kategoriIds = json_decode($kategoriIds, true) ?? [];
        } elseif (!is_array($kategoriIds)) {
            $kategoriIds = [$kategoriIds]; // Convert single value to array
        }
        // Filter out empty values
        $kategoriIds = array_filter($kategoriIds);

        // Update kategori relationships
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        $barangKategoriModel->setKategoriForBarang($id, $kategoriIds);

        // If this is a master barang, update all variations with the same MSKU
        $variationCount = 0;
        if ($barang['jenis_barang'] === 'master') {
            $variations = $this->barangModel
                ->where('msku', $barang['msku'])
                ->where('jenis_barang', 'variasi')
                ->findAll();

            if (!empty($variations)) {
                $variationCount = count($variations);
                log_message('info', "Updating " . $variationCount . " variations for master MSKU: {$barang['msku']}");

                // Update kategori for all variations to match master
                foreach ($variations as $variation) {
                    $barangKategoriModel->setKategoriForBarang($variation['id'], $kategoriIds);

                    // Log the update
                    $this->logModel->insert([
                        'barang_id'  => $variation['id'],
                        'aksi'       => 'sync_with_master',
                        'stok_awal'  => $variation['stok'],
                        'stok_akhir' => $variation['stok'],
                        'user_id'    => $this->currentUserId(),
                        'keterangan' => 'Sync kategori dengan master (MSKU: ' . $barang['msku'] . ')'
                    ]);
                }
            }
        }

        // Log the update
        $this->logModel->insert([
            'barang_id' => $id,
            'aksi'      => 'update_kategori',
            'stok_awal' => $barang['stok'],
            'stok_akhir'=> $barang['stok'],
            'user_id'   => $this->currentUserId(),
            'keterangan'=> 'Update kategori barang via quick edit'
        ]);

        $message = 'Kategori berhasil diperbarui';
        if ($barang['jenis_barang'] === 'master' && $variationCount > 0) {
            $message .= " ($variationCount variasi dengan MSKU yang sama telah disinkronkan)";
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
            'icon'    => 'success',
            'title'   => 'Berhasil'
        ]);
    }

    public function sinkronParentId()
    {
        // Set execution time limit untuk proses yang lama
        set_time_limit(600); // 10 menit

        try {
            // Cari semua barang variasi yang memiliki MSKU tetapi parent_id NULL atau empty
            // Hanya yang belum memiliki parent_id yang valid
            $variationsWithoutParent = $this->barangModel
                ->where('jenis_barang', 'variasi')
                ->groupStart()
                    ->where('parent_id IS NULL', null, false)
                    ->orWhere('parent_id', '')
                    ->orWhere('parent_id', 0)
                ->groupEnd()
                ->where('msku IS NOT NULL', null, false)
                ->where('msku !=', '')
                ->findAll();

            $updatedCount = 0;
            $errors = [];

            foreach ($variationsWithoutParent as $variation) {
                // Cari master dengan MSKU yang sama
                $master = $this->barangModel
                    ->where('msku', $variation['msku'])
                    ->where('jenis_barang', 'master')
                    ->first();

                if ($master) {
                    // Cek apakah variasi sudah memiliki parent_id yang benar
                    if ($variation['parent_id'] != $master['id']) {
                        // Update parent_id
                        $this->barangModel->update($variation['id'], ['parent_id' => $master['id']]);
                        $updatedCount++;

                        // Log the update
                        $this->logModel->insert([
                            'barang_id' => $variation['id'],
                            'aksi'      => 'sync_parent_id',
                            'stok_awal' => $variation['stok'],
                            'stok_akhir' => $variation['stok'],
                            'user_id'   => $this->currentUserId(),
                            'keterangan' => 'Sync parent_id dengan master (MSKU: ' . $variation['msku'] . ')'
                        ]);
                    }
                } else {
                    $errors[] = "Master tidak ditemukan untuk variasi ID {$variation['id']} (MSKU: {$variation['msku']})";
                }
            }

            $message = "Sinkronisasi selesai. $updatedCount barang variasi berhasil disinkronkan.";
            if (!empty($errors)) {
                $message .= " Tapi ada " . count($errors) . " error: " . implode('; ', $errors);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => $message,
                'updated_count' => $updatedCount,
                'icon' => 'success',
                'title' => 'Sinkronisasi Berhasil'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error during parent_id sync: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
                'icon' => 'error',
                'title' => 'Error'
            ]);
        }
    }

    public function export()
    {
        // Set execution time limit untuk export yang besar
        set_time_limit(300); // 5 menit

        // Get filter from URL
        $filter = $this->request->getGet();
        $query = $this->barangModel->withRelations();

        // ✅ filter branch
        $branchId = session('branch_filter');
        if ($branchId) {
            $query->where('barang.branch_id', $branchId);
        }

        // Apply filters (same as in index method)
        if (!empty($filter['kategori'])) {
            $query->join('barang_kategori', 'barang_kategori.barang_id = barang.id')
                  ->where('barang_kategori.kategori_id', $filter['kategori'])
                  ->groupBy('barang.id');
        }
        if (!empty($filter['jenis']))    $query->where('barang.jenis_id', $filter['jenis']);
        if (!empty($filter['warna']))    $query->where('barang.warna_id', $filter['warna']);
        if (!empty($filter['ukuran']))   $query->where('barang.ukuran_id', $filter['ukuran']);

        // Handle filter stok_variasi_master
        if (!empty($filter['stok_variasi_master']) && $filter['stok_variasi_master'] === 'master_variasi') {
            $db = \Config\Database::connect();
            $builder = $db->table('barang');
            $variasiWithStock = $builder
                ->select('barang.id, barang.parent_id')
                ->where('barang.jenis_barang', 'variasi')
                ->where('barang.stok >', 0)
                ->where('barang.parent_id IS NOT NULL')
                ->get()
                ->getResultArray();

            $allIds = [];
            foreach ($variasiWithStock as $variasi) {
                $allIds[] = $variasi['id'];
            }

            $masterIds = array_unique(array_column($variasiWithStock, 'parent_id'));
            $allIds = array_merge($allIds, array_filter($masterIds));

            if (!empty($allIds)) {
                $query->whereIn('barang.id', array_unique($allIds));
            } else {
                $query->where('barang.id', 0);
            }
        } elseif (!empty($filter['stok'])) {
            if ($filter['stok'] === '=0') $query->where('barang.stok', 0);
            elseif ($filter['stok'] === '>0') $query->where('barang.stok >', 0);
        }

        // ✅ filter status
        if (empty($filter['status']) || $filter['status'] === 'aktif') {
            $query->where('barang.hidden', 0);
        } elseif ($filter['status'] === 'hidden') {
            $query->where('barang.hidden', 1);
        }

        // ✅ filter keyword
        if (!empty($filter['keyword'])) {
            $keyword = $filter['keyword'];
            $query->groupStart()
                ->like('barang.nama', $keyword)
                ->orLike('barang.sku', $keyword)
                ->orLike('barang.msku', $keyword)
                ->groupEnd();
        }

        // Get all data for export (no pagination)
        $barangData = $query->orderBy('barang.nama', 'ASC')->findAll();

        // Load categories for each barang
        foreach ($barangData as &$b) {
            $kategoriList = $this->barangModel->getKategori($b['id']);
            if (!empty($kategoriList)) {
                $b['kategori_nama'] = implode(', ', array_column($kategoriList, 'nama'));
            } else {
                // Fallback to old kategori_id for backward compatibility
                if (!empty($b['kategori_id'])) {
                    $kategoriModel = new \App\Models\KategoriModel();
                    $oldKategori = $kategoriModel->find($b['kategori_id']);
                    $b['kategori_nama'] = $oldKategori ? $oldKategori['nama'] : '-';
                } else {
                    $b['kategori_nama'] = '-';
                }
            }
        }

        // Create Excel file
        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set headers
            $headers = [
                'No', 'ID', 'Jenis Barang', 'MSKU', 'SKU', 'Nama', 'Kategori',
                'Jenis', 'Warna', 'Ukuran', 'Supplier', 'Harga Beli', 'Harga Jual',
                'Stok', 'Status', 'Deskripsi', 'Berat (gr)', 'Panjang (cm)',
                'Lebar (cm)', 'Tinggi (cm)', 'Tags'
            ];

            // Set header row
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }

            // Style headers
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ];
            $sheet->getStyle('A1:' . $col . '1')->applyFromArray($headerStyle);

            // Add data rows
            $rowNum = 2;
            $no = 1;
            foreach ($barangData as $barang) {
                $col = 'A';
                
                // Data columns
                $rowData = [
                    $no,
                    $barang['id'],
                    ucfirst($barang['jenis_barang']),
                    $barang['msku'],
                    $barang['sku'],
                    $barang['nama'],
                    $barang['kategori_nama'] ?? '-',
                    $barang['jenis_nama'] ?? '-',
                    $barang['warna_nama'] ?? '-',
                    $barang['ukuran_nama'] ?? '-',
                    $barang['supplier_nama'] ?? '-',
                    $barang['harga_beli'] ?? 0,
                    $barang['harga_jual'] ?? 0,
                    $barang['stok'] ?? 0,
                    $barang['hidden'] == 1 ? 'Hidden' : 'Aktif',
                    $barang['deskripsi'] ?? '-',
                    $barang['berat'] ?? '-',
                    $barang['panjang'] ?? '-',
                    $barang['lebar'] ?? '-',
                    $barang['tinggi'] ?? '-',
                    $barang['tags'] ?? '-'
                ];

                foreach ($rowData as $value) {
                    $sheet->setCellValue($col . $rowNum, $value);
                    $col++;
                }

                $rowNum++;
                $no++;
            }

            // Auto-size columns
            $lastColumn = chr(ord('A') + count($headers) - 1);
            foreach (range('A', $lastColumn) as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Set filename with date
            $filename = 'data_barang_' . date('Y-m-d_H-i-s') . '.xlsx';

            // Create writer and download
            $writer = new XlsxWriter($spreadsheet);
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            header('Cache-Control: max-age=1');
            header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
            header('Cache-Control: cache, must-revalidate');
            header('Pragma: public');

            $writer->save('php://output');
            exit();

        } catch (\Exception $e) {
            log_message('error', 'Export error: ' . $e->getMessage());
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Export Gagal',
                'text' => 'Terjadi kesalahan saat membuat file Excel: ' . $e->getMessage()
            ]);
        }
    }

    public function getMasterInfo($masterId)
    {
        $master = $this->barangModel->find($masterId);
        
        if (!$master) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Master barang tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'msku' => $master['msku'],
                'jenis_id' => $master['jenis_id'],
                'supplier_id' => $master['supplier_id'],
                'nama' => $master['nama']
            ]
        ]);
    }

}
