<?= $this->extend('templates/default') ?>

<?= $this->section('page_title') ?>
<?= isset($todo) ? 'Edit Todo' : 'Create Todo' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= isset($todo)
  ? site_url('todos/' . $todo['id'])
  : site_url('todos') ?>" method="post">
    <?= csrf_field() ?>
    <?php if (isset($todo)): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div class="mb-3">
        <label for="task" class="form-label">Task Description</label>
        <input type="text" class="form-control" id="task" name="task" value="<?= isset(
          $todo,
        )
          ? esc($todo['task'])
          : old('task') ?>" required maxlength="255">
    </div>

    <?php if (isset($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                  <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary"><?= isset($todo)
      ? 'Update'
      : 'Create' ?></button>
</form>
<?= $this->endSection() ?>
