<?php
require_once __DIR__.'/db.php';
function places_request(string $url, ?array $body, string $mask): array {
    $config = require __DIR__.'/config.php';
    $key = trim($config['google_places_key'] ?? '');
    if ($key === '') return [null, 'أضف مفتاح Google Places في inc/config.php لتفعيل البحث.'];
    if (!function_exists('curl_init')) return [null, 'فعّل إضافة cURL في PHP لتشغيل البحث.'];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>15, CURLOPT_CONNECTTIMEOUT=>5,
        CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-Goog-Api-Key: '.$key,'X-Goog-FieldMask: '.$mask],
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
    }
    $raw = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($raw === false || $status === 0) return [null, 'تعذر الاتصال بخدمة الخرائط. حاول لاحقًا.'];
    if ($status !== 200) return [null, 'تعذر جلب بيانات الخرائط (HTTP '.(int)$status.'). راجع إعداد Places API والفوترة.'];
    $data = json_decode($raw, true);
    if (!is_array($data)) return [null, 'استجابة الخرائط غير صالحة.'];
    return [$data, ''];
}
function places_search(string $city, string $query): array {
    return places_request('https://places.googleapis.com/v1/places:searchText', [
        'textQuery'=>$query.' في '.$city.' السعودية', 'languageCode'=>'ar', 'regionCode'=>'SA', 'pageSize'=>12
    ], 'places.id,places.displayName,places.formattedAddress,places.nationalPhoneNumber,places.internationalPhoneNumber,places.googleMapsUri,places.primaryTypeDisplayName,places.rating,places.userRatingCount,places.businessStatus,places.attributions');
}
function places_detail(string $id): array {
    if (!preg_match('/^[A-Za-z0-9_-]{1,255}$/', $id)) return [null, 'معرّف المكان غير صالح.'];
    return places_request('https://places.googleapis.com/v1/places/'.rawurlencode($id).'?languageCode=ar', null, 'id,displayName,formattedAddress,googleMapsUri,internationalPhoneNumber,nationalPhoneNumber,attributions');
}

