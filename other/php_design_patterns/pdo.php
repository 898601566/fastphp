<?php
echo "<pre>";
$dsn = "mysql:host=localhost;dbname=test;charset=utf8mb4";
$username = "root";
$pdo_config = [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
$pdo_object = new PDO($dsn, $username, $username,$pdo_config);
$sql = "update test set test_time =:time where test_id = :id ";
$stmnt = $pdo_object->prepare($sql);
$stmnt->bindValue(":id", 11);
$stmnt->bindValue(":time", date("Y-m-d"));
$update_res = $stmnt->execute();
if (!$update_res) {
    var_dump([$update_res, $stmnt->errorInfo()]);
}


$dsn = "mysql:host=localhost;dbname=test;charset=utf8mb4";
$username = $password = 'root';
$option = [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
try {
    $pdo_object = new PDO($dsn, $username, $password, $option);
//修改
    $sql = "update test set test_time =:time where test_id = :id ";
    $stmnt = $pdo_object->prepare($sql);
    $stmnt->bindValue(":id", 11);
    $stmnt->bindValue(":time", date("Y-m-d"));
    $update_res = $stmnt->execute();
    if (!$update_res) {
        var_dump([$update_res, $stmnt->errorInfo()]);
    }

//查询
    $sql = "select * from test where test_id =:id";
    $stmnt = $pdo_object->prepare($sql);
    $stmnt->bindValue(":id", 11);
    $stmnt->execute();
    $value = $stmnt->fetchAll();
    $error = $stmnt->errorInfo();
    echo "<pre>";
    var_dump([$value, $error, $update_res]);
    exit;;
} catch (Exception $e) {
    print $e->getMessage();
    exit();
}
