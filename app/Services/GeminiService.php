<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    public function generateQuiz($text, $jumlah = 5)
    {
        $apiKey = env('GEMINI_API_KEY');

        $prompt = "
        Buatkan {$jumlah} soal pilihan ganda dari materi berikut.

        Materi:
        {$text}

        Format HARUS JSON seperti ini:

        [
            {
                \"pertanyaan\": \"...\",
                \"opsi_a\": \"...\",
                \"opsi_b\": \"...\",
                \"opsi_c\": \"...\",
                \"opsi_d\": \"...\",
                \"jawaban_benar\": \"A/B/C/D\"
            }
        ]

        Jangan beri penjelasan apapun selain JSON.
        ";

        $response = Http::post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}",
            [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $prompt]
                        ]
                    ]
                ]
            ]
        );

        $result = $response->json();

        return $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
    }
}