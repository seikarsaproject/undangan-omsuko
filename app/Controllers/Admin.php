<?php
namespace App\Controllers;
use App\Models\TamuModel;

class Admin extends BaseController
{
    protected $tamuModel;

    public function __construct()
    {
        $this->tamuModel = new TamuModel();
    }

    public function import()
    {
        return view('admin_import', ['title' => 'Import Data Paguyuban (CSV)']);
    }

    public function prosesImport()
    {
        $file = $this->request->getFile('file_csv');

        if (!$file->isValid() || $file->getExtension() != 'csv') {
            return redirect()->back()->with('error', 'Gagal! Pastikan file format .csv');
        }

        $filepath = $file->getTempName();
        $fileHandler = fopen($filepath, "r");
        $countInsert = 0;

        while (($data = fgetcsv($fileHandler, 1000, ";")) !== FALSE) {
            if (isset($data[0]) && is_numeric($data[0]) && !empty(trim($data[1]))) {
                $nama_komunitas = trim($data[1]);
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama_komunitas)));
                $slug = trim($slug, '-');
                $token = bin2hex(random_bytes(4));

                $insertData = [
                    'nama_komunitas' => $nama_komunitas,
                    'slug'           => $slug,
                    'token'          => $token,
                    'kuota'          => 10, 
                    'status'         => 'aktif'
                ];

                if (!$this->tamuModel->where('slug', $slug)->first()) {
                    $this->tamuModel->insert($insertData);
                    $countInsert++;
                }
            }
        }
        fclose($fileHandler);

        return redirect()->back()->with('success', "Mantap! $countInsert data berhasil di-import.");
    }
}