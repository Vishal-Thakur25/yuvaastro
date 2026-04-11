<?php

namespace App\Services;
use GuzzleHttp\Client;

class FCMService
{


     // Public property to store the service account key
     public $serviceAccountKey = [
            "type"=>"service_account",
            "project_id"=> "yuvaastro-457ff",
            "private_key_id"=> "7291a4a7f86fb7539aba032f472ce6bd1ab6bb21",
            "private_key"=> "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDk6XXhFmOcq8ku\nYYfD1p1eF2cRhcfljkrPCQCZFUVXFHYo+Gri4IhsJmxSn1ba3WVPK6K7FDPQfvUC\naHWX67IgSaVbzHVeNg+OTtI+RaFl8d8FztgxTxbkzIfK7ZoESkY9Bv9qYiKCPH5I\n/PziOFow8SB3AH9YKNg3DpvdwEzWxDaXh98URb5+kOKdYbYqvrdsbfdeOgCWcSSy\nzJfD51GhmeO4UV/om+O4Oa+7fZlO280FAAxorZaW7mlbyTOAg26ZI0KBAm3d0YWG\nt+bhMjuew98+mMQRBg2kRMRsFETFCwS/bvFrNVANIYrNpQfnAhFU4CGiznS641Ih\nQgcbAjnBAgMBAAECggEAH6sGkkmhJTsEvYRjnl2x7qLpMNzjnyfUxJiXuxXcvmPH\nxvo6+0EZznBwWuvNPcEUM2QzgpMUafsuVRNzdT13qozVsgHymMJ823CfGFtUrUBN\nXMXVVdj9r1B2VsYRIRfPaMDvk92YrZDF3b4WFAu8unmZRq1McLtR0igUuxRP7QP8\nB3Sl98nbATxmKIKGxS7oiKcNgP4maOh8WU0EnCU8J2XqWCBJ1tq74K1kWOBNW5jX\nyHUANWRIPzf/PC1NO2g4JIS9lQTpM2CwNSIRk+P031FhRcd+Q1oMTsBBWwiOPWOc\nmVikSGvlgMS3fuZR8kDLUXe3RtG0sOhGa1DGnCTaawKBgQD9JqOOFNJN82nUfvLf\n65IioewcJTsrLmROaPsXCBChusB3sK+ZUIbNOUOG0ai54OY5h7/IAeLmA6oRPg5O\nxuLCO6z4TH+5kWkZQgpRHc78zngC/520XfNiOd926lBCjzfuLgxXRsVvDPQYlTxw\n1/SczKobu6r06wqwrjju9lhkPwKBgQDnfPxju+4S1ybnILb/7lgWIzjDdf6cSKQI\nV6TAaj3S94VFvaobNngXF2YrrEXzWk0uXkvshUXHpNY9baojWKOUhwAQTN0424KY\nWXOq20YyiZYz4q83/xMv/QlgyKd3+CItUCO3ogK/51aB+P8BsHSu7jKkWN9+NqAi\nvRQUhGXh/wKBgC1nAqp23YkRgQeVhSXX8Cu58sjRfJ0wAtl1RqNI1QLMpbxRugy7\nPpIMFSpW6/X6ehATYrgSbolmWtgg0xwZ242OemVGAxpbFAhtqcAGopsAxNF02uoA\nd6hETOnc+GwXl6ZmJ9x3Wu2h2x2VlnN+p+Z/Znr226B1j0NE2/0vvYatAoGAJ0cd\nzA5nJus6vpzecC6Q47C2QPQUb5AjxQaZ/cwJEXLOOjckVdm4JrLhsydX9yKrVeLK\nHye931Iox+ODqtuvZdRCPoHMR4l3b0I+Tg9GqeyOf99Gu8mcB9h3buSdBc4kfmvK\no63pqYYnN4Z4PmEia0wfa6NoyJGcOki6z4BniSECgYEApBMVZ+Il6fD4Ct6k2E8j\nT9EhZOH/Awsiq3cZjMfCw8q2IlNKRZFafLM/F+2IYiRPwatLDMp/e09eplsqCLE8\nmtPRhEtE/MQSI1j2uM/H7jyjTMyyePAn3j0fT8+n1GuErz/6jA2qj0q4El8vlkj+\nPKj2mD6tA6vDcI5+ZDRTFoU=\n-----END PRIVATE KEY-----\n",
            "client_email"=> "firebase-adminsdk-fbsvc@yuvaastro-457ff.iam.gserviceaccount.com",
            "client_id"=> "114849187406140135180",
            "auth_uri"=> "https://accounts.google.com/o/oauth2/auth",
            "token_uri"=> "https://oauth2.googleapis.com/token",
            "auth_provider_x509_cert_url"=> "https://www.googleapis.com/oauth2/v1/certs",
            "client_x509_cert_url"=> "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-fbsvc%40yuvaastro-457ff.iam.gserviceaccount.com",
            "universe_domain"=> "googleapis.com"
    ];


public static function send($userDeviceDetail, $notification)
{
    $fcmService = new self();
    $projectId = 'yuvaastro-457ff';
    $serverApiKey = env('FCM_SERVER_KEY');
    $accessToken = $fcmService->getAccessToken($serverApiKey);

    $endpoint = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';

    $responses = []; // Array to store individual responses

    foreach ($userDeviceDetail->pluck('fcmToken')->all() as $token) {
        $notificationType = isset($notification['body']['notificationType']) ? (string) $notification['body']['notificationType'] : null;


        // $payload = [
        //     'message' => [
        //         'token' => $token,
        //         'notification' => [
        //             'title' => $notification['title'],
        //             'body' => $notification['body']['description'],
        //         ],
        //         'data' => [
        //             'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
        //             'body' => json_encode($notification['body']),

        //         ],
        //         'android' => [
        //             'priority' => 'high',
        //         ],
        //     ],
        // ];

        $payload = [
            'message' => [
                'token' => $token,
                // 'notification' => [
                //   'title' => $notification['title'],
                // ],
                'data' => [
                    'title' => $notification['title'],
                     'description' => $notification['body']['description'],
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    'body' => json_encode($notification['body']),

                ],
                'android' => [
                    'priority' => 'high',
                ],
            ],
        ];


        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $responses[] = json_decode($response, true);
    }

    return $responses;
}


