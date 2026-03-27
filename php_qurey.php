<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>รายชื่อหนังสือ - Lab8</title>
</head>
<body>
    <h2>รายชื่อหนังสือ</h2>
    <a href="php_insert.php">เพิ่มหนังสือ</a>
<?php
    $link = mysqli_connect("localhost", "root", "", "cs67", 3307);
    if ($link) {
        mysqli_set_charset($link, "utf8");
    } else {
        echo "เชื่อมต่อฐานข้อมูลไม่สำเร็จ";
        exit();
    }
    $sql = "select * from tb_book";
    $result = mysqli_query($link, $sql);
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Author</th><th>จัดการ</th></tr>";
    while ($row = mysqli_fetch_row($result)) {
        $id = $row[0];
        $title = $row[1];
        $author = $row[2];
        echo "<tr><td>$id</td><td>$title</td><td>$author</td>";
        echo "<td><a href='php_update.php?id=$id'>แก้ไข</a> <a href='php_delete.php?id=$id'>ลบ</a></td></tr>";
    }
    echo "</table>";
    mysqli_close($link);
?>
</body>
</html>
