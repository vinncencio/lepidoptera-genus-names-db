<?php
require('config.php');
require('db.php');

// if (isset($_GET['theme'])){
//     if ($_GET['theme'] == 'light'){
//         setcookie('theme', 'light', time()+3600*30);
//         header('Location: '. HOST);
//     }
//     if ($_GET['theme'] == 'dark'){
//         setcookie('theme', 'dark', time()+3600*30);
//         header('Location: '. HOST);
//     }
// }

include(ROOT . 'templates/head.php');
include(ROOT . 'templates/header.php');
?>

<main class="main">
    <section class="section-desc">
        <p class="description">База данных таксономических названий чешуекрылых насекомых (Lepidoptera Taxon Names Database).</p>
    </section>
    <section class="search-section">
        <div class="search-header">поиск таксонов / taxon search</div>
        <form name="search" method="post" action="search.php" class="search-form">
            <div class="search-title">
                <label for="search-taxon" class="search-label">введите название / input the name:</label>
            </div>
            <div class="search-inputs">
                <input name="query" type="search" class="search-input" placeholder="Поиск" />
                <button class="search-btn" type="submit">найти</button>
            </div>
        </form>
    </section>
</main>
<?php
include(ROOT . 'templates/footer.php');
?> 
