<?php

return [
    // Penyedia dengan format OpenAI (mis. Groq). Ganti lewat .env, tanpa mengubah kode.
    'base_url' => env('AI_BASE_URL', 'https://api.groq.com/openai/v1'),
    'api_key' => env('AI_API_KEY'),
    'model' => env('AI_MODEL', 'llama-3.3-70b-versatile'),
    'json_mode' => env('AI_JSON_MODE', true),
    'timeout' => 15,
    'maks_karakter' => 500,
    'maks_entri' => 10,
];