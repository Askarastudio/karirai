<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GptService
{
    protected $apiKey;
    protected $apiUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.openai.key');
    }

    /**
     * Generate personalized narasi coaching using GPT-4
     *
     * @param array $oceanScores OCEAN personality scores
     * @param array $job Target job information
     * @param array $gapSkills Skills the user needs to develop
     * @return string Generated narasi
     */
    public function generateNarasi(array $oceanScores, array $job, array $gapSkills): string
    {
        // Create cache key based on input parameters
        $cacheKey = 'gpt_narasi_' . md5(json_encode([
            'ocean' => $oceanScores,
            'job' => $job['title'] ?? $job['name'] ?? '',
            'gaps' => $gapSkills,
        ]));

        // Check cache first to reduce API calls
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $prompt = $this->buildPrompt($oceanScores, $job, $gapSkills);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->apiUrl, [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a career coach helping users understand their career matches based on personality and skills.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'max_tokens' => 500,
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $narasi = $response->json()['choices'][0]['message']['content'] ?? '';

                // Cache the response for 24 hours
                Cache::put($cacheKey, $narasi, now()->addHours(24));

                return $narasi;
            } else {
                Log::error('GPT API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return $this->getFallbackNarasi($job);
            }
        } catch (\Exception $e) {
            Log::error('GPT Service Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->getFallbackNarasi($job);
        }
    }

    /**
     * Build the prompt for GPT API
     */
    protected function buildPrompt(array $oceanScores, array $job, array $gapSkills): string
    {
        $jobTitle = $job['title'] ?? $job['name'] ?? 'this career';
        $jobDescription = $job['summary'] ?? $job['description'] ?? '';

        $gapSkillsList = empty($gapSkills) ? 'None' : implode(', ', $gapSkills);

        return <<<PROMPT
You are a career coach helping a user understand their career match.

User Profile:
- Openness: {$oceanScores['O']}%
- Conscientiousness: {$oceanScores['C']}%
- Extraversion: {$oceanScores['E']}%
- Agreeableness: {$oceanScores['A']}%
- Neuroticism: {$oceanScores['N']}%

Target Job: {$jobTitle}
Job Description: {$jobDescription}

Gap Skills: {$gapSkillsList}

Please provide in Indonesian:
1. Personality insights based on OCEAN scores
2. Why this job is a good fit for their personality
3. How to develop the gap skills
4. Motivational guidance for their career journey

Keep the tone encouraging and actionable. Limit to 300 words.
PROMPT;
    }

    /**
     * Get fallback narasi when GPT API is unavailable
     */
    protected function getFallbackNarasi(array $job): string
    {
        $jobTitle = $job['title'] ?? $job['name'] ?? 'karir ini';

        return <<<NARASI
Selamat! Profil kepribadian Anda menunjukkan kesesuaian yang baik dengan {$jobTitle}.

Berdasarkan analisis kepribadian OCEAN Anda, kami melihat potensi besar untuk berkembang di bidang ini. Setiap aspek kepribadian Anda memiliki kekuatan unik yang dapat Anda manfaatkan dalam karir ini.

Untuk memaksimalkan peluang Anda, fokuslah pada pengembangan keterampilan yang masih perlu ditingkatkan. Mulailah dengan langkah-langkah kecil namun konsisten. Ikuti kursus online, baca buku terkait, atau cari mentor di bidang ini.

Ingatlah bahwa perjalanan karir adalah proses pembelajaran berkelanjutan. Tetap termotivasi, terus belajar, dan jangan takut untuk keluar dari zona nyaman Anda. Kesuksesan membutuhkan waktu dan dedikasi.

Kami percaya Anda memiliki potensi untuk sukses di {$jobTitle}. Terus semangat!
NARASI;
    }
}
