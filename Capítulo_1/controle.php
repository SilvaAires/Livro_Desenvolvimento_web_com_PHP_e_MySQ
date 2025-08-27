<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $temperatura = $_POST['temperatura'] ?? 'sem valor';
    $umidade = $_POST['umidade'] ?? 'sem valor';

    echo "Temperatura recebida: $temperatura °C<br>";
    echo "Umidade recebida: $umidade %<br>";
} else {
    echo "Acesse via método POST.";
}