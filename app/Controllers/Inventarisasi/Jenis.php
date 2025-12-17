<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\JenisModel;
use phpoffice\PhpSpreadsheet\Spreadsheet;
use phpoffice\PhpSpreadsheet\Writer\Xlsx;

class Jenis extends BaseController
{
    public function index()
    {
        if (!hasPermission('manage_jenis')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m       = new JenisModel();
        $q       = trim($this->request->getGet('q') ?? '');
        $editing = null;

        // prefill form jika ?edit=ID
        $editId = (int) ($this->request->getGet('edit') ?? 0);
        if ($editId > 0) {
            $editing = $m->find($editId);
            if (!$editing) {
                session()->setFlashdata('swal', ['icon'=>'error','title'=>'Data tidak ditemukan']);
                return redirect()->to('/inventarisasi/jenis');
            }
        }

        $data = [
            'title'   => 'Data Master - Jenis',
            'q'       => $q,
            'editing' => $editing,
            'rows'    => $m->search($q)->orderBy('id','ASC')->paginate(10, 'jenis'),
            'pager'   => $m->pager,
        ];
        return view('inventarisasi/jenis/index', $data);
    }

    public function store()
    {
        if (!hasPermission('manage_jenis')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data = $this->request->getPost(['nama']);

        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]|is_unique[jenis.nama]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal', [
                'icon'=>'error','title'=>'Gagal','html'=>implode('<br>', $this->validator->getErrors())
            ]);
        }

        (new JenisModel())->insert($data);

        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Jenis ditambahkan.']);
        return redirect()->to('/inventarisasi/jenis');
    }

    public function update($id)
    {
        if (!hasPermission('manage_jenis')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new JenisModel();
        $data = $this->request->getPost(['nama']);

        // unique nama, abaikan record sendiri
        $rules = [
            'nama' => "required|min_length[2]|max_length[100]|is_unique[jenis.nama,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('swal', [
                'icon'=>'error','title'=>'Gagal','html'=>implode('<br>', $this->validator->getErrors())
            ]);
        }

        $m->update($id, $data);
        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Jenis diperbarui.']);
        return redirect()->to('/inventarisasi/jenis');
    }

    public function delete($id)
    {
        if (!hasPermission('manage_jenis')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $m = new JenisModel();
        if (!$m->find($id)) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Data tidak ditemukan']);
            return redirect()->to('/inventarisasi/jenis');
        }

        $m->delete($id);
        session()->setFlashdata('swal', ['icon'=>'success','title'=>'Terhapus','text'=>'Jenis dihapus.']);
        return redirect()->to('/inventarisasi/jenis');
    }
    public function import()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Upload gagal','text'=>'File tidak valid.'
            ]);
        }

        $ext = $file->getClientExtension();
        if (!in_array($ext, ['xls','xlsx'])) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Format salah','text'=>'Harus file Excel (xls/xlsx).'
            ]);
        }

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getTempName());
        $spreadsheet = $reader->load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $model = new \App\Models\JenisModel();
        $count = 0;

        foreach ($rows as $i => $row) {
            if ($i == 0) continue; // skip header
            $nama = trim($row[0] ?? '');
            if ($nama === '') continue;

            // hindari duplikat
            if (!$model->where('nama',$nama)->first()) {
                $model->insert(['nama'=>$nama]);
                $count++;
            }
        }

        return redirect()->to('/inventarisasi/jenis')->with('swal', [
            'icon'=>'success','title'=>'Import selesai','text'=>"$count data berhasil ditambahkan."
        ]);
    }

    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Nama Jenis');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template-jenis.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

}
