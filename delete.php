<?php include 'config.php'; ?>
<?php
$id = intval($_GET['id']);
$conn->query("DELETE FROM employees WHERE id=$id");
header("Location: index.php");
?>
