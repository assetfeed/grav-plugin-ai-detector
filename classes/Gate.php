<?php

namespace Grav\Plugin\AiDetector;

use Grav\Common\HTTP\Client;

/** The route's checks, without Grav in them so plain php can test them. */
final class Gate
{
    public const TASK = 'aidetector';

    /**
     * The checks, in order: POST only, a user who may edit pages, a valid admin nonce, a string "text".
     *
     * @param mixed $text the "text" form field
     *
     * @return array{0:int,1:array} status and body, in the API's shape
     */
    public static function handle(string $method, bool $canEdit, bool $nonceOk, $text, AiDetectorClient $client): array
    {
        $error = static fn (int $status, string $message): array => [$status, ['success' => false, 'error' => ['message' => $message]]];

        if (strtoupper($method) !== 'POST') {
            return $error(405, 'Use POST.');
        }

        if (!$canEdit) {
            return $error(403, 'You are not allowed to check texts.');
        }

        if (!$nonceOk) {
            return $error(403, 'The admin token is invalid. Reload the page and try again.');
        }

        if (!is_string($text)) {
            return $error(400, 'Send the text as the "text" form field.');
        }

        return $client->check($text);
    }

    /**
     * The HTTP call: (url, headers, JSON body) => [status, body]; status 0 when the API was not reached.
     * Goes through Grav's HTTP client, so the proxy settings of the site apply. Redirects are not followed.
     */
    public static function httpSend(string $url, array $headers, string $body): array
    {
        try {
            // Passed as client overrides, the headers replace Grav's defaults (which carry the site URL as Referer);
            // request-level headers would only be merged with them.
            $response = Client::getClient(['headers' => $headers])->request('POST', $url, [
                'body'          => $body,
                'max_redirects' => 0,
                'timeout'       => 15,
                'max_duration'  => 60,
            ]);

            return [$response->getStatusCode(), $response->getContent(false)];
        } catch (\Throwable) {
            return [0, ''];
        }
    }
}
