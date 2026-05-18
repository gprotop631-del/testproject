<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Test Assignment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 600px;
            width: 90%;
        }
        h1 { color: #333; margin-bottom: 16px; }
        p { color: #555; line-height: 1.6; }
        a { color: #667eea; }
        ul { margin-top: 12px; padding-left: 20px; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Тестовое задание</h1>
        <p>Доступные эндпоинты:</p>
        <ul>
            <li><code>/api/jokes</code> — JSON массив шуток из БД</li>
            <li><code>/api/visit</code> — POST для записи посещения</li>
            <li><code>/api/visit/stats</code> — JSON статистика посещений</li>
            <li><a href="/stats">/stats</a> — страница статистики с авторизацией</li>
        </ul>
    </div>
</body>
</html>
