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
            --label-color: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 2rem;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 {
            font-size: 1.875rem;
            font-weight: 600;
            color: var(--text-color);
            margin: 0;
        }

        .btn-back {
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            color: var(--secondary-color);
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            padding: 2rem;
            border: 1px solid var(--border-color);
        }

        .field {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .field:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--label-color);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .value {
            font-size: 1rem;
            color: var(--text-color);
            white-space: pre-wrap;
            word-break: break-word;
        }

        .value-null {
            color: #cbd5e1;
            font-style: italic;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .content-area {
            background-color: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #edf2f7;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><?= $title ?></h1>
            <a href="<?= base_url('articles') ?>" class="btn-back">
                ← Voltar para a lista
            </a>
        </header>

        <div class="card">
            <?php foreach ($article as $key => $value): ?>
                <div class="field">
                    <span class="label"><?= esc(str_replace('_', ' ', $key)) ?></span>
                    <?php if (is_null($value)): ?>
                        <div class="value value-null">Nulo</div>
                    <?php elseif (strlen($value) > 200): ?>
                        <div class="content-area">
                            <div class="value"><?= nl2br(esc($value)) ?></div>
                        </div>
                    <?php else: ?>
                        <div class="value"><?= esc($value) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
