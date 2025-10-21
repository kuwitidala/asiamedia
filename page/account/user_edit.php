<?php
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
include("{$php_script_path}/account/edit_user.php");
?>

<div class="Content">
    <div class="User_content">
        <div class="User_Edit">
            <h1>Редактировать</h1>
            <img src="/image/user-img/user.jpg" alt="user img">
            <form  class="form_user_edit" action="" method="POST">
                <input type="Text" name="name" value="<?= htmlentities($user['name']) ?>">
                <input type="Email" name="email" value="<?= htmlentities($user['email']) ?>">
                <input type="Password" name="password" placeholder="Пароль (оставьте пустым, чтобы не менять)">
                <button  class = "BUtton" type="submit">Сохранить</button>
                <a href="/page/account/user.php" class="Back-link">
                     <p class="Back-heading">Назад</p>
               </a>
            </form>
        </div>
    </div>
    
</div>