<?

include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");

include("{$template_path}/{$header_name}");

include("{$php_script_path}/catalog/catalog_filter.php");

if (!isset($_SESSION['users'])) {
}
$user = $_SESSION['users'];?>

<form action="admin_logout.php">
    <button type="submit">Выйти</button>
</form>
<section class="admin-content">
        <h1 class="title-adm">Каталог</h1>
        <h1 class="title-adm">Добавить</h1>

        <form method="POST" action="/php/admin/action/action_card.php?action=add" class="add-form" enctype="multipart/form-data">
            <label for="img">Изображение:</label>
            <input type="file" id="image" name="img" accept="image/*" required>
            <br>
            <label for="name">Название:</label>
            <input type="text" id="name" name="name" required>
            <br>
            <label for="descriptionl">Описание:</label>
            <textarea type="text" id="description" name="description" required></textarea>
            <br>
            <label for="country">Жанры:</label>
            <select id="genre" name="genre">
                <? foreach ($catalog_genre as $genre){?>
                <option name="genre" value="<?=$genre['name'];?>"><?=$genre['name'];?></option>
                <?}?>
            </select>
            <br>
            <label for="country">Возрастная категория:</label>
            <select id="age" name="age">
                <? foreach ($catalog_age as $age){?>
                <option name="age" value="<?=$age['name'];?>"><?=$age['name'];?></option>
                <?}?>
            </select>
            <br>
            <label for="country">Страны:</label>
            <select id="country" name="country">
                <? foreach ($catalog_country as $country){?>
                <option name="country" value="<?=$country['name'];?>"><?=$country['name'];?></option>
                <?}?>
            </select>
            <br>
            <label for="status">Статус:</label>
            <select id="status" name="status">
                <? foreach ($catalog_status as $status){?>
                <option name="status" value="<?=$status['name'];?>"><?=$status['name'];?></option>
                <?}?>
            </select>
            <br>
            <input type="submit" value="Добавить статью">
        </form>
        <?
        $query = "SELECT * FROM `catalog` WHERE 1 ";
        $dbResult = $db->query($query);
        $catalog = $dbResult->fetchAll();
        $dbResult->closeCursor();
        ?>
                    <div class="news-admin">
                        <?foreach ($catalog as $card) {?>
                        <div class="element-admin">
                            <img src="/<?= $card['img'] ?>"><br><br>
                            <b>Название: <?= $card['name'] ?></b><br><br>
                            <p>Описание: <?= $card['description'] ?></p><br>
                            <b>Жанры: <?= $card['genre'] ?></b><br><br>
                            <p>Возрастная категория: <?= $card['age'] ?></p><br>
                            <p>Страна: <?= $card['country'] ?></p><br>
                            <p>Статус: <?= $card['status'] ?></p><br>
                            <a href = "/php/admin/action/action_card.php?action=edit&id=<?= $card['id'] ?>"><button type="submit">Редактировать</a>
                            <a href = "/php/admin/action/action_card.php?action=delete&id=<?= $card['id'] ?>"><button type="submit">Удалить</a><br>
                        </div>
                        <?}?>
                    </div>
</section>
</div>