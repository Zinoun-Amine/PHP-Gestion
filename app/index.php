<?php
require 'db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255)
)");

$tasks = $pdo->query("SELECT * FROM tasks")-> fetchALL(PDO::FETCH_ASSOC);
?>

<h1>Task Manager</h1>

<form action="add_task.php" method="POST">
    <input name="title" placeholder="Nouvelle tache">
    <button>Ajouter</button>
</form>

<ul>
<?php foreach ($tasks as $task): ?>
    <li>
        <?= $task['title'] ?>
        <a href="delete_task.php?id=<?= $task['id'] ?>">Supprimer</a>
    </li>
<?php endforeach; ?>
</ul>