<?php
function fetchCountryDetails(string $country): array
{
    $url = "https://restcountries.com/v3.1/name/" . urlencode($country) . "?fullText=true";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 404 || !$response) {
        return [null, "Nenhum país encontrado com o nome fornecido."];
    }

    $data = json_decode($response);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return [null, "Erro ao decodificar a resposta da API."];
    }

    if (isset($data[0])) {
        return [$data[0], null];
    } else {
        return [null, "Erro inesperado ao buscar os dados do país."];
    }
}