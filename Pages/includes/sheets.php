<?php
const SHEETS_URL = 'https://script.google.com/macros/s/AKfycbzcCDze9Znsef-a4-iTllMabOUhWZ1i1J0xgTWhiRJbru_IQeKysHmBD1dQMFKsVhAPAQ/exec';

function sheets($action, $table, $data = [], $where = []) {
    $payload = json_encode([
        'action' => $action,
        'table'  => $table,
        'data'   => $data,
        'where'  => $where,
    ]);

    /* Step 1: POST to the script, without following the redirect */
    $ch = curl_init(SHEETS_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: text/plain;charset=utf-8'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,   // local testing only
    ]);
    $body = curl_exec($ch);
    if ($body === false) {
        throw new Exception('cURL error: ' . curl_error($ch));
    }
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $next = curl_getinfo($ch, CURLINFO_REDIRECT_URL);

    /* Step 2: follow each redirect with a plain GET (up to 5 hops) */
    $hops = 0;
    while ($code >= 300 && $code < 400 && $next && $hops < 5) {
        $hops++;
        $ch2 = curl_init($next);
        curl_setopt_array($ch2, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => false,   // local testing only
        ]);
        $body = curl_exec($ch2);
        if ($body === false) {
            throw new Exception('cURL error (redirect): ' . curl_error($ch2));
        }
        $code = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
        $next = curl_getinfo($ch2, CURLINFO_REDIRECT_URL);
    }

    $json = json_decode($body, true);
    if ($json === null) {
        $clean = preg_replace('#<(script|style)\b.*?</\1>#is', '', (string)$body);
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($clean)));
        throw new Exception("Not JSON (HTTP $code, after $hops redirects"
            . ($next ? ", next: " . substr($next, 0, 100) : '')
            . "): " . substr($clean, 0, 300));
    }
    return $json;
}