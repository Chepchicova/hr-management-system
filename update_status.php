<?php include 'config.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    if (in_array($status, ['active', 'inactive', 'on_leave'])) {
        $stmt = $conn->prepare("UPDATE employees SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}
header("Location: index.php");
?>
