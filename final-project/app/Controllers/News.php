<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class News extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();

        $data['title']    = 'Latest News';
        $data['active']   = 'home';
        $data['articles'] = $model->orderBy('created_at', 'DESC')->findAll();

        return view('news/index', $data);
    }

    public function categories()
    {
        $model    = new ArticleModel();
        $selected = $this->request->getGet('category') ?? '';

        if ($selected != '') {
            $model->where('category', $selected);
        }

        $data['title']      = 'Categories';
        $data['active']     = 'categories';
        $data['selected']   = $selected;
        $data['articles']   = $model->orderBy('created_at', 'DESC')->findAll();
        $data['categories'] = $model->getCategories();

        return view('news/categories', $data);
    }

    public function search()
    {
        $q        = trim($this->request->getGet('q') ?? '');
        $articles = [];

        if ($q != '') {
            $model    = new ArticleModel();
            $articles = $model->like('title', $q)
                ->orLike('excerpt', $q)
                ->orLike('content', $q)
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        $data['title']    = 'Search';
        $data['active']   = 'search';
        $data['q']        = $q;
        $data['articles'] = $articles;

        return view('news/search', $data);
    }

    public function show($id)
    {
        $model   = new ArticleModel();
        $article = $model->find($id);

        $data['title']   = $article ? $article['title'] : 'Article not found';
        $data['article'] = $article;

        return view('news/article', $data);
    }
}
