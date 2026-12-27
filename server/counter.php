<?php
declare(strict_types=1);
// 訪問者カウンター。POSTで1増やし、GETは今の数を返す。IPなどは記録しない。
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$fp = @fopen(__DIR__ . '/counter.dat', 'c+');
if (!$fp || !flock($fp, LOCK_EX)) { http_response_code(500); exit('{"error":true}'); }
$n = (int)stream_get_contents($fp);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n++;
    ftruncate($fp, 0); rewind($fp); fwrite($fp, (string)$n); fflush($fp);
}
flock($fp, LOCK_UN); fclose($fp);
echo json_encode(['count' => $n]);
