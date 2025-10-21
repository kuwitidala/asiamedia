<?php
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
include("{$php_script_path}/news/news_detail.php");
?>

<?
if ($newsItem){?>
    <div class="content">
        <div class="News-full">
            <div class="Blok-News-full">
                <h2><?= htmlspecialchars($newsItem['name']) ?></h2>
                <img src="/<?= htmlspecialchars($newsItem['img']) ?>" alt="<?= htmlspecialchars($newsItem['name']) ?>">
                <P><?= htmlspecialchars($fullDescription) ?></P>
                <p class="News_full_data"><?= htmlspecialchars($newsItem['date']) ?></p>
            </div>
        </div>
        <?}?>
    </div>

<?
include("{$template_path}/{$footer_name}");   
?>