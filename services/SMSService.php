<?php
    require __DIR__ . '/../config/env.php';


class SMSService {
    private $apiKey;
    private $baseUrl;
    private $sender;

    public function __construct()
    {
        $this->apiKey = $_ENV['INFOBIP_API_KEY'];
        $this->baseUrl = $_ENV['INFOBIP_BASE_URL']; // e.g., e5pqzr.api.infobip.com
        $this->sender = $_ENV['INFOBIP_SENDER'];    // Must be registered
    }

    /**
     * Send SMS via Infobip (auto-whitelist for demo accounts)
     */
    public function send($to, $message) {
        // Validate inputs
        if (empty($to) || empty($message)) {
            return ['success' => false, 'response' => 'Phone number and message cannot be empty.'];
        }

        if ($to[0] !== '+') {
            return ['success' => false, 'response' => 'Phone number must be in international format (+639...).'];
        }

        // Step 1: Add to whitelist (demo accounts)
        $whitelistResult = $this->addToWhitelist($to);
        if (!$whitelistResult['success']) {
            return ['success' => false, 'response' => 'Failed to whitelist number: ' . $whitelistResult['response']];
        }

        // Step 2: Send SMS
        return $this->sendSMS($to, $message);
    }

    /**
     * Add number to Infobip whitelist
     */
    private function addToWhitelist($number) {
        $url = "https://{$this->baseUrl}/signals/1/trusted-msisdns";

        $payload = ['trustedMSISDNs' => [$number]];

        $headers = [
            'Authorization: App ' . $this->apiKey,
            'Content-Type: application/json'
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'response' => $response];
        } else {
            return ['success' => false, 'response' => $response];
        }
    }

    /**
     * Send SMS using Infobip API
     */
    private function sendSMS($to, $message) {
        $url = "https://{$this->baseUrl}/sms/2/text/advanced";

        $payload = [
            'messages' => [
                [
                    'from' => $this->sender,
                    'destinations' => [['to' => $to]],
                    'text' => $message
                ]
            ]
        ];

        $headers = [
            'Authorization: App ' . $this->apiKey,
            'Content-Type: application/json'
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'response' => $response];
        } else {
            return ['success' => false, 'response' => $response];
        }
    }
}
