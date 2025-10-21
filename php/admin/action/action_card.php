<?include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");

switch ($_GET['action']){
    case 'delete':
        deleteCard($_GET['id']);
        break;
    case 'edit':
        editCard($_GET['id']);
        break;
    case 'add':
        addCard();
        break;
};

function deleteCard($id) {
    global $db; 
    $query = "DELETE FROM catalog WHERE id = $id";
    $dbResult = $db->prepare($query);


    if ($dbResult->execute()) {
        echo 'Продукт успешно удалён.<a href="../admin.php">Назад</a>';
    } else {
        echo "Ошибка удаления.";
    }
};

function addCard() {
    global $db;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $dir  = $_SERVER['DOCUMENT_ROOT'] . '/image/catalog/';
        $bdDir = 'image/catalog/';
        if (!is_dir($bdDir)) {
            mkdir($bdDir, 0777, true);
        }
        if (isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK) {
            $imgTmpPath = $_FILES['img']['tmp_name'];
            $imgName = basename($_FILES['img']['name']);
            $uniqueName = uniqid() . '_' . $imgName;
            $destination = $bdDir . $uniqueName;
            $upload = $dir . $uniqueName;
            if (move_uploaded_file($imgTmpPath, $upload)) {
            } else {
                echo "Ошибка при сохранении изображения.";
                return;
            }
        } else {
            echo "Ошибка загрузки файла изображения.";
            return;
        }
        $name = $_POST['name'];
        $description = $_POST['description'];
        $genre = $_POST['genre'];
        $age = $_POST['age'];
        /*$date = $_POST['date'];*/
        $status = $_POST['status'];
        $country = $_POST['country'];
        $query = "INSERT INTO catalog (img, name, description, genre, age, status, country) 
        VALUES ('$destination', '$name', '$description' , '$genre', '$age',  '$status', '$country' )";
        $dbResult = $db->prepare($query);

        if ($dbResult->execute()) {
            echo 'Продукт успешно добавлен. <a href="../admin.php">Назад</a>';
        } else {
            echo "Ошибка добавления.";
        }
    }
}

function editCard($id) {
    global $db;
    
    $cardId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $dbResult = $db->prepare("SELECT * FROM catalog WHERE id = :id");
    $dbResult->execute(['id' => $cardId]);
    $card = $dbResult->fetch();

        if ($card === null) {
            echo "не найдено";
            exit; 
        }
    ?>
    <?php
    $query = "SELECT * FROM `catalog_genre`";
    $dbResult = $db->query($query);
    $catalog_genre = $dbResult->fetchAll();
    $dbResult->closeCursor();

    $query = "SELECT * FROM `catalog_country`";
    $dbResult = $db->query($query);
    $catalog_country = $dbResult->fetchAll();
    $dbResult->closeCursor();

    $query = "SELECT * FROM `catalog_status`";
    $dbResult = $db->query($query);
    $catalog_status = $dbResult->fetchAll();
    $dbResult->closeCursor();

    $query = "SELECT * FROM `catalog_age`";
    $dbResult = $db->query($query);
    $catalog_age = $dbResult->fetchAll();
    $dbResult->closeCursor();

    $query = "SELECT * FROM `catalog_sort`";
    $dbResult = $db->query($query);
    $catalog_sort = $dbResult->fetchAll();
    $dbResult->closeCursor();
    ?>
    <h1>Редактировать продукт</h1>

    <form method="POST" action="" enctype="multipart/form-data">
        <label for="img" style="font-size:20px">Изображение:</label>
        <img src="/<?= $card['img']?>" style="height:200px;">
        <input type="file" id="img" name="img" style="height:40px;" accept="img/*" required >
        <br>
        <label for="name">Название:</label>
        <input type="text" id="name" name="name" required>
        <br>
        <label for="descriptionl">Описание:</label>
        <textarea type="text" id="description" name="description" style="width:40%; height:40px;" required></textarea>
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
        <input type="submit" value="Изменить продукт" style="width:200px; height: 40px; font-size: 18px">
    </form>
<?
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $dir  = $_SERVER['DOCUMENT_ROOT'] . '/image/catalog/';
        $bdDir = 'image/catalog/';
        if (!is_dir($bdDir)) {
            mkdir($bdDir, 0777, true);
        }
        if (isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK) {
            $imgTmpPath = $_FILES['img']['tmp_name'];
            $imgName = basename($_FILES['img']['name']);
            $uniqueName = uniqid() . '_' . $imgName;
            $destination = $bdDir . $uniqueName;
            $upload = $dir . $uniqueName;
            if (move_uploaded_file($imgTmpPath, $upload)) {
            } else {
                echo "Ошибка при сохранении изображения.";
                return;
            }
        } else {
            echo "Ошибка загрузки файла изображения.";
            return;
        }
        $name = $_POST['name'];
        $description = $_POST['description'];
        $genre = $_POST['genre'];
        $age = $_POST['age'];
        /*$date = $_POST['date'];*/
        $status = $_POST['status'];
        $country = $_POST['country'];

        $query = "UPDATE catalog SET img = '$destination', name = '$name', description = '$description', 
        genre = '$genre', age = '$age', status='$status', country='$country' WHERE id = $id";
        $dbResult = $db->prepare($query);

        if ($dbResult->execute()) {
            echo 'Продукт успешно изменён. <a href="../admin.php">Назад</a>';
        } else {
            echo "Ошибка изменения.";
        }
    }
}