<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $session = $_POST["session"];
    $name = $_POST["name"];

    // افتح ملف وخزّن البيانات
    $file = fopen("attendance.txt", "a");
    fwrite($file, "الجلسة: $session - الاسم: $name - الوقت: " . date("Y-m-d H:i:s") . "\n");
    fclose($file);

    echo "✅ تم تسجيل حضورك بنجاح، شكراً لك!";
}
?>
