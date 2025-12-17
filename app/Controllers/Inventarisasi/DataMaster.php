<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\JenisModel;
use App\Models\WarnaModel;
use App\Models\UkuranModel;
use App\Models\SupplierModel;

class DataMaster extends BaseController
{
    public function index()
    {
        return view('inventarisasi/data_master');
    }

    public function database()
    {
        $kategoriModel = new KategoriModel();
        $jenisModel = new JenisModel();
        $warnaModel = new WarnaModel();
        $ukuranModel = new UkuranModel();
        $supplierModel = new SupplierModel();

        // Get search queries from request
        $searchKategori = $this->request->getGet('search_kategori');
        $searchJenis = $this->request->getGet('search_jenis');
        $searchWarna = $this->request->getGet('search_warna');
        $searchUkuran = $this->request->getGet('search_ukuran');
        $searchSupplier = $this->request->getGet('search_supplier');

        // Determine which accordion should be open based on active search
        $activeAccordion = null; // default: none open
        if ($searchKategori) $activeAccordion = 'kategori';
        elseif ($searchJenis) $activeAccordion = 'jenis';
        elseif ($searchWarna) $activeAccordion = 'warna';
        elseif ($searchUkuran) $activeAccordion = 'ukuran';
        elseif ($searchSupplier) $activeAccordion = 'supplier';

        // Apply search filters if provided
        $kategori = $searchKategori ? $kategoriModel->search($searchKategori)->findAll() : $kategoriModel->findAll();
        $jenis = $searchJenis ? $jenisModel->search($searchJenis)->findAll() : $jenisModel->findAll();
        $warna = $searchWarna ? $warnaModel->like('nama', $searchWarna)->orLike('kode_hex', $searchWarna)->findAll() : $warnaModel->findAll();
        $ukuran = $searchUkuran ? $ukuranModel->like('nama', $searchUkuran)->findAll() : $ukuranModel->findAll();
        $supplier = $searchSupplier ? $supplierModel->like('nama', $searchSupplier)->orLike('telepon', $searchSupplier)->orLike('alamat', $searchSupplier)->findAll() : $supplierModel->findAll();

        $data = [
            'kategori' => $kategori,
            'jenis' => $jenis,
            'warna' => $warna,
            'ukuran' => $ukuran,
            'supplier' => $supplier,
            'search_kategori' => $searchKategori,
            'search_jenis' => $searchJenis,
            'search_warna' => $searchWarna,
            'search_ukuran' => $searchUkuran,
            'search_supplier' => $searchSupplier,
            'active_accordion' => $activeAccordion,
        ];

        return view('inventarisasi/data_master_database', $data);
    }
}
