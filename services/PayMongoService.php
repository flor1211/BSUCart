<?php

    require __DIR__ . '/../config/env.php';

    class PayMongoService {
        private $secretKey;

        public function __construct() {
            $this->secretKey = $_ENV['PAYMONGO_SECRET_KEY'];
        }

        public function createPaymentIntent($amount, $description) {
            $data = [
                'data' => [
                    'attributes' => [
                        'amount' => $amount * 100, 
                        'payment_method_allowed' => ['card', 'gcash', 'paymaya'],
                        'currency' => 'PHP',
                        'description' => $description
                    ]
                ]
            ];

            $ch = curl_init('https://api.paymongo.com/v1/payment_intents');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Basic ' . base64_encode($this->secretKey . ':'),
                    'Content-Type: application/json'
                ],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data)
            ]);

            $response = curl_exec($ch);
            curl_close($ch);
            return json_decode($response, true);
        }

        public function createCheckout($orderRef, $amount, $description, $successURL, $cancelURL){
            $data = [
                "data" => [
                    "attributes" => [
                        "line_items" => [[
                            "name" => $description,
                            "amount" => $amount * 100,
                            "currency" => "PHP",
                            "quantity" => 1
                        ]],
                        "payment_method_types" => ["gcash", "paymaya", "card"],
                        "success_url" => $successURL,
                        "cancel_url" => $cancelURL,
                        "description" => $description,

                        "metadata" => [
                            "order_reference" => $orderRef
                        ]
                    ]
                ]
            ];

            $ch = curl_init("https://api.paymongo.com/v1/checkout_sessions");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic " . base64_encode($this->secretKey . ":"),
                    "Content-Type: application/json"
                ],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data)
            ]);

            $response = curl_exec($ch);
            curl_close($ch);

            return json_decode($response, true);
        }

        public function fetchCheckoutSession($sessionID){
            $ch = curl_init("https://api.paymongo.com/v1/checkout_sessions/$sessionID");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic " . base64_encode($this->secretKey . ":"),
                    "Content-Type: application/json"
                ]

            ]);
            $response = curl_exec($ch);
            curl_close($ch);

            return json_decode($response, true);

        }
    }
