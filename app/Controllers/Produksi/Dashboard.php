<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\PlantModel;
use App\Models\BahanBakuModel;
use App\Models\ResepModel;
use App\Models\ProduksiModel;
use App\Models\DataBarangProduksiModel;

class Dashboard extends BaseController
{
    protected $plantModel;
    protected $bahanBakuModel;
    protected $resepModel;
    protected $produksiModel;
    protected $dataBarangProduksiModel;

    public function __construct()
    {
        $this->plantModel = new PlantModel();
        $this->bahanBakuModel = new BahanBakuModel();
        $this->resepModel = new ResepModel();
        $this->produksiModel = new ProduksiModel();
        $this->dataBarangProduksiModel = new DataBarangProduksiModel();
    }

    public function index($plantId = null)
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        // For admin/owner, allow plant selection
        if (in_array($userRole, ['admin', 'owner'])) {
            $selectedPlantId = $plantId ?? $this->request->getGet('plant_id') ?? session('plant_filter');

            if (!$selectedPlantId) {
                return redirect()->to('/produksi/pilih-plant');
            }

            $allowedPlants = $this->plantModel->findAll();
        } else {
            // For regular users, use their assigned plant
            $selectedPlantId = $user['plant_id'] ?? null;

            if (!$selectedPlantId) {
                return redirect()->to('/error/no-plant');
            }

            $allowedPlants = [$this->plantModel->find($selectedPlantId)];
        }

        // Verify plant exists
        $currentPlant = $this->plantModel->find($selectedPlantId);
        if (!$currentPlant) {
            return redirect()->to('/produksi/pilih-plant')->with('error', 'Plant tidak ditemukan');
        }

        // Store current plant in session for AJAX calls
        session()->set('current_plant_id', $selectedPlantId);

        $data = [
            'plant_id' => $selectedPlantId,
            'plants' => $allowedPlants,
            'current_plant' => $currentPlant,
            'user_role' => $userRole,
            'summary' => $this->getSummaryData($selectedPlantId),
            'chart_data' => $this->getChartData($selectedPlantId),
            'recent_activities' => $this->getRecentActivities($selectedPlantId),
            'low_stock_bahan' => $this->getLowStockBahan($selectedPlantId),
            'top_production' => $this->getTopProduction($selectedPlantId)
        ];

        return view('produksi/dashboard', $data);
    }

    private function getSummaryData($plantId)
    {
        // Total Bahan Baku
        $totalBahanBaku = $this->bahanBakuModel
            ->where('plant_id', $plantId)
            ->where('hidden', 0)
            ->countAllResults();

        // Total Stok Bahan Baku
        $totalStokBahan = $this->bahanBakuModel
            ->selectSum('stok')
            ->where('plant_id', $plantId)
            ->where('hidden', 0)
            ->get()
            ->getRowArray()['stok'] ?? 0;

        // Total Nilai Bahan Baku
        $nilaiBahanBaku = $this->bahanBakuModel
            ->select('SUM(stok * harga) as total_nilai')
            ->where('plant_id', $plantId)
            ->where('stok >', 0)
            ->where('hidden', 0)
            ->get()
            ->getRowArray()['total_nilai'] ?? 0;

        // Total Resep
        $totalResep = $this->resepModel
            ->where('plant_id', $plantId)
            ->countAllResults();

        // Total Produksi Bulan Ini
        $totalProduksiBulan = $this->produksiModel
            ->selectSum('qty_produksi')
            ->where('plant_id', $plantId)
            ->where('MONTH(tanggal_mulai)', date('m'))
            ->where('YEAR(tanggal_mulai)', date('Y'))
            ->get()
            ->getRowArray()['qty_produksi'] ?? 0;

        // Total Barang Produksi
        $totalBarangProduksi = $this->dataBarangProduksiModel
            ->where('plant_id', $plantId)
            ->where('hidden', 0)
            ->countAllResults();

        // Total Stok Barang Produksi
        $totalStokBarangProduksi = $this->dataBarangProduksiModel
            ->selectSum('stok')
            ->where('plant_id', $plantId)
            ->where('hidden', 0)
            ->get()
            ->getRowArray()['stok'] ?? 0;

        // Bahan Baku dengan Stok Rendah (< 10)
        $bahanStokRendah = $this->bahanBakuModel
            ->where('plant_id', $plantId)
            ->where('stok <', 10)
            ->where('hidden', 0)
            ->countAllResults();

        return [
            'total_bahan_baku' => $totalBahanBaku,
            'total_stok_bahan' => $totalStokBahan,
            'nilai_bahan_baku' => $nilaiBahanBaku,
            'total_resep' => $totalResep,
            'produksi_bulan_ini' => $totalProduksiBulan,
            'total_barang_produksi' => $totalBarangProduksi,
            'total_stok_barang_produksi' => $totalStokBarangProduksi,
            'bahan_stok_rendah' => $bahanStokRendah
        ];
    }

    private function getChartData($plantId)
    {
        // Data produksi 7 hari terakhir
        $produksi7Hari = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $total = $this->produksiModel
                ->selectSum('qty_produksi')
                ->where('plant_id', $plantId)
                ->where('DATE(tanggal_mulai)', $tanggal)
                ->get()
                ->getRowArray()['qty_produksi'] ?? 0;

            $produksi7Hari[] = [
                'tanggal' => date('d/m', strtotime($tanggal)),
                'total' => (float)$total
            ];
        }

        // Data penggunaan bahan baku 7 hari terakhir
        $penggunaanBahan7Hari = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $total = $this->produksiModel
                ->selectSum('total_bahan_terpakai')
                ->where('plant_id', $plantId)
                ->where('DATE(tanggal_mulai)', $tanggal)
                ->get()
                ->getRowArray()['total_bahan_terpakai'] ?? 0;

            $penggunaanBahan7Hari[] = [
                'tanggal' => date('d/m', strtotime($tanggal)),
                'total' => (float)$total
            ];
        }

        return [
            'produksi_7_hari' => $produksi7Hari,
            'penggunaan_bahan_7_hari' => $penggunaanBahan7Hari
        ];
    }

    private function getRecentActivities($plantId, $limit = 10)
    {
        // Recent production activities
        $activities = $this->produksiModel
            ->select('produksi.*, data_barang_produksi.nama_barang, users.username')
            ->join('data_barang_produksi', 'data_barang_produksi.resep_barang_produksi_id = produksi.resep_barang_produksi_id', 'left')
            ->join('users', 'users.id = produksi.user_id', 'left')
            ->where('produksi.plant_id', $plantId)
            ->orderBy('produksi.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        return $activities;
    }

    private function getLowStockBahan($plantId, $limit = 10)
    {
        return $this->bahanBakuModel
            ->where('plant_id', $plantId)
            ->where('stok <', 10)
            ->where('hidden', 0)
            ->orderBy('stok', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    private function getTopProduction($plantId, $limit = 10)
    {
        // Top production items this month
        return $this->produksiModel
            ->select('ANY_VALUE(data_barang_produksi.nama_barang) as nama_barang, SUM(produksi.qty_produksi) as total_produksi')
            ->join('data_barang_produksi', 'data_barang_produksi.resep_barang_produksi_id = produksi.resep_barang_produksi_id', 'left')
            ->where('produksi.plant_id', $plantId)
            ->where('MONTH(produksi.tanggal_mulai)', date('m'))
            ->where('YEAR(produksi.tanggal_mulai)', date('Y'))
            ->groupBy('produksi.resep_barang_produksi_id')
            ->orderBy('total_produksi', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
