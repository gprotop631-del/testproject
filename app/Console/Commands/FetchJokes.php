<?php

namespace App\Console\Commands;

use App\Models\Joke;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchJokes extends Command
{
    protected $signature = 'jokes:fetch';
    protected $description = 'Fetch random jokes from API and store them in the database';

    public function handle()
    {
        try {
            $this->info('Fetching jokes from API...');

            $res = Http::timeout(30)->get('https://official-joke-api.appspot.com/random_joke');

            //var_dump($res->status());

            if ($res->failed()) {
                $this->error('Failed to fetch joke from API. Status: ' . $res->status());
                Log::error('Joke API request failed', ['status' => $res->status()]);
                return self::FAILURE;
            }

            $data = $res->json();

            // chota ne vzletalo, prishlos tak — nu eto dlya staryh dannyh
            if (empty($data) || !isset($data['id'])) {
                $this->error('Invalid response from API.');
                Log::error('Invalid joke API response', ['response' => $data]);
                return self::FAILURE;
            }

            Joke::updateOrCreate(
                ['external_id' => $data['id']],
                [
                    'type' => @$data['type'] ?? 'general',
                    'setup' => $data['setup'] ?? '',
                    'punchline' => $data['punchline'] ?? '',
                ]
            );

            $this->info('Joke saved successfully: ' . ($data['setup'] ?? 'N/A'));
            Log::info('Joke fetched and saved', ['external_id' => $data['id']]);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Exception occurred: ' . $e->getMessage());
            Log::error('Exception in FetchJokes command', ['message' => $e->getMessage()]);
            return self::FAILURE;
        }
    }
}