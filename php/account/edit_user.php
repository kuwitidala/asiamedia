<?php
if (!isset($_SESSION['users'])) {
    // Обработка, например, редирект или сообщение
    exit;
}

$user = $_SESSION['users'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $user['id'];
    // Получение данных из формы
    $name = $_POST['name'];
    $email = $_POST['email'];
    $passwordInput = $_POST['password'];

    $updates = [];
    $params = [':id' => $id];

    if (!empty($name)) {
        $updates[] = "name = :name";
        $params[':name'] = $name;
    }

    if (!empty($email)) {
        $updates[] = "email = :email";
        $params[':email'] = $email;
    }

    if (!empty($passwordInput)) {
        // Хешируем пароль перед сохранением
        $hashedPassword = password_hash($passwordInput, PASSWORD_DEFAULT);
        $updates[] = "password = :password";
        $params[':password'] = $hashedPassword;
    }

    if (!empty($updates)) {
        $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = :id";
        $stmt = $db->prepare($query);
        if ($stmt->execute($params)) {
            // Обновляем $user новыми данными из базы
            $result = $db->prepare("SELECT * FROM users WHERE id = :id");
            $result->execute([':id' => $id]);
            $user = $result->fetch(PDO::FETCH_ASSOC);
            $_SESSION['users'] = $user;

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        } else {
            echo "Ошибка изменения.";
        }
    } else {
        // Если ничего не было изменено, можно просто перезагрузить страницу
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}
?>