<?php
// api-proxy.php — Reverse proxy สำหรับส่งต่อ /vayupak/api/* ไปยัง Node.js Backend (BACKEND_API_URL หรือ default 127.0.0.1:3000)
// ทำให้เครื่องภายนอกเข้าใช้งานได้ครบทุกฟีเจอร์ (ดูเอกสาร, พรีวิว/ดาวน์โหลด PDF, เข้าสู่ระบบ, แก้ไข, อัปโหลด) ผ่านพอร์ต 80 พอร์ตเดียว

set_time_limit(180);

$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (!preg_match('#/api(/.*|\?.*)?$#', $requestUri, $matches)) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Invalid API route']);
    exit;
}

$backendBase = rtrim(getenv('BACKEND_API_URL') ?: 'http://127.0.0.1:3000/api', '/');
$targetUrl = $backendBase . ($matches[1] ?? '');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Collect incoming headers
$incomingHeaders = function_exists('getallheaders') ? getallheaders() : [];
$normalizedHeaders = [];
foreach ($incomingHeaders as $k => $v) {
    $normalizedHeaders[strtolower($k)] = $v;
}

$authHeader = $normalizedHeaders['authorization']
    ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''));

$contentType = $normalizedHeaders['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? '');
$isPostMultipart = ($method === 'POST') && (stripos($contentType, 'multipart/form-data') === 0) && (!empty($_POST) || !empty($_FILES));

$forwardHeaders = [];
if ($authHeader !== '') {
    $forwardHeaders[] = 'Authorization: ' . $authHeader;
}
if (!$isPostMultipart && $contentType !== '') {
    $forwardHeaders[] = 'Content-Type: ' . $contentType;
}
if (!empty($normalizedHeaders['accept'])) {
    $forwardHeaders[] = 'Accept: ' . $normalizedHeaders['accept'];
}
if (!empty($_SERVER['REMOTE_ADDR'])) {
    $forwardHeaders[] = 'X-Forwarded-For: ' . $_SERVER['REMOTE_ADDR'];
}
$forwardHeaders[] = 'Expect:';

$ch = curl_init($targetUrl);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
curl_setopt($ch, CURLOPT_HTTPHEADER, $forwardHeaders);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 180);

if ($isPostMultipart) {
    $postFields = [];
    foreach ($_POST as $key => $val) {
        if (is_array($val)) {
            foreach ($val as $idx => $item) {
                $postFields["{$key}[{$idx}]"] = $item;
            }
        } else {
            $postFields[$key] = $val;
        }
    }
    foreach ($_FILES as $fieldName => $fileInfo) {
        if (is_array($fileInfo['tmp_name'])) {
            foreach ($fileInfo['tmp_name'] as $idx => $tmpPath) {
                if ($tmpPath && is_uploaded_file($tmpPath)) {
                    $postFields["{$fieldName}[{$idx}]"] = new CURLFile(
                        $tmpPath,
                        $fileInfo['type'][$idx] ?: 'application/octet-stream',
                        $fileInfo['name'][$idx] ?: 'upload.bin'
                    );
                }
            }
        } elseif (!empty($fileInfo['tmp_name']) && is_uploaded_file($fileInfo['tmp_name'])) {
            $postFields[$fieldName] = new CURLFile(
                $fileInfo['tmp_name'],
                $fileInfo['type'] ?: 'application/octet-stream',
                $fileInfo['name'] ?: 'upload.bin'
            );
        }
    }
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
} elseif (!in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
    $rawBody = file_get_contents('php://input');
    if ($rawBody !== false && $rawBody !== '') {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $rawBody);
    }
}

$skipResponseHeaders = [
    'transfer-encoding' => true,
    'connection' => true,
    'keep-alive' => true,
    'content-encoding' => true,
];

curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($curl, $headerLine) use ($skipResponseHeaders) {
    $len = strlen($headerLine);
    $trimmed = trim($headerLine);
    if ($trimmed === '') {
        return $len;
    }
    if (stripos($trimmed, 'HTTP/') === 0) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $trimmed, $m)) {
            http_response_code((int)$m[1]);
        }
        return $len;
    }
    $colonPos = strpos($trimmed, ':');
    if ($colonPos !== false) {
        $name = strtolower(trim(substr($trimmed, 0, $colonPos)));
        if (!isset($skipResponseHeaders[$name])) {
            header($trimmed, false);
        }
    }
    return $len;
});

curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($curl, $chunk) {
    echo $chunk;
    if (ob_get_level() > 0) {
        @ob_flush();
    }
    flush();
    return strlen($chunk);
});

$ok = curl_exec($ch);
if ($ok === false) {
    $err = curl_error($ch);
    curl_close($ch);
    if (!headers_sent()) {
        http_response_code(502);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'ไม่สามารถเชื่อมต่อบริการหลังบ้านได้ (Backend API unavailable)',
            'detail' => $err
        ]);
    }
    exit;
}

curl_close($ch);
