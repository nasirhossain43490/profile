<?php include 'db.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Create Task
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['task_name'])) {
  $task = $_POST['task_name'];
  $user_id = $_SESSION['user_id'];
  $conn->query("INSERT INTO tasks (user_id, task_name) VALUES ('$user_id', '$task')");
}

// Delete Task
if (isset($_GET['delete'])) {
  $task_id = $_GET['delete'];
  $conn->query("DELETE FROM tasks WHERE id='$task_id'");
}

$tasks = $conn->query("SELECT * FROM tasks WHERE user_id=" . $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Tasks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <Tasks>Tasks</h2>

  <form method="POST" class="mb-3">
    <input class="form-control mb-2" type="text" name="task_name" placeholder="New Task" required>
    <button class="btn btn-success">Add Task</button>
  </form>

  <ul class="list-group">
    <?php while($row = $tasks->fetch_assoc()): ?>
      <li class="list-group-item d-flex justify-content-between">
        <?= htmlspecialchars($row['task_name']) ?>
        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
      </li>
    <?php endwhile; ?>
  </ul>

  <a href="profile.php" class="btn btn-secondary mt-3">Back</a>
</body>
</html>