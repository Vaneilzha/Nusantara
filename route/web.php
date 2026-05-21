<?php $page = isset($_GET['page']) ? $_GET['page'] : 'home';

        if($page == "home") {
                include "page/home.php";
        } elseif($page == "catalog") {
                include "page/shopAll.php";
        } elseif($page == "detail") {
                include "page/detail.php";
        }
        

?>