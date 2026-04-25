<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #6366f1;
            --bg-color: #f8fafc;
            --text-color: #1e293b;
            --border-color: #e2e8f0;
            --header-bg: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 2rem;
            line-height: 1.5;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 2rem;
            text-align: center;
        }

        h1 {
            font-size: 2.25rem;
            font-weight: 600;
            color: var(--primary-color);
            margin: 0;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f1f5f9;
            padding: 1rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.875rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: #64748b;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            background-color: #e0e7ff;
            color: #4338ca;
        }

        .btn-view {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-view:hover {
            background-color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><?= $title ?></h1>
            <p>Dados recuperados da tabela <code>articles</code></p>
        </header>

        <div class="card">
            <?php if (!empty($articles) && is_array($articles)): ?>
                <table>
                    <thead>
                        <tr>
                            <?php 
                            // Get keys from the first article to build headers
                            $headers = array_keys($articles[0]);
                            foreach ($headers as $header): 
                            ?>
                                <th><?= esc(str_replace('_', ' ', $header)) ?></th>
                            <?php endforeach; ?>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <?php 
                                $currentId = $article['id'] ?? $article['ID'] ?? current($article); 
                                foreach ($article as $key => $value): 
                                ?>
                                    <td>
                                        <?php 
                                        if (is_null($value)) {
                                            echo '<span style="color: #cbd5e1;">NULL</span>';
                                        } elseif (strlen($value) > 100) {
                                            echo esc(substr($value, 0, 100)) . '...';
                                        } else {
                                            echo esc($value);
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                                <td>
                                    <a href="<?= base_url('articles/' . $currentId) ?>" class="btn-view">Ver Detalhes</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhum artigo encontrado ou tabela vazia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
