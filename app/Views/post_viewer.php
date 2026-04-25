<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --text: #1e293b;
            --card-bg: #ffffff;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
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
            border-bottom: 2px solid var(--border);
            padding-bottom: 1rem;
        }

        h1 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .post-grid {
            display: grid;
            gap: 1.5rem;
        }

        .post-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .post-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .post-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: #0f172a;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            text-transform: uppercase;
        }

        .badge-page { background: #dbeafe; color: #1e40af; }
        .badge-post { background: #fef3c7; color: #92400e; }

        .post-meta {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .post-content {
            font-size: 0.9375rem;
            color: #475569;
            max-height: 150px;
            overflow: hidden;
            position: relative;
        }

        .post-content::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40px;
            background: linear-gradient(transparent, var(--card-bg));
        }

        .empty-state {
            text-align: center;
            padding: 4rem;
            background: #fff;
            border-radius: 1rem;
            border: 2px dashed var(--border);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><?= $title ?></h1>
            <p>Listando posts e páginas publicados encontrados na tabela <code>wpis_posts</code>.</p>
        </header>

        <div class="post-grid">
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-header">
                            <h2 class="post-title"><?= esc($post['post_title']) ?></h2>
                            <span class="badge badge-<?= $post['post_type'] ?>"><?= $post['post_type'] ?></span>
                        </div>
                        <div class="post-meta">
                            ID: <?= $post['ID'] ?> | Data: <?= date('d/m/Y', strtotime($post['post_date'])) ?>
                        </div>
                        <div class="post-content">
                            <?= strip_tags($post['post_content']) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhum post relevante encontrado.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
