<?= $this->extend('templates/default') ?>

<?= $this->section('page_title') ?>
Todo Details
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Task Description</h5>
        <p class="card-text"><?= esc($todo['task']) ?></p>
        
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" <?= $todo['is_completed'] ? 'checked' : '' ?> disabled>
            <label class="form-check-label">
                <?= $todo['is_completed'] ? 'Completed' : 'Pending' ?>
            </label>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <?php if (!$todo['is_completed']): ?>
                <form action="<?= site_url('todos/' . $todo['id'] . '/complete') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success">Complete</button>
                </form>
            <?php endif; ?>

            <a href="<?= site_url('todos/' . $todo['id'] . '/edit') ?>" class="btn btn-warning">Edit</a>

            <form action="<?= site_url('todos/' . $todo['id']) ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this item?');">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>