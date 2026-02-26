<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>rest-api</title>
</head>

<body>
    <section class="container my-5">
        <h2 class="display-5 mb-4 text-center">Документация API: Task Management</h2>

        <p class="lead text-center mb-5">
            Все ответы возвращаются в формате JSON с полями <code>status</code>, <code>message</code> и
            <code>data</code>.
        </p>

        <div class="accordion" id="apiDocsAccordion">

            <!-- GET /api/tasks -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingIndex">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseIndex" aria-expanded="false" aria-controls="collapseIndex">
                        GET /api/tasks — Список задач
                    </button>
                </h2>
                <div id="collapseIndex" class="accordion-collapse collapse" aria-labelledby="headingIndex"
                    data-bs-parent="#apiDocsAccordion">
                    <div class="accordion-body">
                        <pre>{
  "status": "success",
  "message": "Список задач",
  "data": [
    { "id": 1, "title": "Сделать тестовое задание", "description": "Написать CRUD на Laravel", "status": "pending" }
  ]
}</pre>
                    </div>
                </div>
            </div>

            <!-- POST /api/tasks -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingStore">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseStore" aria-expanded="false" aria-controls="collapseStore">
                        POST /api/tasks — Создать задачу
                    </button>
                </h2>
                <div id="collapseStore" class="accordion-collapse collapse" aria-labelledby="headingStore"
                    data-bs-parent="#apiDocsAccordion">
                    <div class="accordion-body">
                        <p>Пример запроса:</p>
                        <pre>{
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending"
}</pre>
                        <p>Пример ответа:</p>
                        <pre>{
  "status": "success",
  "message": "Задача успешно создана",
  "data": {
    "id": 2,
    "title": "Новая задача",
    "description": "Описание задачи",
    "status": "pending"
  }
}</pre>
                    </div>
                </div>
            </div>

            <!-- GET /api/tasks/{id} -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingShow">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseShow" aria-expanded="false" aria-controls="collapseShow">
                        GET /api/tasks/{id} — Получить задачу
                    </button>
                </h2>
                <div id="collapseShow" class="accordion-collapse collapse" aria-labelledby="headingShow"
                    data-bs-parent="#apiDocsAccordion">
                    <div class="accordion-body">
                        <p>Пример ответа:</p>
                        <pre>{
  "status": "success",
  "message": "Задача найдена",
  "data": {
    "id": 2,
    "title": "Новая задача",
    "description": "Описание задачи",
    "status": "pending"
  }
}</pre>
                        <p>Если задача не найдена:</p>
                        <pre>{
  "status": "error",
  "message": "Задача не найдена"
}</pre>
                    </div>
                </div>
            </div>

            <!-- PUT /api/tasks/{id} -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingUpdate">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseUpdate" aria-expanded="false" aria-controls="collapseUpdate">
                        PUT /api/tasks/{id} — Обновить задачу
                    </button>
                </h2>
                <div id="collapseUpdate" class="accordion-collapse collapse" aria-labelledby="headingUpdate"
                    data-bs-parent="#apiDocsAccordion">
                    <div class="accordion-body">
                        <p>Пример запроса:</p>
                        <pre>{
  "title": "Обновлённая задача",
  "description": "Новое описание",
  "status": "done"
}</pre>
                        <p>Пример ответа:</p>
                        <pre>{
  "status": "success",
  "message": "Задача успешно обновлена",
  "data": {
    "id": 2,
    "title": "Обновлённая задача",
    "description": "Новое описание",
    "status": "done"
  }
}</pre>
                    </div>
                </div>
            </div>

            <!-- DELETE /api/tasks/{id} -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingDelete">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseDelete" aria-expanded="false" aria-controls="collapseDelete">
                        DELETE /api/tasks/{id} — Удалить задачу
                    </button>
                </h2>
                <div id="collapseDelete" class="accordion-collapse collapse" aria-labelledby="headingDelete"
                    data-bs-parent="#apiDocsAccordion">
                    <div class="accordion-body">
                        <p>Пример успешного удаления:</p>
                        <pre>{
  "status": "success",
  "message": "Задача успешно удалена"
}</pre>
                        <p>Если задачи нет:</p>
                        <pre>{
  "status": "success",
  "message": "Задачи не существовало, но всё ок"
}</pre>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
