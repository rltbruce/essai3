<?php

use App\Exceptions\ApiException;

/**
 * Appel d'une API
 * @param string $url URL de l'API
 * @param string $method Méthode de l'API
 * @param array $data Données à envoyer
 * @return array Réponse de l'API
 */
function callApi($url, $method = 'GET', $data = []): array {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    if($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    }
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if($httpCode === 200){
        return json_decode($response, true);
    }
    
    throw new ApiException($httpCode, $response);
}

/**
 * Appel d'une API avec la méthode POST
 * @param string $url URL de l'API
 * @param array $data Données à envoyer
 * @return array Réponse de l'API
 */
function post($url, $data = []): array {
    return callApi($url, 'POST', $data);
}
