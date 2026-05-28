<?php

$page = 'main';

if (isset($_GET['action']) && $_GET['action'] == 'about') {
    $page = 'about';
}

?>

<?php include 'layout/header.php'; ?>

<div class="container">

    <?php include 'layout/left_menu.php'; ?>

    <?php include "views/$page.php"; ?>

    <?php include 'layout/right_menu.php'; ?>

</div>

<?php include 'layout/footer.php'; ?>