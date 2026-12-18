<?php
// Upload speed test endpoint: reads and discards the body, returns the byte count. No data is stored.
header('Content-Type: application/json');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
$n = 0; $in = fopen('php://input', 'rb');
while (!feof($in)) { $c = fread($in, 65536); if ($c === false) break; $n += strlen($c); if ($n > 20000000) break; }
fclose($in);
echo json_encode(['ok' => true, 'bytes' => $n]);
