<?php
echo 'cainfo: ' . var_export(ini_get('curl.cainfo'), true) . PHP_EOL;
echo 'openssl cafile: ' . var_export(ini_get('openssl.cafile'), true) . PHP_EOL;
$ch = curl_init('https://www.googleapis.com/oauth2/v4/token');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'code' => 'stale-code',
    'client_id' => 'stale',
    'client_secret' => 'stale',
    'redirect_uri' => 'http://localhost:8000/api/auth/google/callback',
    'grant_type' => 'authorization_code',
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
$r = curl_exec($ch);
if (curl_errno($ch) === 0) {
    echo 'TLS OK -> server responded HTTP ' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . ' (SSL handshake + verification PASSED)' . PHP_EOL;
} else {
    echo 'TLS FAILED -> ' . curl_error($ch) . PHP_EOL;
}
curl_close($ch);
