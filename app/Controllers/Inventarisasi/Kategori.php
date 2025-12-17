<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Kategori extends BaseController
{
    private function getWooCommerceCredentials()
    {
        return [
            'consumer_key' => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a', // Credentials yang benar
            'base_url' => 'https://casandraonline.com/wp-json/wc/v3'
        ];
    }
    public function index()
    {
        if (!hasPermission('manage_kategori')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $model   = new KategoriModel();
        $q       = trim($this->request->getGet('q') ?? '');
        $editing = null;

        // jika ada ?edit=ID, prefill form
        $editId = (int) ($this->request->getGet('edit') ?? 0);
        if ($editId > 0) {
            $editing = $model->find($editId);
            if (!$editing) {
                session()->setFlashdata('swal', ['icon'=>'error','title'=>'Data tidak ditemukan']);
                return redirect()->to('/inventarisasi/kategori');
            }
        }

        $data = [
            'title'    => 'Data Master - Kategori',
            'q'        => $q,
            'editing'  => $editing,
            'rows'     => $model->search($q)->orderBy('id','ASC')->paginate(10, 'kategori'),
            'pager'    => $model->pager,
        ];
        return view('inventarisasi/kategori/index', $data);
    }

    public function store()
    {
        if (!hasPermission('manage_kategori')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data = $this->request->getPost([
            'nama','woocommerce_id','kode_fdc','kode_bigseller','kode_tiktok','kode_shopee'
        ]);

        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]|is_unique[kategori.nama]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal', [
                'icon'=>'error','title'=>'Gagal','html'=>implode('<br>', $this->validator->getErrors())
            ]);
        }

        (new KategoriModel())->insert($data);

        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Kategori ditambahkan.']);
        return redirect()->to('/inventarisasi/kategori');
    }

    public function update($id)
    {
        if (!hasPermission('manage_kategori')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $model = new KategoriModel();

        $data = $this->request->getPost([
            'nama','woocommerce_id','kode_fdc','kode_bigseller','kode_tiktok','kode_shopee'
        ]);

        // unique nama, tapi abaikan record sendiri
        $rules = [
            'nama' => "required|min_length[2]|max_length[100]|is_unique[kategori.nama,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal', [
                'icon'=>'error','title'=>'Gagal','html'=>implode('<br>', $this->validator->getErrors())
            ]);
        }

        $model->update($id, $data);
        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Kategori diperbarui.']);
        return redirect()->to('/inventarisasi/kategori');
    }

    public function delete($id)
    {
        if (!hasPermission('manage_kategori')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new KategoriModel();
        if (!$m->find($id)) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Data tidak ditemukan']);
            return redirect()->to('/inventarisasi/kategori');
        }

        $m->delete($id);
        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Terhapus','text'=>'Kategori dihapus.']);
        return redirect()->to('/inventarisasi/kategori');
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $sheet->setCellValue('A1', 'Nama');
        $sheet->setCellValue('B1', 'WooCommerce ID');
        $sheet->setCellValue('C1', 'Kode FDC');
        $sheet->setCellValue('D1', 'Kode Bigseller');
        $sheet->setCellValue('E1', 'Kode Tiktok');
        $sheet->setCellValue('F1', 'Kode Shopee');

        // Sample data
        $sheet->setCellValue('A2', 'Kaos Polos');
        $sheet->setCellValue('B2', '15'); // Sample WooCommerce ID
        $sheet->setCellValue('C2', 'Fashion > Fashion > Wanita > Atasan > Kaos');
        $sheet->setCellValue('D2', 'KP001');
        $sheet->setCellValue('E2', 'kaos-polos-wanita');
        $sheet->setCellValue('F2', '100352');

        $sheet->setCellValue('A3', 'Celana Jeans');
        $sheet->setCellValue('B3', '23'); // Sample WooCommerce ID
        $sheet->setCellValue('C3', 'Fashion > Fashion > Wanita > Bawahan > Celana');
        $sheet->setCellValue('D3', 'CJ002');
        $sheet->setCellValue('E3', 'celana-jeans-wanita');
        $sheet->setCellValue('F3', '100358');

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('F')->setWidth(15);

        // Add comment for WooCommerce ID column
        $comment = $sheet->getComment('B2');
        $comment->getText()->createTextRun('Masukkan ID kategori dari WooCommerce. Kosongkan jika belum ada.');

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_kategori.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename={$filename}");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function import()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file->isValid()) {
            return redirect()->back()->with('swal', ['icon'=>'error','title'=>'Upload gagal']);
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $model = new KategoriModel();
        $count = 0;
        $errors = [];

        foreach (array_slice($rows, 1) as $i => $r) { // skip header
            $rowNum = $i + 2; // +2 because we skip header and array is 0-indexed

            // nama wajib
            if (empty(trim($r[0] ?? ''))) {
                $errors[] = "Baris {$rowNum}: Nama kategori tidak boleh kosong";
                continue;
            }

            // Validasi woocommerce_id jika ada
            $woocommerceId = null;
            if (!empty($r[1])) {
                $wooId = trim($r[1]);
                if (is_numeric($wooId)) {
                    $woocommerceId = (int)$wooId;
                } else {
                    $errors[] = "Baris {$rowNum}: WooCommerce ID harus berupa angka";
                    continue;
                }
            }

            try {
                $model->insert([
                    'nama'            => trim($r[0]),
                    'woocommerce_id'  => $woocommerceId,
                    'kode_fdc'        => !empty($r[2]) ? trim($r[2]) : null,
                    'kode_bigseller'  => !empty($r[3]) ? trim($r[3]) : null,
                    'kode_tiktok'     => !empty($r[4]) ? trim($r[4]) : null,
                    'kode_shopee'     => !empty($r[5]) ? trim($r[5]) : null,
                ]);
                $count++;
            } catch (\Exception $e) {
                $errors[] = "Baris {$rowNum}: " . $e->getMessage();
            }
        }

        $message = "Import selesai: {$count} data berhasil ditambahkan.";
        if (!empty($errors)) {
            $message .= "\n\nError:\n" . implode("\n", $errors);
        }

        return redirect()->to('/inventarisasi/kategori')
            ->with('swal', [
                'icon' => empty($errors) ? 'success' : 'warning',
                'title' => empty($errors) ? 'Import berhasil' : 'Import dengan peringatan',
                'html' => nl2br($message)
            ]);
    }

    public function getWooCommerceCategories()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        try {
            $credentials = $this->getWooCommerceCredentials();
            $client = \Config\Services::curlrequest();

            $response = $client->request('GET', $credentials['base_url'] . '/products/categories', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret'],
                    'per_page' => 100 // Get more categories
                ],
                'headers' => [
                    'User-Agent' => 'CasandraApp/1.0'
                ],
                'timeout' => 15,
                'verify' => false
            ]);

            if ($response->getStatusCode() === 200) {
                $categories = json_decode($response->getBody(), true);
                return $this->response->setJSON([
                    'success' => true,
                    'categories' => $categories
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to fetch categories: HTTP ' . $response->getStatusCode()
                ]);
            }

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

}
