<?
include("{$_SERVER['DOCUMENT_ROOT']}/php/core.php");
include("{$template_path}/{$header_name}");
include("{$php_script_path}/catalog/catalog_card.php");
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>
        <div class="content">
            
            <div class="catalog-content">
                <div class="catalog-filter">
                    <div class="button-container">
                        <button onclick="toggleContent('filter-button1')"><h1>Фильтр</h1></button>
                        <div class="hundred-link">            
                            <?php
                                $hundred_options = [
                                    'rating' => 'Топ 100'
                                ];

                                $current_page = isset($page) ? $page : 1;
                        
                                foreach ($hundred_options as $key => $hundred) {
                                    
                                    $sort_value = isset($hundred_filter) ? $hundred_filter : '';
                                    
                                    $params = [
                                        'page' => $current_page,
                                        'sort' => $sort_value ? $sort_value : $key 
                                    ];
                        
                                    $url = '?' . http_build_query($params);
                        
                                    echo '<a href="' . htmlspecialchars($url) . '"><h2>' . htmlspecialchars($hundred) . '</h2></a>';
                                }
                            ?>
                        </div>
                    </div>
                    <div id="filter-button1" class="filter-button">
                        <div class="filter-anime">
                            <div class="filter-anime-genre">
                                <h3>Жанр</h3>
                                    <ul>
                                        <?php
                                            foreach ($catalog_genre as $genre) {
                                                echo '<li><a href="?page=' . $page . '&&genre=' . urlencode($genre['name']) . '">' . htmlspecialchars($genre['name']) . '</a></li>';
                                            }
                                        ?>
                                    </ul>
                            </div>
                            <div class="filter-anime-country">
                                <h3>Страны</h3>
                                <ul>
                                    <?php
                                    foreach ($catalog_country as $country) {
                                        echo '<li><a href="?page=' . $page . '&&country=' . urlencode($country['name']) . '">' . htmlspecialchars($country['name']) . '</a></li>';
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="filter-anime-status">
                                <h3>Статус</h3>
                                <ul>
                                    <?php
                                    foreach ($catalog_status as $status) {
                                        echo '<li><a href="?page=' . $page . '&&status=' . urlencode($status['name']) . '">' . htmlspecialchars($status['name']) . '</a></li>';
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="filter-anime-age">
                                <h3>Возрастное ограничение</h3>
                                <ul>
                                    <?php
                                    foreach ($catalog_age as $age) {
                                        echo '<li><a href="?page=' . $page . '&&age=' . urlencode($age['name']) . '">' . htmlspecialchars($age['name']) . '</a></li>';
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="filter-anime-sort">
                                <h3>Сортировать по</h3>
                                <ul>
                                    <?php
                                    $sort_options = [
                                        'name' => 'По алфавиту',
                                        'date' => 'По дате обновления',
                                        'rating' => 'По рейтингу'
                                    ];
                            
                                    $page_value = isset($page) ? $page : 1; 
                                    $current_sort_filter = isset($sort_filter) ? $sort_filter : '';
                            
                                    foreach ($sort_options as $key => $sort) {
                                        $params = [
                                            'page' => $page_value,
                                            'sort' => $key
                                        ];
                                        $url = '?' . http_build_query($params);
                                        echo '<li><a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($sort) . '</a></li>';
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="catalog">
                    <?php if (count($sql_catalog_arr) > 0) { ?>
                        <?php foreach ($sql_catalog_arr as $sql_catalog_elem) { ?>
                    <div class="catalog-card" onclick="location.href='card.php?id=<?= $sql_catalog_elem['id']?>'">
                        <div class="catalog-card-img">
                            <img src="/<?=$sql_catalog_elem['img']?>">
                        </div>
                        <div class="catalog-card-name"><?=$sql_catalog_elem['name']?></div>
                        <input type = "hidden" value="(<?php echo htmlspecialchars($sql_catalog_elem['genre']); ?>)">
                    </div>
                    <?php } ?>
                <?php } else {
                    echo "Ничего не нашли :(";
                    } ?>
                </div>
            </div>
        </div>
<script src="../js/script.js"></script>
<?
include("{$template_path}/{$footer_name}");   
?>