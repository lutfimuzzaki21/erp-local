<?php

namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\UkuranModel;
use App\Models\JenisModel;

class Ukuran extends BaseController
{
    public function index()
    {
        if (!hasPermission('manage_ukuran')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $ukuranModel = new UkuranModel();
        $jenisModel  = new JenisModel();

        $q = $this->request->getGet('q');
        $builder = $ukuranModel->select('ukuran.*, jenis.nama as jenis_nama')
                               ->join('jenis', 'jenis.id = ukuran.jenis_id');

        if ($q) {
            $builder->like('ukuran.nama', $q)->orLike('jenis.nama', $q);
        }

        $rows = $builder->paginate(10, 'ukuran');

        return view('inventarisasi/ukuran/index', [
            'rows'    => $rows,
            'pager'   => $ukuranModel->pager,
            'q'       => $q,
            'jenis'   => $jenisModel->findAll(),
            'editing' => null,
        ]);
    }

    public function store()
    {
        if (!hasPermission('manage_ukuran')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $model = new UkuranModel();
        $model->insert([
            'jenis_id' => $this->request->getPost('jenis_id'),
            'nama'     => $this->request->getPost('nama'),
        ]);
        return redirect()->to('/inventarisasi/ukuran')->with('swal', ['icon'=>'success','title'=>'Ukuran ditambahkan']);
    }

    public function update($id)
    {
        if (!hasPermission('manage_ukuran')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $model = new UkuranModel();
        $model->update($id, [
            'jenis_id' => $this->request->getPost('jenis_id'),
            'nama'     => $this->request->getPost('nama'),
        ]);
        return redirect()->to('/inventarisasi/ukuran')->with('swal', ['icon'=>'success','title'=>'Ukuran diperbarui']);
    }

    public function delete($id)
    {
        if (!hasPermission('manage_ukuran')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $model = new UkuranModel();
        $model->delete($id);
        return redirect()->to('/inventarisasi/ukuran')->with('swal', ['icon'=>'success','title'=>'Ukuran dihapus']);
    }

    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Jenis ID');
        $sheet->setCellValue('B1', 'Nama Jenis');
        $sheet->setCellValue('C1', 'Nama Ukuran');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template_ukuran.xlsx';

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
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Upload gagal'
            ]);
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $ukuranModel = new UkuranModel();
        foreach (array_slice($rows, 1) as $r) {
            if (empty($r[0]) || empty($r[2])) continue; // jenis_id dan nama wajib
            $ukuranModel->insert([
                'jenis_id' => $r[0],
                'nama'     => $r[2],
            ]);
        }

        return redirect()->to('/inventarisasi/ukuran')
            ->with('swal', ['icon'=>'success','title'=>'Import berhasil']);
    }
}
