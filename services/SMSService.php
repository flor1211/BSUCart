<?php
    require __DIR__ . '/../config/env.php';
    require_once __DIR__ . '/../controllers/SMSController.php';


class SMSService {
    private $apiKey;
    private $baseUrl;
    private $sender;
    private $log;

    public function __construct()
    {
        $this->apiKey = $_ENV['SMS_API_KEY'];
        $this->baseUrl = $_ENV['SMS_URL'];

    }

    /**
     * Send SMS
     */
    public function send($number, $type, $message) {
        $log = new LogsController();
        // Prepare data payload
        $data = [
            'to' => '+63' . $number,
            'message' => $message
        ];

        // Initialize cURL
        $curl = curl_init();
        
        // Set cURL options
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->baseUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
            ],
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);
        
        if ($error) {
            $log->logSMS($number, $type, $message . "\nError:" . $error, "Failed");
            return ['success' => false, 'message' => $error];
        }

        $log->logSMS($number, $type, $message, "Success");
        $decoded = json_decode($response, $response);
        return $decoded ?: ['success' => false, 'message' => 'Invalid JSON response'];

    }
}