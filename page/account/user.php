<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
?>
       <?php
        if (!isset($_SESSION['users'])) {
        }
        $user = $_SESSION['users'];?>

                    <div class="Content">
                        <div class="USER-account">
                            <div class="USER-account-content">
                                <div class="user-infa">
                                    <img src="/image/user-img/user.jpg" alt="User Image">
                                    <h2><?= htmlspecialchars($user['name']) ?></h2>
                                    <h3><?= htmlspecialchars($user['email']) ?></h3>
                                    <h3>Пароль скрыт</h3>
                                    <a href="/page/account/user_edit.php"><button type="submit">Редактировать</button></a>
                                    <a href="/php/register/logout.php"><p>Выход</p></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="Viewing_history">
                        <h2>История просмотра</h2>
                            <div class="Viewing_history-video">
                                <div class="User-viewed_videos">
                                    <img src="/image/catalog/ansatsuKyoushitsu.webp">
                                    <p>Класс убийц</p>
                                </div>

                                <div class="User-viewed_videos">
                                    <img src="/image/catalog/angel.webp">
                                    <p>Ангел кровопролития</p>
                                </div>

                                <div class="User-viewed_videos">
                                    <img src="/image/catalog/frieren.webp">
                                    <p>Провожающая в последний путь Фрирен</p>
                                </div>

                                <div class="User-viewed_videos">
                                    <img src="/image/catalog/soloLeveling.webp">
                                    <p>Поднятие уровня в одиночку</p>
                                </div>
                            </div>
                    </div>

                    <div class="User_favorites">
                        <h2>Моё избранное</h2>
                        <div class="User-Favorites-Video">

                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/news/Атака Титанов1.jpg" alt="Атака Титанов">
                                    <p>Атака Титанов</p>
                                </div>
                            </a>

                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/news/Бригада пылающего пламени1.jpg" alt="Бригада пылающего пламени">
                                    <p>Бригада пылающего пламени</p>
                                </div>
                            </a>
                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/news/Дни Сакамото.jpg" alt="Дни Сакамото">
                                    <p>Дни Сакамото</p>
                                </div>
                            </a>

                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/news/Моя геройская академия1.jpg" alt="Моя геройская академия">
                                    <p>Моя геройская академия</p>
                                </div>
                            </a>
                            
                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/series/volleyball.webp" alt="Волейбол">
                                    <p>Волейбол</p>
                                </div>
                            </a>
                            
                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/series/natsume.webp" alt="Тетрадь дружбы нацуме">
                                    <p>Тетрадь дружбы нацуме</p>
                                </div>
                            </a>
                            
                            
                            <a href="#"><!--ссылка на видео-->
                                <div class="Favorites-Video">
                                    <img src="/image/series/demonSlayer.webp" alt="Клинок, рассекающий демонов">
                                    <p>Клинок, рассекающий демонов</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?
include("{$template_path}/{$footer_name}");   
?>