<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table      = 'articles';
    protected $primaryKey = 'id'; // Assuming 'id' is the primary key

    protected $returnType     = 'array';
    protected $allowedFields = []; // We won't be saving, just reading

    public function getAllArticles()
    {
        return $this->findAll();
    }
}
