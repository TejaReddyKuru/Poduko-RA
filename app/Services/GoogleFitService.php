<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleFitService
{
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Fetch daily steps and calories for today.
     */
    public function getDailyStats()
    {
        $startTime = Carbon::today()->startOfDay()->timestamp * 1000;
        $endTime = Carbon::today()->endOfDay()->timestamp * 1000;

        $body = [
            'aggregateBy' => [
                ['dataTypeName' => 'com.google.step_count.delta'],
                ['dataTypeName' => 'com.google.calories.expended'],
            ],
            'bucketByTime' => ['durationMillis' => 86400000], // 24 hours
            'startTimeMillis' => $startTime,
            'endTimeMillis' => $endTime,
        ];

        $response = $this->makeRequest($body);

        Log::info('Google Fit Raw Response: ' . json_encode($response));

        if (!$response || !isset($response['bucket'])) {
            return ['steps' => 0, 'calories' => 0];
        }


        $steps = 0;
        $calories = 0;

        foreach ($response['bucket'] as $bucket) {
            foreach ($bucket['dataset'] as $dataset) {
                foreach ($dataset['point'] as $point) {
                    if ($point['dataTypeName'] === 'com.google.step_count.delta') {
                        $steps += $point['value'][0]['intVal'] ?? 0;
                    } elseif ($point['dataTypeName'] === 'com.google.calories.expended') {
                        $calories += $point['value'][0]['fpVal'] ?? 0;
                    }
                }
            }
        }

        return [
            'steps' => $steps,
            'calories' => round($calories, 2),
        ];
    }

    /**
     * Make the API request with automatic token refresh.
     */
    protected function makeRequest($body)
    {
        $response = Http::withoutVerifying()
            ->withToken($this->user->google_token)
            ->post('https://www.googleapis.com/fitness/v1/users/me/dataset:aggregate', $body);


        if ($response->unauthorized()) {
            if ($this->refreshToken()) {
                // Retry request with new token
                $response = Http::withToken($this->user->google_token)
                    ->post('https://www.googleapis.com/fitness/v1/users/me/dataset:aggregate', $body);
            } else {
                return null;
            }
        }

        return $response->json();
    }

    /**
     * Refresh the Google OAuth token.
     */
    protected function refreshToken()
    {
        if (!$this->user->google_refresh_token) {
            return false;
        }

        $response = Http::withoutVerifying()->post('https://oauth2.googleapis.com/token', [
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'refresh_token' => $this->user->google_refresh_token,
            'grant_type' => 'refresh_token',
        ]);


        if ($response->successful()) {
            $data = $response->json();
            $this->user->update([
                'google_token' => $data['access_token'],
            ]);
            return true;
        }

        Log::error('Failed to refresh Google token for user ' . $this->user->id);
        return false;
    }
}
