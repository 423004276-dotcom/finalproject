<?php

namespace App\Controllers;

class Upload extends BaseController
{
    public function index()
    {
        if (!session()->get('user')) {
            return redirect()->to('/login');
        }

        return view('upload/index');
    }

    public function store()
    {
        if (!session()->get('user')) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('userfile');

        $rules = [
            'userfile' => 'uploaded[userfile]|max_size[userfile,2048]|ext_in[userfile,jpg,jpeg,png,gif,pdf]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->getErrors());
        }

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);

            return redirect()->back()->with('success', 'File uploaded successfully!')->with('filename', $newName);
        }

        return redirect()->back()->with('error', 'File upload failed.');
    }

    public function serveFile($filename)
    {
        $path = WRITEPATH . 'uploads/' . $filename;

        if (!file_exists($path)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $mime = mime_content_type($path);
        header('Content-Type: ' . $mime);
        readfile($path);
        exit;
    }
}