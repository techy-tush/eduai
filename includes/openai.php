<?php

define('OPENAI_API_KEY', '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');
define('OPENAI_MODEL', 'gpt-5-mini');

class OpenAI
{

    private $apiKey;
    private $model;

    public function __construct()
    {
        $this->apiKey = OPENAI_API_KEY;
        $this->model = OPENAI_MODEL;
    }

    public function ask($systemPrompt, $userPrompt)
    {

        $payload = [

            "model" => $this->model,

            "input" => [

                [
                    "role" => "system",
                    "content" => [
                        [
                            "type" => "input_text",
                            "text" => $systemPrompt
                        ]
                    ]
                ],

                [
                    "role" => "user",
                    "content" => [
                        [
                            "type" => "input_text",
                            "text" => $userPrompt
                        ]
                    ]
                ]

            ]

        ];

        $ch = curl_init("https://api.openai.com/v1/responses");

        curl_setopt_array($ch, [

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_POST => true,

            CURLOPT_HTTPHEADER => [

                "Authorization: Bearer ".$this->apiKey,

                "Content-Type: application/json"

            ],

            CURLOPT_POSTFIELDS => json_encode($payload)

        ]);

        $response = curl_exec($ch);

        curl_close($ch);

        return json_decode($response, true);

    }

}