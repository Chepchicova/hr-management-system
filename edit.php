<?php include 'config.php'; ?>
<?php
// Проверка наличия ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$row = $result->fetch_assoc();

// Если сотрудник не найден
if (!$row) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $department = htmlspecialchars($_POST['department']);
    $dob = $_POST['date_of_birth'];
    
    $stmt = $conn->prepare("UPDATE employees SET title=?, department=?, date_of_birth=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $department, $dob, $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать сотрудника</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-4">
    <a href="index.php" class="btn-back">← Назад к списку</a>
    
    <div class="form-container">
        <h2 class="form-title">Редактировать данные сотрудника</h2>

        <form method="POST">
            <div class="mb-3">
                <input type="text" name="title" class="form-control" 
                       value="<?= htmlspecialchars($row['title']) ?>" 
                       placeholder="ФИО и должность" required>
            </div>
            
            <div class="mb-3">
                <input type="text" name="department" class="form-control" 
                       value="<?= htmlspecialchars($row['department']) ?>" 
                       placeholder="Отдел" required>
            </div>
            
            <div class="mb-3">
                <input type="date" name="date_of_birth" class="form-control" 
                       value="<?= $row['date_of_birth'] ?>" required>
                <div class="date-hint">Дата рождения</div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-form">Обновить данные</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>