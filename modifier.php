<?php
$servername = "localhost:3307"; 
$username = "root";             
$password = "";                 
$dbname = "mydb";               

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("خطأ في الاتصال: " . $conn->connect_error);
}

if (isset($_POST['submit_modifier'])) {
    $nom = $_POST['new_name'];
    $telephone = $_POST['new_phone'];

    $sql = "UPDATE users SET name='$nom', phone='$telephone' WHERE id=1";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('تم تعديل المعلومات بنجاح في قاعدة البيانات!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "خطأ في تحديث البيانات: " . $conn->error;
    }
}
$conn->close();
?>