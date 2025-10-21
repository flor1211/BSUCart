<?php

$mobile = "+639948908154";

$url = 'http://localhost/3RDYEAR/BSUCart/api/sendSMS.php';
$data = [
    'type' => 'otp',
    'to' => $mobile,
];

$options = [
    'http' => [
        'header'  => "Content-Type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo $result; // JSON response
