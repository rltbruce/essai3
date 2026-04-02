<?php

use App\Exceptions\ApiException;

/**
 * Appel d'une API
 * @param string $url URL de l'API
 * @param string $method Méthode de l'API
 * @param array $headers En-têtes à envoyer
 * @param array $data Données à envoyer
 * @return array Réponse de l'API
 */
function callApi($url, $method = 'GET', array $headers = [], $data = []) {
    $curl = curl_init();
    $curl_headers = array();
    foreach ($headers as $key => $value) {
        if (is_string($key)) {
            $curl_headers[] = $key . ': ' . $value;
        } else {
            $curl_headers[] = $value;
        }
    }
    $opt_array = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_HTTPHEADER => $curl_headers,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ];
    if($method === 'POST') {
        $post_fields = isset($headers['Content-Type']) && $headers['Content-Type'] === 'application/json' ? json_encode($data) : $data;
        $opt_array[CURLOPT_POST] = true;
        $opt_array[CURLOPT_POSTFIELDS] = $post_fields;
    }
    curl_setopt_array($curl, $opt_array);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    if($response === false){
        throw new ApiException($err, $response);
    }
    
    return json_decode($response, true);
}

/**
 * Appel d'une API avec la méthode POST
 * @param string $url URL de l'API
 * @param array $data Données à envoyer
 * @param array $headers En-têtes à envoyer
 * @return array Réponse de l'API
 */
function post($url, $data = [], array $headers = []) {
    return callApi($url, 'POST', $headers, $data);
}

function get($url, array $headers = []){
    return callApi($url, "GET", $headers);
}
