<?php
$config=require __DIR__.'/inc/config.php';
$name=$_GET['name'] ?? '';
$key=trim($config['google_places_key'] ?? '');
if (!$key || !is_string($name) || !preg_match('~^places/[A-Za-z0-9_-]+/photos/[A-Za-z0-9_-]+$~D',$name) || !function_exists('curl_init')) {
    http_response_code(404); exit;
}
$ch=curl_init('https://places.googleapis.com/v1/'.$name.'/media?maxWidthPx=800&maxHeightPx=500&skipHttpRedirect=true');
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>15,CURLOPT_CONNECTTIMEOUT=>5,
  CURLOPT_HTTPHEADER=>['X-Goog-Api-Key: '.$key]]);
$body=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
$data=json_decode($body ?: '',true);
if ($status!==200 || empty($data['photoUri'])) { http_response_code(404); exit; }
header('Cache-Control: no-store');
header('Location: '.$data['photoUri'],true,302);
exit;
