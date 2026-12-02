<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\Http;

use AlsendoOne\SDK\AlsendoClient;
use AlsendoOne\SDK\Exception\ConnectionException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

final class GuzzleHttpClient implements HttpClientInterface
{
    private Client $client;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $defaults = [
            'timeout' => 30,
            'connect_timeout' => 10,
            'http_errors' => false,
            'headers' => [
                'User-Agent' => sprintf('AlsendoOneSDK/%s PHP/%s', AlsendoClient::version(), PHP_VERSION),
            ],
        ];

        $this->client = new Client(array_replace_recursive($defaults, $config));
    }

    public function send(Request $request): Response
    {
        $options = ['headers' => $request->getHeaders()];
        if ($request->getBody() !== null) {
            $options['body'] = $request->getBody();
        }

        try {
            $response = $this->client->request($request->getMethod(), $request->getUrl(), $options);
        } catch (GuzzleException $e) {
            throw new ConnectionException('HTTP request failed: ' . $e->getMessage(), 0, $e);
        }

        $headers = [];
        foreach ($response->getHeaders() as $name => $values) {
            $headers[$name] = implode(', ', $values);
        }

        return new Response($response->getStatusCode(), $headers, (string) $response->getBody());
    }
}
