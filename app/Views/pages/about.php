<?= $this->extend('templates/default') ?>

<?= $this->section('page_title') ?>About<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">How to Create a Todo List</h5> 
    <p>Creating a todo list can help you manage your tasks effectively. Here are the steps to create one:</p>
    <ol>
      <li><strong>Identify Your Tasks:</strong> Write down all the tasks you need to complete.</li>
      <li><strong>Prioritize:</strong> Organize your tasks by priority, focusing on what needs to be done first.</li>
      <li><strong>Set Deadlines:</strong> Assign deadlines to each task to keep yourself accountable.</li>
      <li><strong>Choose a Format:</strong> Decide whether you want a digital list (using apps or software) or a physical one (like a notebook).</li>
      <li><strong>Review Regularly:</strong> Check your list daily or weekly to track your progress and make adjustments as needed.</li>
    </ol>
  </div>
</div>
<?= $this->endSection() ?>
