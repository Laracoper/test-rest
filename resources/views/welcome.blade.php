
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проект Todo API - Документация</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">
        <h1>Проект Todo API</h1>
        <p class="lead">Это простое API для управления задачами (To-Do List), разработанное с использованием <strong>Laravel</strong> и контейнеров <strong>Docker</strong> с помощью <strong>Laravel Sail</strong>.</p>

        <h2>Установка</h2>
        <p>Для установки и запуска проекта локально выполните следующие шаги.</p>

        <h3>1. Клонируйте репозиторий</h3>
        <pre><code>git clone https://github.com/Laracoper/test-rest.git
cd test-rest</code></pre>

        <h3>2. Установите зависимости с помощью Laravel Sail</h3>
        <p>1. Убедитесь, что у вас установлен <strong>Docker</strong> и <strong>Docker Compose</strong>.</p>
        <p>2. Запустите окружение с контейнерами Sail:</p>
        <pre><code>./vendor/bin/sail up -d</code></pre>
        <p>Эта команда поднимет все необходимые контейнеры в фоновом режиме (например, базы данных и веб-сервер).</p>

        <h3>3. Запуск миграций базы данных</h3>
        <pre><code>./vendor/bin/sail artisan migrate</code></pre>

        <h3>4. Запуск сервера</h3>
        <pre><code>./vendor/bin/sail artisan serve</code></pre>
        <p>Теперь сервер будет доступен по адресу <a href="http://localhost:8088" target="_blank">http://localhost:8088</a>.</p>

        <hr>

        <h2>API Эндпоинты</h2>

        <h3>Создание задачи</h3>
        <p><strong>POST</strong> /api/tasks — Создаёт новую задачу.</p>
        <p><strong>Параметры</strong>:</p>
        <ul>
            <li><strong>title</strong> (string, обязательно) — название задачи</li>
            <li><strong>description</strong> (string, необязательно) — описание задачи</li>
            <li><strong>status</strong> (string) — статус задачи (по умолчанию: <code>pending</code>)</li>
        </ul>
        <p><strong>Пример запроса:</strong></p>
        <pre><code>{
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending"
}</code></pre>

        <p><strong>Пример ответа:</strong></p>
        <pre><code>{
  "id": 1,
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending",
  "created_at": "2026-02-26T12:34:56.000000Z",
  "updated_at": "2026-02-26T12:34:56.000000Z"
}</code></pre>

        <h3>Получение всех задач</h3>
        <p><strong>GET</strong> /api/tasks — Возвращает список всех задач.</p>
        <p><strong>Пример ответа:</strong></p>
        <pre><code>[
  {
    "id": 1,
    "title": "Новая задача",
    "description": "Описание задачи",
    "status": "pending",
    "created_at": "2026-02-26T12:34:56.000000Z",
    "updated_at": "2026-02-26T12:34:56.000000Z"
  }
]</code></pre>

        <h3>Получение одной задачи</h3>
        <p><strong>GET</strong> /api/tasks/{id} — Возвращает задачу по ID.</p>
        <p><strong>Пример ответа:</strong></p>
        <pre><code>{
  "id": 1,
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending",
  "created_at": "2026-02-26T12:34:56.000000Z",
  "updated_at": "2026-02-26T12:34:56.000000Z"
}</code></pre>

        <h3>Обновление задачи</h3>
        <p><strong>PUT</strong> /api/tasks/{id} — Обновляет данные задачи.</p>
        <p><strong>Параметры</strong>:</p>
        <ul>
            <li><strong>title</strong> (string) — название задачи</li>
            <li><strong>description</strong> (string) — описание задачи</li>
            <li><strong>status</strong> (string) — статус задачи</li>
        </ul>
        <p><strong>Пример запроса:</strong></p>
        <pre><code>{
  "title": "Обновленная задача",
  "description": "Обновленное описание задачи",
  "status": "completed"
}</code></pre>

        <p><strong>Пример ответа:</strong></p>
        <pre><code>{
  "id": 1,
  "title": "Обновленная задача",
  "description": "Обновленное описание задачи",
  "status": "completed",
  "created_at": "2026-02-26T12:34:56.000000Z",
  "updated_at": "2026-02-26T12:34:56.000000Z"
}</code></pre>

        <h3>Удаление задачи</h3>
        <p><strong>DELETE</strong> /api/tasks/{id} — Удаляет задачу по ID.</p>
        <p><strong>Пример ответа:</strong></p>
        <pre><code>{
  "message": "Task deleted successfully."
}</code></pre>

        <hr>

        <h2>Технологии</h2>
        <ul>
            <li><strong>Laravel 8</strong> — фреймворк для PHP</li>
            <li><strong>Docker</strong> — контейнеризация через Laravel Sail</li>
            <li><strong>MySQL</strong> или <strong>SQLite</strong> — база данных (настраивается в <code>.env</code>)</li>
            <li><strong>REST API</strong> — для взаимодействия с задачами</li>
        </ul>

        <hr>

        <h2>Лицензия</h2>
        <p>MIT © Laracoper</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
