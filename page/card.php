<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");    
include("{$php_script_path}/catalog/catalog_card.php");
include("{$php_script_path}/comment/comment.php");  

$columnGenre = 'genre';
$genreValue = $card[$columnGenre]; 
$genres = explode(',', $genreValue);

$columnVideo = 'iframe';
$videoValue = $card[$columnVideo]; 
$videos = explode(';', $videoValue);

$columnSeason = 'season';
$seasonValue = $card[$columnSeason]; 
$seasons = explode(',', $seasonValue);
$videoSeasonMap = [];

$length = min(count($videos), count($seasons));

for ($i = 0; $i < $length; $i++) {
    $video = ($videos[$i]);
    $season = ($seasons[$i]);
    // Проверяем, чтобы не было повторений
    if (!isset($videoSeasonMap[$video])) {
        $videoSeasonMap[$video] = $season;
    }
}
?>
        <div class="content">
            <div class="detail-page">
                <div class="info-video">
                    <div class="info-video-img">
                        <img src="/<?=$card['img']?>" alt="Обложка" />
                    </div>
                    <div class="info-video-content">
                        <div class="title-video">
                            <p><?=$card['name']?></p>
                        </div>
                        
                        <div class="info-video-genres">
                            <?foreach ($genres as $genre) {?><div class="genre"><?=$genre;?></div><?}?>
                        </div>
                        
                        <div class="info-video-value">
                            <div class="info-item">
                            <div class="label">Вышло серий:</div>
                            <div class="value"><span class="highlight"><?=$card['all_series']?></span> из <?=$card['now_series']?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Сезон года:</div>
                            <div class="value"><?=$card['year_season']?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Год:</div>
                            <div class="value"><?=$card['year']?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Статус:</div>
                            <div class="value"><?=$card['status']?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Тип:</div>
                            <div class="value"><?=$card['type']?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Студия:</div>
                            <div class="value"><?=$card['studio']?></div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="plot-description-title"><p>Описание сюжета "<?=$card['name']?>"</p></div>
                <div class="plot-description">
                    <div class="plot-description-content">
                        <?=$card['description']?>
                    </div>
                </div>
                <div class="video-content">
                        <?
                            foreach ($videoSeasonMap as $video => $season) {?>
                                
                                <div class="video-player">
                                    <p class="video-title"><?=$season?></p>
                                    <iframe src = "<?=$video?>"   frameborder="0" allowfullscreen allow="autoplay *; fullscreen *"></iframe>
                                </div>
                            <?}?>
                </div> 
            </div>
            <div id="comment-content">
                <h1>Обсуждения</h1>
                <?php if (isset($_SESSION['users'])): ?>
                <form class="comment-form" id="commentForm" method="post" action="">
                    <textarea name="comment" id="commentText" placeholder="Введите ваш комментарий..." required></textarea>
                    <input type="hidden" name="card_id" value="<?php echo $cardId; ?>">
                    <button type="submit">Отправить</button>
                </form>
                <?php else: ?>
                        <div class="not-logged"><p>Пожалуйста, <a href="account.php">войдите</a>, чтобы оставить комментарий.</p></div>
                    <?php endif; ?>
                <div class="comments" id="commentsContainer">
                    <?foreach ($comment as $item) {?>
                    <div class="comment">
                        <div class="author"><?=$item['name'];?></div>
                        <div class="comment-text"><p><?=$item['comment'];?></p></div>
                    </div>
                    <?}?>
                </div>
            </div>
        </div>
 <?
include("{$template_path}/{$footer_name}");   
?>       
    
