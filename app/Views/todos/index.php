<?= $this->extend('templates/default') ?>

<?= $this->section('page_title') ?>
Todo List
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<button class="btn btn-primary mb-3" id="addNewTodo">Add New Todo</button>
<?php foreach ($todos as $todo): ?>
    <div class="card mb-2 p-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title"><?= esc($todo['task']) ?></h5>
                <p class="card-text">Status: 
                    <?php if ($todo['is_completed']): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </p>
                <a href="<?= site_url(
                  'todos/' . $todo['id'],
                ) ?>" class="btn btn-info btn-sm">View Details</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.querySelector('button#addNewTodo')
    .addEventListener('click', 
    function() {
        window.location.href = "<?= site_url('todos/new') ?>";
    });
</script>
<?= $this->endSection() ?>
