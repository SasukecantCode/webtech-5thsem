<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Admin extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();

        $data['title']    = 'Manage articles';
        $data['active']   = 'admin';
        $data['articles'] = $model->orderBy('created_at', 'DESC')->findAll();

        return view('admin/index', $data);
    }

    // Used for both adding (no id) and editing (with id)
    public function form($id = null)
    {
        $model = new ArticleModel();

        $article = [
            'title'    => '',
            'category' => '',
            'author'   => '',
            'excerpt'  => '',
            'content'  => '',
        ];

        if ($id != null) {
            $article = $model->find($id);
            if (! $article) {
                return redirect()->to('admin');
            }
        }

        $errors = [];

        if ($this->request->is('post')) {
            $article = [
                'title'    => trim($this->request->getPost('title')),
                'category' => trim($this->request->getPost('category')),
                'author'   => trim($this->request->getPost('author')),
                'excerpt'  => trim($this->request->getPost('excerpt')),
                'content'  => trim($this->request->getPost('content')),
            ];

            if ($id == null) {
                $saved = $model->insert($article);
            } else {
                $saved = $model->update($id, $article);
            }

            if ($saved) {
                return redirect()->to('admin');
            }

            $errors = $model->errors();
        }

        $data['title']      = $id == null ? 'Add article' : 'Edit article';
        $data['active']     = 'admin';
        $data['action']     = $id == null ? 'admin/new' : 'admin/edit/' . $id;
        $data['article']    = $article;
        $data['categories'] = $model->getCategories();
        $data['errors']     = $errors;

        return view('admin/form', $data);
    }

    public function delete($id)
    {
        $model = new ArticleModel();
        $model->delete($id);

        return redirect()->to('admin');
    }
}
