<?php

namespace Eulerpool;

class HttpClient
{
    public function __construct(
        private string $apiKey,
        private array $options = [],
    ) {
        $this->options += [
            'base_url' => 'https://api.eulerpool.com/api/1',
            'use_auth_header' => false,
            'max_retries' => 2,
            'timeout' => 30.0,
        ];
        $this->options['base_url'] = rtrim($this->options['base_url'], '/');
    }

    public function get(string $path, array $params = []): mixed
    {
        return $this->request('GET', $path, $params, null);
    }

    public function post(string $path, mixed $body = null, array $params = []): mixed
    {
        return $this->request('POST', $path, $params, $body);
    }

    public function delete(string $path, array $params = []): mixed
    {
        return $this->request('DELETE', $path, $params, null);
    }

    private function request(string $method, string $path, array $params, mixed $body): mixed
    {
        $url = $this->options['base_url'] . $path;
        $query = $params;
        if (empty($this->options['use_auth_header'])) {
            $query = ['token' => $this->apiKey] + $query;
        }
        if ($query) {
            $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($query);
        }
        $last = null;
        $retries = (int) $this->options['max_retries'];
        for ($attempt = 0; $attempt <= $retries; $attempt++) {
            if ($attempt > 0) {
                usleep((int) (min(1000000 * (2 ** ($attempt - 1)), 8000000)));
            }
            $ch = curl_init($url);
            $headers = [
                'Accept: application/json',
                'Authorization: Bearer ' . $this->apiKey,
                'User-Agent: eulerpool-php/1.0.0',
            ];
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => (int) $this->options['timeout'],
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $headers,
            ]);
            if ($body !== null) {
                $headers[] = 'Content-Type: application/json';
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            }
            $raw = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);
            if ($raw === false) {
                $last = new EulerpoolException($err ?: 'curl failed', 0, 'request_failed');
                continue;
            }
            if ($code >= 200 && $code < 300) {
                if ($raw === '' || $raw === false) {
                    return null;
                }
                $decoded = json_decode($raw, true);
                return $decoded === null && json_last_error() !== JSON_ERROR_NONE ? $raw : $decoded;
            }
            $ex = $this->map($code, $raw);
            if ($code !== 429 && $code < 500) {
                throw $ex;
            }
            $last = $ex;
        }
        throw $last ?? new EulerpoolException('Request failed after retries.', 0, 'request_failed');
    }

    private function map(int $status, string $body): EulerpoolException
    {
        $msg = $body;
        $json = json_decode($body, true);
        if (is_array($json)) {
            $msg = $json['message'] ?? $json['error'] ?? $body;
        }
        return match (true) {
            $status === 400 => new BadRequestError($msg),
            $status === 401 => new AuthenticationError($msg),
            $status === 404 => new NotFoundError($msg),
            $status === 429 => new RateLimitError($msg),
            $status >= 500 => new ServerError($msg),
            default => new EulerpoolException($msg, $status, 'api_error'),
        };
    }
}
