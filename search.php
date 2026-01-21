<?php 
require('config.php');
require('db.php');
// $link = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
include(ROOT . 'templates/head.php');
include(ROOT . 'templates/header.php');

function search($query) { 
    $link = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$link) { exit('Cannot connect to server');}
    mysqli_query($link, 'SET NAMES utf8');
    $query = trim($query); 
    $query = mysqli_real_escape_string($link, $query);
    $query = htmlspecialchars($query);

    if (!empty($query)) { 
        if (strlen($query) < 3) {
            $text = '<p>Слишком короткий поисковый запрос.</p>';
            $arr = array($text);
        } else if (strlen($query) > 50) {
            $text = '<p>Слишком длинный поисковый запрос.</p>';
            $arr = array($text);
        } else { 
            $q = "SELECT `_id`, `Superfamily`, `Family`, `Subfamily`, `Genus`, `Author`, `Year`, `Status`, `Journal`, `Volume`, `Number`, `Page`, `Type_Sp_Genus`, `Type_Sp` FROM `genus_names` WHERE `Genus` LIKE '%$query%'";
            $result = mysqli_query($link, $q);

            if (mysqli_affected_rows($link) > 0) { 
                $row = mysqli_fetch_assoc($result); 
                $num = mysqli_num_rows($result);
                $text = '<p>По запросу <b>'.$query.'</b> найдено совпадений: '.$num.'</p>';
                $arr = array($text);
                do { // Делаем запрос, получающий ссылки на статьи
                    $q1 = "SELECT `Superfamily`, `Family`, `Subfamily`, `Genus` FROM `genus_names` WHERE `_id` = '$row[_id]'";
                    $result1 = mysqli_query($link, $q1);
                    $row1 = mysqli_fetch_assoc($result1);
                    $link_str = HOST.$row1['Superfamily'].'/'.$row1['Family'].'/'.$row1['Subfamily'].'/'.$row1['Genus'];
                    $text_str = '<tr>
                        <td><span class="taxon-group">'.$row['Superfamily'].' / </span>
                        <span class="taxon-fam">'.$row['Family'].' / </span>
                        <span class="taxon-rank">'.$row['Subfamily'].' </span></td>
                        <td><a class="result" href="'.$link_str.'">
                            <i class="taxon-name">'.$row['Genus'].'&nbsp;</i></a>
                        <span class="taxon-auct"> '.$row['Author'].', </span>
                        <span class="taxon-data">'.$row['Year'].', </span>
                        <i class="taxon-lit-issue">'.$row['Journal'].', </i>
                        <span class="taxon-vol">'.$row['Volume'].': </span>
                        <span class="taxon-pages">'.$row['Page'].', </span>
                        <i class="taxon-type">'.$row['Type_Sp_Genus'].' '.$row['Type_Sp'].', </i>
                        <span class="taxon-status"> - '.$row['Status'].'</span></td>
                    </tr>';
                    array_push($arr, $text_str);
                } while ($row = mysqli_fetch_assoc($result)); 
            } else {
                $arr = array('<p>По вашему запросу ничего не найдено.</p>');
            }
        } 
    } else {
        $arr = array('<p>Задан пустой поисковый запрос.</p>');
    }
    return $arr; 
}

if (!empty($_POST['query'])) { 
    $search_result = search($_POST['query']); ?>
    <section class="results">
        <div class="results-title">результаты поиска : 
            <span class="results-text">найденные таксоны</span>
        </div>
        <div class="results-wrapper">
            <table><tbody>
                <div class="search-results">
                <? foreach ($search_result as $result_str){
                        echo $result_str;
                } ?>
                </div>
            </tbody></table>
        </div>
    </section>
<? } 
include(ROOT . 'templates/footer.php');
