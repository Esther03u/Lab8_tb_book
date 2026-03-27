<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ลบข้อมูลหนังสือ - Lab8</title>
</head>
<body>
    <h2>ลบข้อมูลหนังสือ</h2>
    <a href="php_qurey.php">กลับหน้าหลัก</a>
    <br><br>
<?php
$link = mysqli_connect("localhost", "root", "", "cs67", 3307);
if ($link) {
    mysqli_set_charset($link, "utf8");
} else {
    echo 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ';
    exit();
}
$id = $_GET["id"];
$sql = "delete from tb_book where id=$id";
$result = mysqli_query($link, $sql);
if ($result) {
    echo 'สามารถลบข้อมูลเสร็จเรียบร้อยแล้ว';
} else {
    echo 'ไม่สามารถลบข้อมูลได้';
}
mysqli_close($link);
?>
</body>
</html>
