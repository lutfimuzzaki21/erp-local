<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\WarnaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Warna extends BaseController
{
    public function index()
    {
        if (!hasPermission('manage_warna')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $warnaModel = new WarnaModel();

        // search
        $q = $this->request->getGet('q');
        if ($q) {
            $warnaModel->like('nama', $q);
        }

        // pagination
        $rows = $warnaModel->paginate(10, 'warna');
        $pager = $warnaModel->pager;

        // editing
        $editId = $this->request->getGet('edit');
        $editing = null;
        if ($editId) {
            $editing = $warnaModel->find($editId);
        }

        return view('inventarisasi/warna/index', [
            'rows' => $rows,
            'pager' => $pager,
            'q' => $q,
            'editing' => $editing,
        ]);
    }

    public function store()
    {
        if (!hasPermission('manage_warna')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $warnaModel = new WarnaModel();
        $warnaModel->insert([
            'nama' => $this->request->getPost('nama'),
            'kode_hex' => $this->request->getPost('kode_hex'),
        ]);

        return redirect()->to('/inventarisasi/warna')->with('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Warna berhasil ditambahkan!'
        ]);
    }

    public function update($id)
    {
        if (!hasPermission('manage_warna')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $warnaModel = new WarnaModel();
        $warnaModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'kode_hex' => $this->request->getPost('kode_hex'),
        ]);

        return redirect()->to('/inventarisasi/warna')->with('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Warna berhasil diperbarui!'
        ]);
    }

    public function delete($id)
    {
        if (!hasPermission('manage_warna')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $warnaModel = new WarnaModel();
        $warnaModel->delete($id);

        return redirect()->to('/inventarisasi/warna')->with('swal', [
            'icon' => 'success',
            'title' => 'Terhapus',
            'text' => 'Warna berhasil dihapus!'
        ]);
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Nama Warna');
        $sheet->setCellValue('B1', 'Kode HEX (contoh: #FF0000)');

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_warna.xlsx';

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

        $warnaModel = new WarnaModel();
        foreach (array_slice($rows, 1) as $r) {
            if (empty($r[0])) continue; // nama wajib
            $warnaModel->insert([
                'nama'     => $r[0],
                'kode_hex' => $r[1] ?? '#000000',
            ]);
        }

        return redirect()->to('/inventarisasi/warna')
            ->with('swal', ['icon'=>'success','title'=>'Import berhasil']);
    }
}
