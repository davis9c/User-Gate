<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ApiKeyAuth implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        $apiKey = $request->getHeaderLine('X-API-Key');

        if (!$apiKey) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'API Key is required.',
                ]);
        }

        $keyHash = hash('sha256', $apiKey);
        $db = db_connect();

        $record = $db->table('api_keys')
            ->select('api_keys.*')
            ->join('applications', 'applications.id = api_keys.application_id')
            ->where('api_keys.key_hash', $keyHash)
            ->where('api_keys.status', 'ACTIVE')
            ->where('applications.status', 'ACTIVE')
            ->get()
            ->getRowArray();

        if (!$record) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Invalid or inactive API Key.',
                ]);
        }

        // Atomic count+rate-limit check so concurrent requests can't overshoot.
        $now = date('Y-m-d H:i:s');
        $db->query(
            "UPDATE api_keys
                SET usage_count = usage_count + 1,
                    last_used_at = ?,
                    rate_window_started_at = CASE
                        WHEN rate_limit_per_minute IS NULL THEN rate_window_started_at
                        WHEN rate_window_started_at IS NULL OR rate_window_started_at < (NOW() - INTERVAL 1 MINUTE) THEN NOW()
                        ELSE rate_window_started_at
                    END,
                    rate_window_count = CASE
                        WHEN rate_limit_per_minute IS NULL THEN rate_window_count
                        WHEN rate_window_started_at IS NULL OR rate_window_started_at < (NOW() - INTERVAL 1 MINUTE) THEN 1
                        ELSE rate_window_count + 1
                    END
              WHERE id = ?
                AND (usage_limit IS NULL OR usage_count < usage_limit)
                AND (
                    rate_limit_per_minute IS NULL
                    OR rate_window_started_at IS NULL
                    OR rate_window_started_at < (NOW() - INTERVAL 1 MINUTE)
                    OR rate_window_count < rate_limit_per_minute
                )",
            [$now, $record['id']]
        );

        if ($db->affectedRows() === 0) {
            $fresh = $db->table('api_keys')->where('id', $record['id'])->get()->getRowArray();
            $overTotal = $fresh && $fresh['usage_limit'] !== null && (int) $fresh['usage_count'] >= (int) $fresh['usage_limit'];
            $message = $overTotal
                ? 'API Key usage limit reached.'
                : 'API Key rate limit exceeded. Try again in a minute.';

            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status'  => false,
                    'message' => $message,
                ]);
        }

        $record['usage_count'] = (int) $record['usage_count'] + 1;
        $record['last_used_at'] = $now;
        service('request')->apiKey = $record;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {}
}
