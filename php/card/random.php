<?php
$query = "SELECT id FROM `catalog` ORDER BY RAND() LIMIT 1;";
$randomResult = $db->query($query);
$random = $randomResult->fetch();
$dbResult->closeCursor();
?>