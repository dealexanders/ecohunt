<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EcoHunt</title>
    <link rel="stylesheet" href="./assets/css/app.css">
</head>
<body>
    <main id="app" class="app-shell">
        <section id="screen-loading" class="screen" hidden>
            <h1>EcoHunt</h1>
            <p>Preparing your Telegram Mini App…</p>
        </section>

        <section id="screen-camera" class="screen" hidden>
            <h1>Photograph the item</h1>
            <p>Take or upload a clear photo of the reusable abandoned item.</p>
        </section>

        <section id="screen-metadata" class="screen" hidden>
            <h1>Describe the finding</h1>
            <p>Add a category and short description so neighbors know what is available.</p>
        </section>

        <section id="screen-map" class="screen" hidden>
            <h1>Pick the location</h1>
            <p>Select the exact pickup point on the map.</p>
        </section>

        <section id="screen-success" class="screen" hidden>
            <h1>Published</h1>
            <p>Your finding is ready for the Telegram group.</p>
        </section>
    </main>

    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    <script type="module" src="./assets/js/app.js"></script>
</body>
</html>
