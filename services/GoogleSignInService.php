<?php

    require __DIR__ . '/../vendor/autoload.php';
    require __DIR__ . '/../config/env.php';

    
    use Google\Client as Google_Client;
    use Google\Service\Oauth2 as Google_Service_Oauth2;

    class GoogleSignInService {
        private $client;

        public function __construct()
        {
            $this->client = new Google_Client();
            $this->client->setClientId($_ENV['GOOGLE_SIGNIN_CLIENT_ID']);
            $this->client->setClientSecret($_ENV['GOOGLE_SIGNIN_CLIENT_SECRET']);
            $this->client->setRedirectUri($_ENV['GOOGLE_SIGNIN_REDIRECT_URI']);
            $this->client->addScope("email");
            $this->client->addScope("profile");
            $this->client->setPrompt('select_account');
            
        }

        public function getAuthUrl(){
            return $this->client->createAuthUrl();
        }

        public function getUserData($code){
            $token = $this->client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                throw new Exception("Google OAuth Error: " . $token['error_description']);
            }

            $this->client->setAccessToken($token);

            $oauth2 = new Google_Service_Oauth2($this->client);
            return $oauth2->userinfo->get();
        }
    }




?>