<?php foreach ($todos as $todo): ?>
    <div>
        <h3><?php echo esc($todo['task']); ?></h3>
        <p>Status: <?php echo $todo['is_completed'] ? 'Completed' : 'Pending'; ?></p>
    </div>
<?php endforeach; ?>