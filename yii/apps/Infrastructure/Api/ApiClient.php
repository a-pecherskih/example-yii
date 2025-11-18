<?php

namespace app\apps\Infrastructure\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ApiClient
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => \Yii::$app->params['api']['host'],
        ]);
    }

    public function send(ApiClientRequest $request): void
    {
        $data = [
            'name' => $request->name->getValue(),
            'phone' => $request->phone->getValue(),
            'email' => $request->email->getValue(),
            'comment' => $request->message->getValue(),
        ];

        $url = '/test';

        try {
            $response = $this->client->post($url, [
                'body' => $data,
            ]);

            $body = $response->getBody()->getContents();

            \Yii::warning(["API response", $body, ['data' => json_encode($data)]]);
        } catch (RequestException $e) {
            // Обработка ошибок
            $error = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();

            \Yii::error("API error: $error");
        }
    }
}