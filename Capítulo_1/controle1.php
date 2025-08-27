<?php
$arquivo_dados = "dados.txt";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $temperatura = $_POST['temperature'] ?? 'sem valor';
    $umidade = $_POST['humidity'] ?? 'sem valor';

    // Salva os dados em um arquivo para uso posterior
    $dados = "Temperatura: $temperatura °C\nUmidade: $umidade %";
    file_put_contents($arquivo_dados, $dados);

    echo "Dados recebidos e salvos com sucesso.";
} else {
    // Exibe os dados salvos ao acessar via navegador
    if (file_exists($arquivo_dados)) {
        echo nl2br(file_get_contents($arquivo_dados));
    } else {
        echo "Ainda não há dados enviados.";
    }
}
