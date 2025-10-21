<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
include("{$php_script_path}/news/news_filter.php");
?>

<div class="Content">
    <div class="news">
        <h1>Новости</h1>
        <div id="newsContainerAnime">
            <h2>Аниме новости</h2>
            <div class="News-Content" id="newsContainer">
                <?php $counter = 0; ?>
                <?php foreach ($news_anime as $element) { ?>
                    <div class="Blok-News" 
                    <?php if ($counter >= 4) echo 'style="display:none;"'; ?>>
                        <a href="news_full.php?id=<?= intval($element['id']) ?>">
                            <img src="/<?= $element['img'] ?>" alt="<?= htmlspecialchars($element['name']) ?>" />
                            <h2><?= htmlspecialchars($element['name']) ?></h2>
                            <p><?= htmlspecialchars($element['text']) ?></p>
                            <span class="Data-news"><?= htmlspecialchars($element['date']) ?></span>
                        </a>
                    </div>
                    <?php $counter++; ?>
                <?php } ?>
            </div>
            <button class='MoreBth' id="MoreBtn1">Ещё</button>
        </div>
        
        <div id="newsContainerSeries">
        <h2>Новости дорам и сериалов</h2>
        <div class="News-Content" id="newsContainer">
            <?php $counter = 0; ?>
            <?php foreach ($news_series as $element) { ?>
                <div class="Blok-News" 
                <?php if ($counter >= 4) echo 'style="display:none;"'; ?>>
                    <a href="news_full.php?id=<?= intval($element['id']) ?>">
                        <img src="/<?= $element['img'] ?>" alt="<?= htmlspecialchars($element['name']) ?>" />
                        <h2><?= htmlspecialchars($element['name']) ?></h2>
                        <p><?= htmlspecialchars($element['text']) ?></p>
                        <span class="Data-news"><?= htmlspecialchars($element['date']) ?></span>
                    </a>
                </div>
                <?php $counter++; ?>
            <?php } ?>
        </div>
        <button class='MoreBth' id="MoreBtn2">Ещё</button>
    </div>
</div>

<script>
document.getElementById('MoreBtn1').addEventListener('click', function() {
    const hiddenNews = document.querySelectorAll('#newsContainer .Blok-News[style*="display:none"]');
    for (let i = 0; i < 8 && i < hiddenNews.length; i++) {
        hiddenNews[i].style.display = 'block';
    }
    if (document.querySelectorAll('#newsContainer .Blok-News[style*="display:none"]').length === 0) {
        this.style.display = 'none';
    }
});
document.getElementById('MoreBtn2').addEventListener('click', function() {
    const hiddenNews = document.querySelectorAll('#newsContainer .Blok-News[style*="display:none"]');
    for (let i = 0; i < 8 && i < hiddenNews.length; i++) {
        hiddenNews[i].style.display = 'block';
    }
    if (document.querySelectorAll('#newsContainer .Blok-News[style*="display:none"]').length === 0) {
        this.style.display = 'none';
    }
});
</script>

<?
include("{$template_path}/{$footer_name}");   
?>