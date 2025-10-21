<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
include("{$php_script_path}/register/register_insert.php");
?>


<div class="content">
        <div class="register-section">
            <div class="auth-register" id="register">
                <h2>Создать аккаунт</h2>
                <?php
                // Вывод сообщений
                if (!empty($messages)) {
                    foreach ($messages as $msg) {
                        $color = (strpos($msg, 'ошибка') !== false || strpos($msg, 'не') !== false) ? 'red' : 'green';
                        echo "<p style='color: $color;'>".htmlspecialchars($msg)."</p>";
                    }
                }
                ?>
                <form class="auth-form" method="post" action="">
                    <label for="reg-name">Логин</label>
                    <input type="text" id="reg-name" name="name" placeholder="Введите логин" required>

                    <label for="reg-email">Email</label>
                    <input type="email" id="reg-email" name="email" placeholder="Введите email" required>

                    <label for="reg-password">Пароль</label>
                    <input type="password" id="reg-password" name="password" placeholder="Введите пароль" required>

                    <label for="reg-confirm">Подтвердите пароль</label>
                    <input type="password" id="reg-confirm" name="confirm_password" placeholder="Подтвердите пароль" required>

                    <button type="submit">Зарегистрироваться</button>
                </form>
            </div>
        </div>
</div>
<?
include("{$template_path}/{$footer_name}");   
?>