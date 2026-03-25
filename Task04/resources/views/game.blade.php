<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task04 — Игра НОД</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <main class="container">
        <section class="panel">
            <h1>ЛР4 — Laravel</h1>
            <p class="muted">Игра: найти НОД двух чисел.</p>

            <form id="start-form" class="stack">
                <label for="player-name">Имя игрока</label>
                <input id="player-name" name="playerName" type="text" maxlength="255" placeholder="Введите имя">
                <button type="submit">Начать новую игру</button>
            </form>

            <p id="start-message" class="message"></p>

            <section id="game-card" class="card" hidden>
                <div><strong>Игрок:</strong> <span id="current-player">—</span></div>
                <div><strong>Раунд:</strong> <span id="current-round">—</span></div>
                <div class="question">
                    <strong>Вопрос:</strong>
                    <p id="question-text"></p>
                </div>

                <form id="answer-form" class="stack">
                    <label for="answer-input">Ваш ответ</label>
                    <input id="answer-input" type="number" placeholder="Введите НОД">
                    <button type="submit">Ответить</button>
                </form>

                <div id="step-feedback" class="message"></div>
            </section>
        </section>

        <section class="panel">
            <div class="toolbar">
                <h2>История игр</h2>
                <button id="refresh-history" type="button">Обновить</button>
            </div>
            <div id="history-list" class="stack"></div>
        </section>

        <section class="panel">
            <h2>Детали игры</h2>
            <div id="game-details" class="stack">
                <p class="muted">Выберите игру из истории.</p>
            </div>
        </section>
    </main>

    <script src="/app.js"></script>
</body>
</html>
