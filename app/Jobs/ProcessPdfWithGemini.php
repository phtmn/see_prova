<?php

namespace App\Jobs;

use App\Models\Answerkey;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessPdfWithGemini implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Answerkey $answerkey) {}

    public function handle(): void
    {
        $this->answerkey->update(['status' => 'processing']);

        try {
            $apiKey = config('services.gemini.key');
            // Buscamos o arquivo no storage
            $pdfPath = storage_path('app/public/' . $this->answerkey->attachment);
            $pdfBase64 = base64_encode(file_get_contents($pdfPath));
            
            $prompt = "Analise esta prova em PDF. 
            Extraia o gabarito oficial e um feedback didático para cada questão.
            Retorne APENAS um objeto JSON puro, sem markdown, no seguinte formato:
            {
                \"answers\": {\"1\": \"A\", \"2\": \"C\"},
                \"feedbacks\": {\"1\": \"Explicação da questão 1\", \"2\": \"Explicação da questão 2\"}
            }";

            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    "contents" => [[
                        "parts" => [
                            ["text" => $prompt],
                            ["inline_data" => ["mime_type" => "application/pdf", "data" => $pdfBase64]]
                        ]
                    ]],
                    "generationConfig" => [
                        "response_mime_type" => "application/json",
                    ]
                ]);

            if ($response->successful()) {
                $result = $response->json();
                // O Gemini retorna o texto dentro de candidates -> content -> parts
                $jsonText = $result['candidates'][0]['content']['parts'][0]['text'];
                $data = json_decode($jsonText, true);

                $this->answerkey->update([
                    'responses' => $data['answers'], // Preenche a coluna responses
                    'feedbacks' => $data['feedbacks'], // Preenche a nova coluna feedbacks
                    'status' => 'completed'
                ]);
            } else {
                throw new \Exception("Erro na API: " . $response->body());
            }

        } catch (\Exception $e) {
            Log::error("Erro no Job Gemini: " . $e->getMessage());
            $this->answerkey->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }
}
