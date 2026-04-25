<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Articles extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();
        $articles = $model->findAll();
        
        foreach ($articles as &$article) {
            foreach ($article as $key => &$value) {
                if (is_string($value)) {
                    $value = $this->cleanElementor($value);
                }
            }
        }

        $data['articles'] = $articles;
        $data['title'] = 'Lista de Artigos (Limpos)';

        return view('articles_view', $data);
    }

    public function show($id)
    {
        $model = new ArticleModel();
        $article = $model->find($id);

        if (!$article) {
            return redirect()->to('/articles')->with('error', 'Artigo não encontrado.');
        }

        foreach ($article as $key => &$value) {
            if (is_string($value)) {
                $value = $this->cleanElementor($value);
            }
        }

        $data['article'] = $article;
        $data['title'] = 'Detalhes do Artigo #' . $id;

        return view('article_detail_view', $data);
    }

    private function cleanElementor($content)
    {
        // Remove WordPress/Elementor comments
        $content = preg_replace('/<!--(.|\s)*?-->/', '', $content);
        
        // Remove Elementor specific shortcodes or patterns [elementor-template ...]
        $content = preg_replace('/\[elementor-template.*?\]/', '', $content);
        
        // Remove other common shortcodes
        $content = preg_replace('/\[.*?\]/', '', $content);

        // Strip HTML tags
        $content = strip_tags($content);

        // Remove excess whitespace:
        // 1. Trim each line individually and remove empty lines
        $lines = explode("\n", $content);
        $cleanLines = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $cleanLines[] = $trimmed;
            }
        }
        
        // 2. Rejoin with a single newline for a compact but readable look
        $content = implode("\n", $cleanLines);
        
        // 3. Replace multiple spaces with a single space
        $content = preg_replace('/[ \t]+/', ' ', $content);
        
        return trim($content);
    }
}
