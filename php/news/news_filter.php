<?
$query = "SELECT * FROM `news` WHERE category = 'Аниме'";
$dbResult = $db->query($query);
$news_anime = $dbResult->fetchAll(PDO::FETCH_ASSOC);
$dbResult->closeCursor();

$query = "SELECT * FROM `news` WHERE category = 'Сериал'";
$dbResult = $db->query($query);
$news_series = $dbResult->fetchAll(PDO::FETCH_ASSOC);
$dbResult->closeCursor();

$query = "SELECT * FROM `news` WHERE category = 'Аниме' LIMIT 4";
$dbResult = $db->query($query);
$news_index_anime = $dbResult->fetchAll(PDO::FETCH_ASSOC);
$dbResult->closeCursor();

$query = "SELECT * FROM `news` WHERE category = 'Сериал' LIMIT 4";
$dbResult = $db->query($query);
$news_index_series = $dbResult->fetchAll(PDO::FETCH_ASSOC);
$dbResult->closeCursor();
?>