<?php
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");

// Проверка, авторизован ли пользователь
$authUser = null;
if (isset($_SESSION['users'])) {
    $authUser = $_SESSION['users'];
}

?>
        <div class="Content">
            <div class="auth-section">
                <div class="auth-login">
                   <?if (isset($_SESSION['message'])) {
                        echo "<div class=\"new-message\">{$_SESSION['message']}</div>";
                        unset($_SESSION['message']);
                    }?>
                    <h2>Войти в аккаунт</h2>
                    <form class="auth-form" method="POST" action="/php/auth/login_process.php">
                        <label for="login-name">Email:</label>
                        <input type="text" id="login-name" name="email" placeholder="Введите email" required>

                        <label for="login-password">Пароль:</label>
                        <input type="password" id="login-password" name="password" placeholder="Введите пароль" required>

                        <button type="submit">Войти</button>
                    </form>
                    <p>или <a href="register.php">зарегистрироваться</a></p>
                </div>
            </div>
        </div>
<?
include("{$template_path}/{$footer_name}");   
?>