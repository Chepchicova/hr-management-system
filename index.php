<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Сотрудники</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-4">
    <h2 class="page-title">Список сотрудников</h2>

    <a href="add.php" class="btn btn-success mb-3">Добавить сотрудника</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Имя</th>
                <th>Отдел</th>
                <th>Дата рождения</th>
                <th>Статус</th>
                <th>Дата добавления</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM employees ORDER BY created_at DESC");
            while ($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $name = htmlspecialchars($row['title']);
                $department = htmlspecialchars($row['department']);
                $dob = $row['date_of_birth'];
                $status = $row['status'];
                $created = date('d.m.Y H:i', strtotime($row['created_at'])); // форматирование даты

                echo "<tr>
                    <td>$name</td>
                    <td>$department</td>
                    <td>$dob</td>
                    <td>
                        <form method='POST' action='update_status.php' style='display:inline;'>
                            <input type='hidden' name='id' value='$id'>
                            <select name='status' onchange='this.form.submit()' class='form-select form-select-sm'>
                                <option value='active' ".($status === 'active' ? 'selected' : '').">Активен</option>
                                <option value='inactive' ".($status === 'inactive' ? 'selected' : '').">Неактивен</option>
                                <option value='on_leave' ".($status === 'on_leave' ? 'selected' : '').">В отпуске</option>
                            </select>
                        </form>
                    </td>
                    <td>$created</td>
                    <td>
                        <a href='edit.php?id=$id' class='btn btn-primary btn-sm'>Редактировать</a>
                        <button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#confirmDeleteModal' onclick=\"setDeleteData('$name', $id)\">Удалить</button>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmDeleteLabel">Подтвердите удаление</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
          </div>
          <div class="modal-body">
            Вы уверены, что хотите удалить сотрудника <strong id="employeeName"></strong>?
          </div>
          <div class="modal-footer">
            <form id="deleteForm" method="GET" action="delete.php">
              <input type="hidden" name="id" id="employeeId">
              <button type="submit" class="btn btn-danger">Да</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Нет</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script>
    function setDeleteData(name, id) {
        document.getElementById('employeeName').textContent = name;
        document.getElementById('employeeId').value = id;
    }
    </script>
</body>
</html>
