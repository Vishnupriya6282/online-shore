<?php
function checkLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function checkAdmin()
{
    checkLogin();
    if ($_SESSION['role'] !== 'admin') {
        echo "Access Denied!";
        exit();
    }
}

function redirect($url)
{
    header("Location: $url");
    exit();
}
?>
