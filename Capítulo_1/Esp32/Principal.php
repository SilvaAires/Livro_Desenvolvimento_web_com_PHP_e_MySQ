<?php
$comando = $_GET['acao'] ?? '';

if ($comando === 'ligar') {
    file_get_contents('http://10.1.6.232/ligar'); // IP do ESP
} elseif ($comando === 'desligar') {
    file_get_contents('http://10.1.6.232/desligar');
}
?>

<h1>Controle de Luz</h1>
<a href="?acao=ligar">Ligar</a> | <a href="?acao=desligar">Desligar</a>

