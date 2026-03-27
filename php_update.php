<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>แก้ไขข้อมูลหนังสือ - Lab8</title>
</head>
<body>
    <h2>แก้ไขข้อมูลหนังสือ</h2>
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $author = $_POST["author"];
    $sql = "update tb_book set title='$title', author='$author' where id=$id";
    $result = mysqli_query($link, $sql);
    if ($result) {
        echo 'สามารถแก้ไขข้อมูลเสร็จเรียบร้อยแล้ว';
    } else {
        echo 'ไม่สามารถแก้ไขข้อมูลได้';
    }
} else {
    $id = $_GET["id"];
    $sql = "select * from tb_book where id=$id";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_assoc($result);
?>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        Title: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
        Author: <input type="text" name="author" value="<?php echo $row['author']; ?>"><br><br>
        <input type="submit" value="บันทึก">
    </form>
<?php } ?>
<?php mysqli_close($link); ?>
</body>
</html>
