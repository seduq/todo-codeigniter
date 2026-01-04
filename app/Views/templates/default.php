<!doctype html>
<html>
    <head>
        <title><?= $this->renderSection('page_title', true) ?></title>
        <meta charset="UTF-8">
        <meta name="description" content="A simple to-do application built with CodeIgniter.">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="author" content="Seduq Tempest">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    </head>
<body>
  <div class="container mt-4 vstack gap-4">
    <header>
        <h1><?= $this->renderSection('page_title', true) ?></h1>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand d-lg-none" href="<?= site_url('/') ?>">Todo App</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('/todos') ?>">Todos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('/about') ?>">About</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer>
        <em>&copy; 2022 Seduq Tempest</em>
    </footer>
  </div>
    <?= $this->renderSection('scripts') ?>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url('assets/js/bundle.js') ?>"></script>
</body>
</html>