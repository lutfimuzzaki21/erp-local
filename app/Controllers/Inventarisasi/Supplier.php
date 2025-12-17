<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\SupplierModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Supplier extends BaseController
{
    public function index()
    {
        if (!hasPermission('view_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new SupplierModel();
        $q = $this->request->getGet('q');

        $builder = $m;
        if ($q) {
            $builder = $builder->like('nama', $q);
        }

        $rows = $builder->paginate(10, 'supplier');
        return view('inventarisasi/supplier/index', [
            'rows' => $rows,
            'pager' => $m->pager,
            'q' => $q,
            'editing' => $q && $this->request->getGet('edit')
                ? $m->find($this->request->getGet('edit')) : null
        ]);
    }

    public function store()
    {
        if (!hasPermission('create_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new SupplierModel();
        $m->save($this->request->getPost());
        return redirect()->to('/inventarisasi/supplier')->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Supplier ditambahkan']);
    }

    public function update($id)
    {
        if (!hasPermission('edit_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new SupplierModel();
        $m->update($id, $this->request->getPost());
        return redirect()->to('/inventarisasi/supplier')->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Supplier diperbarui']);
    }

    public function delete($id)
    {
        if (!hasPermission('delete_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        (new SupplierModel())->delete($id);
        return redirect()->to('/inventarisasi/supplier')->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Supplier dihapus']);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Nama Supplier');
        $sheet->setCellValue('B1', 'Telepon');
        $sheet->setCellValue('C1', 'Alamat');

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_supplier.xlsx';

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
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $m = new SupplierModel();
        foreach (array_slice($rows, 1) as $r) { // skip header
            if (empty($r[0])) continue; // nama wajib
            $m->insert([
                'nama'    => $r[0],
                'telepon' => $r[1] ?? null,
                'alamat'  => $r[2] ?? null,
            ]);
        }

        return redirect()->to('/inventarisasi/supplier')
            ->with('swal', ['icon'=>'success','title'=>'Import berhasil']);
    }
}
