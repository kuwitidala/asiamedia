<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");


if (!empty($_POST['email']) && !empty($_POST['password'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $db->prepare("SELECT * FROM users WHERE email=:email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']); 
        $_SESSION['users'] = $user;

        if (isset($user['role']) && $user['role'] === 'user') {
            header('Location: /page/account/user.php');
            exit();
        } elseif (isset($user['role']) && $user['role'] === 'admin') {
            header('Location: /php/admin/admin.php');
            exit();
        }else {
            header('Location: account.php'); // возвращаемся к странице
            exit();
        }
    } else {
        echo "Неверные данные.";
    }
} else {
    echo "Заполните все поля.";
}
?>