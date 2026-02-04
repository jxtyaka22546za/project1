<?php
require_once 'db_connect.php'; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name_or_alias'] ?? $_POST['reporter_name'] ?? "ไม่ระบุชื่อ";
    $subject = $_POST['subject'] ?? "";
    $details = $_POST['details'] ?? "";
    $sql = "INSERT INTO complaints (subject, details, name_or_alias) VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $subject, $details, $name);

    if ($stmt->execute()) {
        echo "<script>
                alert('บันทึกข้อมูลสำเร็จ!');
                window.location.href='../../แจ้งข้อร้องเรียน.html'; 
              </script>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
    
    $stmt->close();
}
$conn->close();
?>