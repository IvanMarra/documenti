<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table      = 'wpis_posts';
    protected $primaryKey = 'ID';

    protected $returnType     = 'array';
    protected $allowedFields = ['post_title', 'post_content', 'post_status', 'post_type', 'post_date'];

    public function getPublishedPosts()
    {
        return $this->where('post_status', 'publish')
                    ->whereIn('post_type', ['post', 'page'])
                    ->orderBy('post_date', 'DESC')
                    ->findAll();
    }
}
