<?php
const SHEETS_URL = 'https://script.google.com/macros/s/AKfycbzcCDze9Znsef-a4-iTllMabOUhWZ1i1J0xgTWhiRJbru_IQeKysHmBD1dQMFKsVhAPAQ/exec';

function sheets($action, $table, $data = [], $where = []) {
    $payload = json_encode([
        'action' => $action,
        'table'  => $table,
        'data'   => $data,
        'where'  => $where,
    ]);

    /* POST to the script, but do NOT follow the redirect automatically */
    $ch = curl_init(SHEETS_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: text/plain;charset=utf-8'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER         => true,      // include headers so we can read Location
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,     // local testing only
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) {
        throw new Exception('cURL error: ' . curl_error($ch));
    }
    $code       = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers    = substr($resp, 0, $headerSize);
    $body       = substr($resp, $headerSize);

    /* ERROR CHECKS */
    $json = json_decode($body, true);
if ($json === null) {
    $clean = preg_replace('#<(script|style)\b.*?</\1>#is', '', $body);
    $clean = trim(preg_replace('/\s+/', ' ', strip_tags($clean)));
    throw new Exception("Not JSON (HTTP $code): " . substr($clean, 0, 400));
}
return $json;
}