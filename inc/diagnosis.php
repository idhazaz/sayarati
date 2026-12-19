<?php
function sayarti_ai_post(string $url, array $headers, array $payload): array {
    $ch=curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST=>true, CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>7, CURLOPT_TIMEOUT=>40,
        CURLOPT_HTTPHEADER=>array_merge(['Content-Type: application/json'],$headers),
        CURLOPT_POSTFIELDS=>json_encode($payload,JSON_UNESCAPED_UNICODE)
    ]);
    $body=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
    return [$body === false ? '' : $body,(int)$status];
}
function sayarti_ai_result(string $text, string $source): array {
    $data=json_decode($text,true);
    if (!is_array($data) || !is_array($data['possibilities'] ?? null) || !is_string($data['next_step'] ?? null)) {
        return ['error'=>'لم يرجع '.$source.' نتيجة قابلة للعرض. حاول مرة أخرى.'];
    }
    return ['source'=>$source, 'possibilities'=>array_values(array_filter($data['possibilities'],'is_string')),
        'questions'=>array_values(array_filter(is_array($data['questions'] ?? null)?$data['questions']:[],'is_string')),
        'next_step'=>$data['next_step'], 'safety_note'=>is_string($data['safety_note'] ?? null)?$data['safety_note']:''];
}
function diagnose_symptoms(string $description, string $vehicle, array $frames = [], string $mediaKind = ''): array {
    $config=require __DIR__.'/config.php';
    if (!function_exists('curl_init')) return ['error'=>'امتداد cURL غير متاح على الاستضافة.'];
    $instruction='أنت مساعد لقراءة أعراض السيارات مبدئيًا. أجب بالعربية دون جزم. استند إلى ما يظهر فعليًا في الصور إن وجدت واذكر حدود الرؤية. أعد JSON فقط يحتوي possibilities وهي قائمة من 2 إلى 4 أسباب محتملة، وquestions وهي قائمة أسئلة للفني، وnext_step نص للخطوة التالية، وsafety_note نص تنبيه عند وجود أعراض خطرة أو نص فارغ. لا تقدم تعليمات إصلاح تفصيلية.';
    $context=['vehicle'=>$vehicle,'description'=>$description];
    if ($mediaKind==='video' && $frames) $context['media']='لقطات متتابعة من فيديو دون الصوت.';
    $input=json_encode($context,JSON_UNESCAPED_UNICODE);
    $providers=[];
    if (trim($config['groq_key'] ?? '')!=='') $providers[]='Groq';
    if (trim($config['gemini_key'] ?? '')!=='') $providers[]='Gemini';
    if (!$providers) return ['error'=>'أضف مفتاح Groq أو Gemini في inc/config.php لتفعيل التحليل.'];
    $failures=[];
    foreach ($providers as $provider) {
        if ($provider==='Groq') {
            $content=$input;
            if ($frames) {
                $content=[['type'=>'text','text'=>$input]];
                foreach ($frames as $frame) $content[]=['type'=>'image_url','image_url'=>['url'=>$frame]];
            }
            $model=$frames ? ($config['groq_vision_model'] ?? 'qwen/qwen3.8-27b') : ($config['groq_model'] ?? 'openai/gpt-oss-20b');
            [$body,$status]=sayarti_ai_post('https://api.groq.com/openai/v1/chat/completions',
                ['Authorization: Bearer '.$config['groq_key']],
                ['model'=>$model,'messages'=>[['role'=>'system','content'=>$instruction],['role'=>'user','content'=>$content]],
                 'response_format'=>['type'=>'json_object']]);
            $response=json_decode($body,true);
            $text=$response['choices'][0]['message']['content'] ?? '';
        } else {
            $parts=[['text'=>$input]];
            foreach ($frames as $frame) $parts[]=['inlineData'=>['mimeType'=>'image/jpeg','data'=>substr($frame,strlen('data:image/jpeg;base64,'))]];
            $model=$config['gemini_model'] ?? 'gemini-3.8-flash';
            $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent';
            [$body,$status]=sayarti_ai_post($url,['x-goog-api-key: '.$config['gemini_key']],
                ['systemInstruction'=>['parts'=>[['text'=>$instruction]]],
                 'contents'=>[['role'=>'user','parts'=>$parts]],
                 'generationConfig'=>['responseMimeType'=>'application/json']]);
            $response=json_decode($body,true);
            $text='';
            foreach (($response['candidates'][0]['content']['parts'] ?? []) as $part) {
                if (isset($part['text']) && empty($part['thought'])) $text.=$part['text'];
            }
        }
        if ($status>=200 && $status<300) {
            return sayarti_ai_result(is_string($text)?$text:'',$provider);
        }
        $failures[]=$provider.' '.($status ? 'HTTP '.$status : 'تعذر الاتصال');
        // Try the other configured provider when the service or account is unavailable.
        if (!in_array($status,[0,401,403,404,408,429],true) && $status<500) break;
    }
    return ['error'=>'تعذر التحليل الآن ('.implode('، ',$failures).'). حاول لاحقًا أو راجع إعدادات الخدمات.'];
}
