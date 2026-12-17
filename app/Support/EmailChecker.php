<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EmailChecker
{
    public static function exists(string $email): bool
    {
        $key = 'email-status:'.md5(strtolower($email));
        $status = Cache::get($key);

        if (! $status) {
            try {
                $status = Http::timeout(8)->get(config('services.abstract_email.url'), [
                    'api_key' => config('services.abstract_email.key'),
                    'email' => $email,
                ])->json('email_deliverability.status');
            } catch (ConnectionException $e) {
                report($e);
            }

            if ($status) {
                Cache::put($key, $status, now()->addDay());
            }
        }

        // unknown or service down: allow it, verification still protects us
        return strtolower((string) $status) !== 'undeliverable';
    }
}