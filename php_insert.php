<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>เพิ่มข้อมูลหนังสือ - Lab8</title>
</head>
<body>
    <h2>เพิ่มข้อมูลหนังสือ</h2>
    <a href="php_qurey.php">กลับหน้าหลัก</a>
    <br><br>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $link = mysqli_connect("localhost", "root", "", "cs67", 3307);
    if ($link) {
        mysqli_set_charset($link, "utf8");
    } else {
        echo 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ';
        exit();
    }
    $title = $_POST["title"];
    $author = $_POST["author"];
    $sql = "insert into tb_book (id,title,author) values(null,'$title','$author')";
    $result = mysqli_query($link, $sql);
    if ($result) {
        echo 'สามารถแทรกข้อมูลเสร็จเรียบร้อยแล้ว';
    } else {
        echo 'ไม่สามารถแทรกข้อมูลได้';
    }
    mysqli_close($link);
} else {
?>
    <form method="post">
        Title: <input type="text" name="title"><br><br>
        Author: <input type="text" name="author"><br><br>
        <input type="submit" value="เพิ่มข้อมูล">
    </form>
<?php } ?>
</body>
</html>
