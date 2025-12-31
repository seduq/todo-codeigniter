<!doctype html>
<html>
    <head>
        <title><?= esc($title) ?></title>
        <meta charset="UTF-8">
        <meta name="description" content="A simple to-do application built with CodeIgniter.">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="author" content="Seduq Tempest">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    </head>
<body>
    <header>
        <h1><?= esc($title) ?></h1>
        <nav>
            <a href="<?= site_url('/') ?>">Home</a>
            <a href="<?= site_url('/about') ?>">About</a>
        </nav>
    </header>
<main>