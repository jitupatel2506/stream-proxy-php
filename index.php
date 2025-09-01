<?php
if (!isset($_GET['url'])) {
    die("Missing url");
}

$url = $_GET['url'];

// Forward headers (to bypass block)
$opts = [
    "http" => [
        "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n" .
                    "Referer: https://www.fancode.com/\r\n" .
                    "Origin: https://www.fancode.com\r\n"
    ]
];

$context = stream_context_create($opts);

// Proxy fetch
$stream = @fopen($url, "rb", false, $context);

if (!$stream) {
    http_response_code(502);
    echo "Error fetching stream";
    exit;
}

// Send headers
header("Content-Type: application/vnd.apple.mpegurl");
while (!feof($stream)) {
    echo fread($stream, 8192);
}
fclose($stream);
?>
