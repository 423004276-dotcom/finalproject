<?php

namespace App\Controllers;

use App\Models\PostModel;

class Posts extends BaseController
{
    public function index()
    {
        $this->cachePage(60);
        if (!session()->get('user')) {
            return redirect()->to('/login');
        }

        $model = new PostModel();
        $search = $this->request->getGet('search');

        if ($search) {
            $model->like('title', $search);
        }

        $data['posts'] = $model->select('id, title, content, created_at')->paginate(5);
        $data['pager']      = $model->pager;
        $data['search']     = $search;
        $data['total']      = $model->countAllResults(false);
        $data['currentPage'] = $this->request->getGet('page') ?? 1;

        return view('posts/index', $data);
    }
}