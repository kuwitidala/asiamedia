<?
$page = isset($_GET['page']) ? $_GET['page'] : '';
$country_filter = isset($_GET['country']) ? $_GET['country'] : null;
$age_filter = isset($_GET['age']) ? $_GET['age'] : null;
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;
$search_filter = isset($_GET['search']) ? $_GET['search'] : null;
$sort_filter = isset($_GET['sort']) ? $_GET['sort'] : null;
$genre_filter = isset($_GET['genre']) ? $_GET['genre'] : null;
$hundred_filter = isset($_GET['rating']) ? $_GET['rating'] : null;

// Начальный SQL-запрос без условий
$sql_catalog_select = "SELECT * FROM catalog";

// Массив условий
$conditions = [];
$params = [];

if ($page == 'anime') {
    $conditions[] = "category='Аниме'";
} elseif ($page == 'series') {
    $conditions[] = "category='Сериал'";
}

// Фильтры
if ($page == 'series' || $page == 'anime') {
    if ($country_filter !== null) {
        $conditions[] = "`country` = :country";
        $params[':country'] = $country_filter;
    }
    if ($age_filter !== null) {
        $conditions[] = "`age` = :age";
        $params[':age'] = $age_filter;
    }
    if ($status_filter !== null) {
        $conditions[] = "`status` = :status";
        $params[':status'] = $status_filter;
    }
    if ($genre_filter !== null) {
        $genre_filter = "%{$genre_filter}%";
        $conditions[] = "`genre` LIKE :genre";
        $params[':genre'] = $genre_filter;
    }
}
if ($search_filter !== null) {
        $search_filter = "%{$search_filter}%";
        $conditions[] = "`name` LIKE :search";
        $params[':search'] = $search_filter;
}

// Объединение условий
if (count($conditions) > 0) {
    $sql_catalog_select .= " WHERE " . implode(' AND ', $conditions);
}
if ($page == 'series' || $page == 'anime') {
// Обработка сортировки
    switch ($hundred_filter) {
        case 'rating':
            $sql_catalog_select .= " ORDER BY `rating` DESC LIMIT 100";
            break;
    }
}
switch ($sort_filter) {
    case 'name':
        $sql_catalog_select .= " ORDER BY `name` ASC";
        break;
    case 'date':
        $sql_catalog_select .= " ORDER BY `date` DESC";
        break;
    case 'rating':
        $sql_catalog_select .= " ORDER BY `rating` DESC";
        break;
}

// Подготовка и выполнение запроса
$sql_catalog_prepare = $db->prepare($sql_catalog_select);
foreach ($params as $key => $value) {
    $sql_catalog_prepare->bindValue($key, $value);
}
$sql_catalog_prepare->execute();
$sql_catalog_arr = $sql_catalog_prepare->fetchAll();
$sql_catalog_prepare->closeCursor();