    private function getAccessToken($serverApiKey)
    {
        $url = 'https://www.googleapis.com/oauth2/v4/token';
        $data = [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $this->generateJwtAssertion($serverApiKey),
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $body = json_decode($response, true);

        return $body['access_token'];
    }


    private function generateJwtAssertion($serverApiKey)
{
    $now = time();
    $exp = $now + 3600; // Token expires in 1 hour

    $jwtClaims = [
        'iss' => $this->serviceAccountKey['client_email'],
        'sub' => $this->serviceAccountKey['client_email'],
        'aud' => 'https://www.googleapis.com/oauth2/v4/token',
        'scope' => 'https://www.googleapis.com/auth/cloud-platform',
        'iat' => $now,
        'exp' => $exp,
    ];

    $jwtHeader = [
        'alg' => 'RS256',
        'typ' => 'JWT',
    ];

    $base64UrlEncodedHeader = $this->base64UrlEncode(json_encode($jwtHeader));
    $base64UrlEncodedClaims = $this->base64UrlEncode(json_encode($jwtClaims));

    $signatureInput = $base64UrlEncodedHeader.'.'.$base64UrlEncodedClaims;

    $privateKey = openssl_pkey_get_private($this->serviceAccountKey['private_key']);
    openssl_sign($signatureInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);
    openssl_free_key($privateKey);

    $base64UrlEncodedSignature = $this->base64UrlEncode($signature);

    return $signatureInput.'.'.$base64UrlEncodedSignature;
}



    private function base64UrlEncode($input)
    {
        return rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
    }



    // public static function send($userDeviceDetail, $notification)
    // {
    //     $serverApiKey = env('FCM_SERVER_KEY');
    //     $payload = [
    //         "notification" => [
    //             "title" => $notification['title'],
    //             "body" => $notification['body']['description'],
    //         ],
    //         "data" => [
    //             "click_action" => "FLUTTER_NOTIFICATION_CLICK",
    //             "body" => $notification['body'],

    //         ],
    //         "android" => [
    //             "priority" => 'high',
    //         ],
    //         "registration_ids" => $userDeviceDetail->pluck('fcmToken')->all(),
    //     ];
    //     $dataString = json_encode($payload);
    //     $headers = [
    //         'Authorization: key=' . $serverApiKey,
    //         'Content-Type: application/json',
    //     ];
    //     $ch = curl_init();

    //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
    //     return curl_exec($ch);

	// 	curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
	// 	curl_setopt($ch, CURLOPT_POST, true);
	// 	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	// 	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
	// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// 	curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
	// 	// Set a short timeout to make the request asynchronous
	// 	curl_setopt($ch, CURLOPT_TIMEOUT, 1);
	// 	 // Execute the request in the background
	// 	curl_exec($ch);
	// 	// Close the cURL handle
	// 	curl_close($ch);
	// 	return true;
    // }
}

