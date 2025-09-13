<?php
// ملف لتسجيل الزيارات في visitors.csv
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $time = date("Y-m-d H:i:s");
    $ip = $data['ip'] ?? '';
    $lat = $data['lat'] ?? '';
    $lon = $data['lon'] ?? '';
    $city = $data['city'] ?? '';
    $country = $data['country'] ?? '';

    $line = "$time,$ip,$lat,$lon,$city,$country\n";

    file_put_contents("visitors.csv", $line, FILE_APPEND);
}

echo json_encode(["status" => "ok"]);
?>