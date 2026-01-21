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
?>

<main class="main">
    <div class="container">
        <header class="header">
            <h2 class="title-header">База данных таксономических названий чешуекрылых насекомых </h2>
            <p class="subtitle-header">Lepidoptera Taxon-Names Database</p>
        </header>
        <div class="filters" id="searchLine">
            <input type="text" id="search-input" placeholder="введите название...">
            <select id="search-field">
                <option value="Genus" selected>Search by Genus</option>
                <!-- <option value="Family">Search by Family</option> -->
                <!-- <option value="Species">Search by Species</option> -->
            </select>
            <!-- <button class="search-btn" type="submit">найти</button> -->
            <select id="page-size">
                <option value="5">5 per page</option>
                <option value="10" selected>10 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
            </select>
        </div>
        <div class="total-results">
            <p class="total">всего найдено: <span id="totalResults"></span></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Familia</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="data-container">
                <!-- Data will be loaded here -->
            </tbody>
        </table>
        <div id="pagination-container" class="pagination">
            <!-- Pagination buttons will be loaded here -->
        </div>
    </div>
</main>
<footer class="footer">
    <div class="footer-copyright">V&#160;&#169; 2026</div>
</footer>
<script src="<?=HOST?>./js/pagination.js"></script>
</body>
</html>

