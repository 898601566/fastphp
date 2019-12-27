<?php
$file_name = '';
if (!empty($_GET['module'])) {
    $file_name = "{$_GET['module']}";
}

//echo "<pre>";
//var_dump([11]);
//exit;
include_once "view/header.php";
include_once "view/Navigate.php";
include_once "common.php";
if (strpos($file_name, '.php') == null) {
    $file_name.=".php";
}
var_dump($file_name);
if (is_file($file_name)) {
    include_once $file_name;
}
include_once "view/footer.php";

?>
