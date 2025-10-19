<?php include 'db.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
  <a href="task.php" class="btn btn-primary">Go to Tasks</a>
  <a href="logout.php" class="btn btn-danger">Logout</a>
</body>
</html