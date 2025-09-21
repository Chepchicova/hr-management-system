<?php include 'config.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $department = htmlspecialchars($_POST['department']);
    $dob = $_POST['date_of_birth'];

    if ($title && $department && $dob) {
        $stmt = $conn->prepare("INSERT INTO employees (title, department, date_of_birth) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $department, $dob);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить сотрудника</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-4">
    <a href="index.php" class="btn-back">← Назад к списку</a>
    
    <div class="form-container">
        <h2 class="form-title">Добавить сотрудника</h2>

        <form method="POST">
            <div class="mb-3">
                <input type="text" name="title" class="form-control" placeholder="ФИО и должность" required>
            </div>
            
            <div class="mb-3">
                <input type="text" name="department" class="form-control" placeholder="Отдел" required>
            </div>
            
            <div class="mb-3">
                <input type="date" name="date_of_birth" class="form-control" required>
                <div class="date-hint">Выберите дату рождения</div>
            </div>
            
            <button type="submit" class="btn btn-success btn-form">Сохранить</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>