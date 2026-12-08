<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Server-side PhotoCAD v1 API Client
 * Reads the API key from a single centralized source (photocad_settings DB -> photocad config fallback).
 */
class Photocad_client
{
    private $CI;
    private $timeout = 45;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->model('Credit_model');
        $this->CI->config->load('photocad', TRUE);
        $cfgTimeout = (int)$this->CI->config->item('photocad_timeout', 'photocad');
        if ($cfgTimeout > 0) {
            $this->timeout = $cfgTimeout;
        }
    }

    /**
     * Get active PhotoCAD settings.
     */
    public function get_settings()
    {
        return $this->CI->Credit_model->get_photocad_settings();
    }

    /**
     * GET /account
     * Returns master PhotoCAD account credits, plan, ceiling, and free conversions.
     */
    public function get_account()
    {
        $res = $this->request('GET', '/account');
        if (!$res['ok']) {
            return $res;
        }
        return [
            'ok' => true,
            'http_code' => $res['http_code'],
            'data' => $res['json'],
        ];
    }

    /**
     * POST /convert
     * Supports either multipart image_file upload or JSON sample sandbox ("car"|"building"|"dog").
     */
    public function start_conversion($options = [])
    {
        $idempotencyKey = !empty($options['idempotency_key']) ? $options['idempotency_key'] : $this->generate_uuid();
        $headers = ['Idempotency-Key: ' . $idempotencyKey];

        $detailed = isset($options['detailed']) ? (bool)$options['detailed'] : true;
        $removeBg = isset($options['remove_background']) ? (bool)$options['remove_background'] : false;

        if (!empty($options['sample'])) {
            $payload = [
                'sample' => (string)$options['sample'],
                'detailed' => $detailed,
                'remove_background' => $removeBg,
            ];
            $headers[] = 'Content-Type: application/json';
            $res = $this->request('POST', '/convert', json_encode($payload), $headers, 1);
        } else {
            $filePath = isset($options['file_path']) ? (string)$options['file_path'] : '';
            $mimeType = isset($options['mime_type']) ? (string)$options['mime_type'] : 'application/octet-stream';
            $fileName = isset($options['file_name']) ? (string)$options['file_name'] : basename($filePath);

            if (empty($filePath) || !is_file($filePath)) {
                return [
                    'ok' => false,
                    'http_code' => 400,
                    'error_code' => 'missing_file',
                    'error_message' => 'Uploaded image file not found on server.',
                    'raw' => null,
                ];
            }

            $postFields = [
                'image_file' => new CURLFile($filePath, $mimeType, $fileName),
                'detailed' => $detailed ? 'true' : 'false',
                'remove_background' => $removeBg ? 'true' : 'false',
            ];
            if (!empty($options['pdf_page']) && (int)$options['pdf_page'] > 0) {
                $postFields['page'] = (string)(int)$options['pdf_page'];
            }

            $res = $this->request('POST', '/convert', $postFields, $headers, 1);
        }

        if (!$res['ok']) {
            return $res;
        }

        return [
            'ok' => true,
            'http_code' => $res['http_code'],
            'data' => $res['json'],
            'credits_charged' => isset($res['headers']['x-credits-charged']) ? (float)$res['headers']['x-credits-charged'] : null,
            'raw' => $res['body'],
        ];
    }

    /**
     * GET /conversions/{id}
     */
    public function get_conversion_status($job_id)
    {
        $job_id = rawurlencode((string)$job_id);
        $res = $this->request('GET', '/conversions/' . $job_id, null, [], 1);
        if (!$res['ok']) {
            return $res;
        }
        return [
            'ok' => true,
            'http_code' => $res['http_code'],
            'data' => $res['json'],
            'raw' => $res['body'],
        ];
    }

    /**
     * GET /conversions/{id}/files/{format}
     */
    public function download_file($job_id, $format, $query_params = [])
    {
        $allowedFormats = ['dxf', 'dwg', 'svg', 'pdf', 'geometry', 'preview'];
        if (!in_array($format, $allowedFormats, true)) {
            return [
                'ok' => false,
                'http_code' => 400,
                'error_code' => 'invalid_format',
                'error_message' => 'Unsupported format requested.',
            ];
        }

        $qs = [];
        $allowedKeys = ['longest', 'max_width', 'max_height', 'scale_factor', 'units', 'margin', 'stroke', 'dxf_version', 'name_prefix'];
        foreach ($allowedKeys as $k) {
            if (isset($query_params[$k]) && $query_params[$k] !== '' && $query_params[$k] !== null) {
                $qs[$k] = $query_params[$k];
            }
        }

        $path = '/conversions/' . rawurlencode((string)$job_id) . '/files/' . $format;
        if (!empty($qs)) {
            $path .= '?' . http_build_query($qs);
        }

        $res = $this->request('GET', $path, null, [], 1, false);
        if (!$res['ok']) {
            return $res;
        }

        return [
            'ok' => true,
            'http_code' => $res['http_code'],
            'body' => $res['body'],
            'content_type' => isset($res['headers']['content-type']) ? $res['headers']['content-type'] : 'application/octet-stream',
        ];
    }

    /**
     * DELETE /conversions/{id}
     */
    public function delete_conversion($job_id)
    {
        $job_id = rawurlencode((string)$job_id);
        $res = $this->request('DELETE', '/conversions/' . $job_id, null, [], 0);
        if (!$res['ok']) {
            return $res;
        }
        return [
            'ok' => true,
            'http_code' => $res['http_code'],
            'data' => $res['json'],
        ];
    }

    /**
     * Core cURL executor with Retry-After handling (429/503) and exponential backoff on 5xx.
     */
    private function request($method, $endpoint, $body = null, $extraHeaders = [], $maxRetries = 1, $expectJson = true)
    {
        $settings = $this->get_settings();
        $apiKey = trim((string)$settings->api_key);
        $baseUrl = rtrim((string)$settings->base_url, '/');

        if (empty($apiKey)) {
            return [
                'ok' => false,
                'http_code' => 500,
                'error_code' => 'missing_api_key',
                'error_message' => 'PhotoCAD API key is not configured in Admin Settings.',
                'raw' => null,
            ];
        }

        $url = $baseUrl . $endpoint;
        $attempt = 0;

        while (true) {
            $attempt++;
            $ch = curl_init($url);

            $respHeaders = [];
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

            $headers = array_merge([
                'Authorization: Bearer ' . $apiKey,
                'Accept: application/json',
            ], $extraHeaders);

            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            if ($method === 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            } elseif ($method === 'DELETE') {
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            }

            curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($curl, $headerLine) use (&$respHeaders) {
                $len = strlen($headerLine);
                $parts = explode(':', $headerLine, 2);
                if (count($parts) === 2) {
                    $respHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return $len;
            });

            $responseBody = curl_exec($ch);
            $curlErrNo = curl_errno($ch);
            $curlErr = curl_error($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($curlErrNo !== 0) {
                if ($attempt <= $maxRetries) {
                    sleep(1);
                    continue;
                }
                return [
                    'ok' => false,
                    'http_code' => 502,
                    'error_code' => 'network_error',
                    'error_message' => 'Unable to reach PhotoCAD API: ' . $curlErr,
                    'raw' => null,
                ];
            }

            // Rate limit / service unavailable handling
            if (($httpCode === 429 || $httpCode === 503) && $attempt <= $maxRetries) {
                $retryAfter = isset($respHeaders['retry-after']) ? (int)$respHeaders['retry-after'] : 2;
                $retryAfter = max(1, min(6, $retryAfter));
                sleep($retryAfter);
                continue;
            }

            // 5xx retry with exponential backoff (capped)
            if ($httpCode >= 500 && $httpCode < 600 && $attempt <= $maxRetries) {
                sleep(min(4, (int)pow(2, $attempt - 1)));
                continue;
            }

            if ($httpCode < 200 || $httpCode >= 300) {
                $parsed = json_decode((string)$responseBody, true);
                $errCode = 'photocad_error_' . $httpCode;
                $errMsg = 'PhotoCAD API returned HTTP ' . $httpCode;
                if (is_array($parsed) && !empty($parsed['errors'][0])) {
                    $first = $parsed['errors'][0];
                    $errCode = !empty($first['code']) ? $first['code'] : $errCode;
                    $title = !empty($first['title']) ? $first['title'] : '';
                    $detail = !empty($first['detail']) ? $first['detail'] : '';
                    $errMsg = trim($title . ($title && $detail ? ' — ' : '') . $detail) ?: $errMsg;
                }
                return [
                    'ok' => false,
                    'http_code' => $httpCode,
                    'error_code' => $errCode,
                    'error_message' => $errMsg,
                    'raw' => $responseBody,
                    'headers' => $respHeaders,
                ];
            }

            $json = null;
            if ($expectJson) {
                $json = json_decode((string)$responseBody, true);
            }

            return [
                'ok' => true,
                'http_code' => $httpCode,
                'body' => $responseBody,
                'json' => $json,
                'headers' => $respHeaders,
            ];
        }
    }

    /**
     * Generate RFC 4122 v4 UUID for Idempotency-Key.
     */
    public function generate_uuid()
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
