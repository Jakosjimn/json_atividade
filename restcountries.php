<?php
$mensagem = "";
$pais = filter_input(INPUT_GET, 'pais', FILTER_SANITIZE_SPECIAL_CHARS);

if ($pais) {
    $url = "https://restcountries.com/v3.1/translation/" . rawurlencode($pais) . "?fullText=true";

    $options = [
        "http" => [
            "method" => "GET",
            "header" => "Contente-Type: application/json"
        ]
    ];
    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

        if ($response) {
        $data = json_decode($response, true);
    } else {
        $data = null;
    }

/*    $conexao = curl_init();
    curl_setopt($conexao, CURLOPT_URL, $url);
    curl_setopt($conexao, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($conexao);
    curl_close($conexao);
*/

    $data = json_decode($response, true);

    if (isset($data[0])) {
        $nome = ($data[0]['translations']['por']['common'] ?? 'N/A') . ' ou '. ($data[0]['translations']['por']['official'] ?? 'N/A');
        $capital = $data[0]['capital'][0] ?? 'N/A';
        $regiao = $data[0]['subregion'] ?? 'N/A';
        $populacao = number_format($data[0]['population'] ?? 0, 0, ',', '.');
        $linguas = isset($data[0]['languages']) ? implode(", ", array_values($data[0]['languages'])) : 'N/A';
        $moeda = isset($data[0]['currencies']) ? implode(", ", array_keys($data[0]['currencies'])) : 'N/A';
        $bandeira = $data[0]['flags']['png'] ?? '';

        $mensagem = "
            <h2>$nome</h2>
            <p><strong>Capital:</strong> $capital</p>
            <p><strong>Região:</strong> $regiao</p>
            <p><strong>População:</strong> $populacao</p>
            <p><strong>Línguas:</strong> $linguas</p>
            <p><strong>Moeda:</strong> $moeda</p>";
        if ($bandeira) {
            $mensagem .= "<img src='$bandeira' alt='Bandeira de $nome' style='width:350px;' />";
        }
}
else {
        $mensagem = "<p>País não encontrado.</p>";
    }
} else {
    $mensagem = "País não encontrado, ERRO NO BACKEND.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações do País</title>
    <link rel="stylesheet" href="./countries.css">
</head>
<body>
    <div class="container" id="pais-buscado">
    <span id="error"> <?= $mensagem ?></span>
    </div>
</body>
</html>