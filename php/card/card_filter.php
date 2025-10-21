<?php
$query = 'SELECT * FROM catalog ORDER BY `rating` DESC LIMIT 20';
$dbResult = $db->query($query);
$cards = $dbResult->fetchAll();
$dbResult->closeCursor();


?>