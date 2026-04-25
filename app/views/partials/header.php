<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<?php foreach (flashes() as $flash): ?>
    <span data-toast="<?= e($flash['message']) ?>" data-toast-class="<?= e($flash['class']) ?>"></span>
<?php endforeach; ?>

