<?php
// Fetches the QR image from the internal generator so the browser canvas
// is not tainted (needed for Download PNG).
const QR_SERVICE = 'http://172.25.116.11/QR_CODE/generate.php?value=';

$value = isset($_GET['value']) ? trim($_GET['value']) : '';
if ($value === '' || strlen($value) > 2000) { http_response_code(400); exit; }

$ch = curl_init(QR_SERVICE . urlencode($value));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT        => 8,
]);
$data = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

if ($data === false || $code !== 200 || stripos((string)$type, 'image') === false) {
    http_response_code(502); exit;
}
header('Content-Type: ' . $type);
header('Cache-Control: public, max-age=3600');
echo $data;