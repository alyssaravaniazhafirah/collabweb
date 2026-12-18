<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryKu / <?= h($pageTitles[$page]) ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=20261218-2">
    <link rel="stylesheet" href="assets/css/report-filter.css?v=20261218-1">
    <link rel="stylesheet" href="assets/css/nota.css?v=20261218-2">
</head>
<body<?= isOwner() ? ' class="owner-app"' : '' ?>>
<div class="app-shell">
