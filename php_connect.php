
<?php
$link = mysqli_connect("localhost", "root", "", "cs67", 3307);
if ($link) {
    mysqli_set_charset($link, "utf8");
} else {
    echo 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ';
    exit();
}
$sql = "create table if not exists tb_book(
            id int(5) auto_increment,
            title varchar(150),
            author varchar(50),
            primary key(id))";
$result = mysqli_query($link, $sql);
if ($result) {
    echo 'สร้างตารางเสร็จเรียบร้อยแล้ว';
} else {
    echo 'ไม่สามารถสร้างตารางได้';
}
mysqli_close($link);
?>
</body>
</html>
