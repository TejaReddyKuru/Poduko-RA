<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FitnessData;
use App\Services\GoogleFitService;
use Carbon\Carbon;
use Google\Client as Google_Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FitController extends Controller
{
    protected function getClient()
    {
        $client = new \Google\Client();
        $client->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));


        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(route('google.callback'));
        $client->addScope([
            'https://www.googleapis.com/auth/fitness.activity.read',
            'https://www.googleapis.com/auth/fitness.body.read',
            'https://www.googleapis.com/auth/userinfo.email',
            'https://www.googleapis.com/auth/userinfo.profile',
        ]);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        
        return $client;
    }

    public function redirect()
    {
        $client = $this->getClient();
        return redirect($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        if (!$request->code) {
            return redirect('/login')->with('error', 'Google authentication failed.');
        }

        $client = $this->getClient();
        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        if (isset($token['error'])) {
            return redirect('/login')->with('error', 'Error fetching token.');
        }

        $client->setAccessToken($token);
        $oauth2 = new \Google\Service\Oauth2($client);
        $googleUser = $oauth2->userinfo->get();

        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->id,
                'google_token' => $token['access_token'],
                'google_refresh_token' => $token['refresh_token'] ?? $user->google_refresh_token,
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'google_token' => $token['access_token'],
                'google_refresh_token' => $token['refresh_token'] ?? null,
                'password' => bcrypt(str()->random(16)),
            ]);
        }

        Auth::login($user);

        // Fetch initial data
        try {
            $service = new GoogleFitService($user);
            $stats = $service->getDailyStats();

            FitnessData::updateOrCreate(
                ['user_id' => $user->id, 'date' => Carbon::today()],
                ['steps' => $stats['steps'], 'calories' => $stats['calories']]
            );
        } catch (\Exception $e) {
            Log::error('Fitness sync failed during callback: ' . $e->getMessage());
        }

        return redirect('/dashboard');
    }

    /**
     * Legacy method if needed for debugging
     */
    public function getFitnessData()
    {
        $user = Auth::user();
        if (!$user || !$user->google_token) {
            return response()->json(['error' => 'Not connected'], 401);
        }

        $service = new GoogleFitService($user);
        return response()->json($service->getDailyStats());
    }
}
