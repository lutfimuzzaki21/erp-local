<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangLogModel;
use App\Models\TransferModel;

class Transfer extends BaseController
{
    protected $barang, $log, $transfer;

    public function __construct()
    {
        $this->barang   = new BarangModel();
        $this->log      = new BarangLogModel();
        $this->transfer = new TransferModel();
    }

    // Daftar transfer
    public function index()
    {
        if (!hasPermission('view_transfer')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data['transfers'] = $this->transfer->withRelations()
                           ->orderBy('transfer.created_at','DESC')
                           ->findAll();
        return view('inventarisasi/transfer/index', $data);
    }

    // Form tambah transfer
    public function create()
    {
        if (!hasPermission('create_transfer')) {
            return redirect()->to('/inventarisasi/transfer')->with('error', 'Anda tidak memiliki akses untuk membuat transfer.');
        }

        $user = session('user');

        // Data barang sesuai branch
        if (in_array($user['role'], ['admin','owner'])) {
            $data['barang']   = $this->barang->findAll();
            $data['branches'] = db_connect()->table('branches')->get()->getResultArray();
        } else {
            $data['barang']   = $this->barang->where('branch_id', $user['branch_id'])->findAll();
            $data['branches'] = db_connect()->table('branches')
                                ->where('id !=', $user['branch_id'])
                                ->get()->getResultArray();
            $data['branch_asal'] = $user['branch_id']; // fix cabang asal
        }

        return view('inventarisasi/transfer/create', $data);
    }

    // Simpan transfer
    public function store()
    {
        if (!hasPermission('create_transfer')) {
            return redirect()->to('/inventarisasi/transfer')->with('error', 'Anda tidak memiliki akses untuk membuat transfer.');
        }

        $user    = session('user');
        $barangId= $this->request->getPost('barang_id');
        $tujuan  = $this->request->getPost('branch_tujuan');
        $jumlah  = (int) $this->request->getPost('jumlah');
        $userId  = $user['id'];

        // Jika user biasa → asal dipaksa sesuai branch
        if (in_array($user['role'], ['admin','owner'])) {
            $asal = $this->request->getPost('branch_asal');
        } else {
            $asal = $user['branch_id'];
        }

        if ($asal == $tujuan) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'Cabang asal dan tujuan tidak boleh sama'
            ]);
        }

        $barangAsal = $this->barang->where('id',$barangId)->where('branch_id',$asal)->first();
        if (!$barangAsal || $barangAsal['stok'] < $jumlah) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'Stok di cabang asal tidak mencukupi'
            ]);
        }

        // Kurangi stok asal
        $stokAwalAsal = $barangAsal['stok'];
        $stokAkhirAsal = $stokAwalAsal - $jumlah;
        $this->barang->update($barangAsal['id'], ['stok'=>$stokAkhirAsal]);

        $this->log->insert([
            'barang_id'  => $barangAsal['id'],
            'aksi'       => 'transfer_keluar',
            'keterangan' => "Transfer keluar ke cabang ID $tujuan",
            'stok_awal'  => $stokAwalAsal,
            'stok_akhir' => $stokAkhirAsal,
            'user_id'    => $userId,
        ]);

        // cek master → copy kalau perlu
        if ($barangAsal['jenis_barang'] === 'variasi') {
            $masterAsal = $this->barang
                ->where('msku', $barangAsal['msku'])
                ->where('jenis_barang', 'master')
                ->where('branch_id', $asal)
                ->first();

            if ($masterAsal) {
                $masterTujuan = $this->barang
                    ->where('msku', $barangAsal['msku'])
                    ->where('jenis_barang', 'master')
                    ->where('branch_id', $tujuan)
                    ->first();

                if (!$masterTujuan) {
                    $dataMasterBaru = $masterAsal;
                    unset($dataMasterBaru['id']);
                    $dataMasterBaru['branch_id'] = $tujuan;
                    $dataMasterBaru['stok']      = 0;
                    $this->barang->insert($dataMasterBaru);
                }
            }
        }

        // Tambah ke stok tujuan
        $barangTujuan = $this->barang
            ->where('msku', $barangAsal['msku'])
            ->where('sku', $barangAsal['sku'])
            ->where('branch_id', $tujuan)
            ->first();

        if ($barangTujuan) {
            $stokAwalTujuan = $barangTujuan['stok'];
            $stokAkhirTujuan = $stokAwalTujuan + $jumlah;
            $this->barang->update($barangTujuan['id'], ['stok'=>$stokAkhirTujuan]);

            $this->log->insert([
                'barang_id'  => $barangTujuan['id'],
                'aksi'       => 'transfer_masuk',
                'keterangan' => "Transfer masuk dari cabang ID $asal",
                'stok_awal'  => $stokAwalTujuan,
                'stok_akhir' => $stokAkhirTujuan,
                'user_id'    => $userId,
            ]);
        } else {
            $barangBaru = $barangAsal;
            unset($barangBaru['id']);
            $barangBaru['branch_id'] = $tujuan;
            $barangBaru['stok']      = $jumlah;

            $idBaru = $this->barang->insert($barangBaru);

            $this->log->insert([
                'barang_id'  => $idBaru,
                'aksi'       => 'transfer_masuk',
                'keterangan' => "Transfer masuk dari cabang ID $asal (buat variasi baru)",
                'stok_awal'  => 0,
                'stok_akhir' => $jumlah,
                'user_id'    => $userId,
            ]);
        }

        // Simpan histori transfer
        $transferId = $this->transfer->insert([
            'branch_asal'   => $asal,
            'branch_tujuan' => $tujuan,
            'user_id'       => $userId,
        ], true);

        $modelDetail = new \App\Models\TransferDetailModel();
        $modelDetail->insert([
            'transfer_id' => $transferId,
            'barang_id'   => $barangId,
            'jumlah'      => $jumlah,
        ]);

        return redirect()->to('/inventarisasi/transfer')->with('swal', [
            'icon'=>'success','title'=>'Berhasil','text'=>'Transfer berhasil dilakukan'
        ]);
    }
}
