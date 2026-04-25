<?php

namespace App\Controllers;

use App\Models\PostModel;

class PostViewer extends BaseController
{
    public function index()
    {
        $model = new PostModel();
        $data['posts'] = $model->getPublishedPosts();
        $data['title'] = 'Visualizador de Conteúdo (wpis_posts)';

        return view('post_viewer', $data);
    }
}
