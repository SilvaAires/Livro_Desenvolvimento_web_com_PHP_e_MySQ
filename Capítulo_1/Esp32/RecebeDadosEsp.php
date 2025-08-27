<?php
    /*
    include_once __DIR__ . '/Conexao/Conexao.php';
    private $conexao;
    public function __construct(){
        $this->conexao = Conexao::getConexao();
    }
    $arquivo_dados = "dados.txt";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $temperatura = $_POST['temperature'] ?? 'sem valor';
        $umidade = $_POST['humidity'] ?? 'sem valor';

        // Salva os dados em um arquivo para uso posterior
        $dados = "Temperatura: $temperatura °C\nUmidade: $umidade %";
        file_put_contents($arquivo_dados, $dados);

        $pstmt = $this->conexao->prepare("INSERT INTO dados 
        (temperature, humidity) VALUES (?,?)");
        $pstmt->bindValue(1, $temperatura);
        $pstmt->bindValue(2, $umidade);
        $pstmt->execute();
        return $pstmt;

        echo "Dados recebidos e salvos com sucesso. ".$pstmt;
    } else {
        // Exibe os dados salvos ao acessar via navegador
        $pstmt = $this->conexao->prepare("SELECT * FROM dados");
        if (file_exists($arquivo_dados)) {
            echo nl2br(file_get_contents($arquivo_dados));
        } else {
            echo "Ainda não há dados enviados.";
        }
    }*/
?>
<?php
// Conexão direta (sem classe)
try {
    $pdo = new PDO("mysql:host=localhost;dbname=testeesp;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

$arquivo_dados = "dados.txt";

// Se for POST, salva no arquivo e banco
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $temperatura=0;
    $umidade=0;
    $temperatura = $_POST['temperature'] ?? 'sem valor';
    $umidade = $_POST['humidity'] ?? 'sem valor';

    // Salvar em arquivo
    $dados = "Temperatura: $temperatura °C\nUmidade: $umidade %";
    file_put_contents($arquivo_dados, $dados);

    // Salvar no banco
    $stmt = $pdo->prepare("INSERT INTO dados (temperature, humidity) VALUES (?, ?)");
    $res = $stmt->execute([$temperatura, $umidade]);

    echo "Dados recebidos com sucesso. ";
    print_r($res);
} else {
    /*/ GET: apenas exibir dados do banco
    echo "<h2>Últimos dados registrados:</h2>";

    $stmt = $pdo->query("SELECT * FROM dados ORDER BY id DESC LIMIT 10");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: {$row['id']}<br>";
        echo "Temperatura: {$row['temperature']} °C<br>";
        echo "Umidade: {$row['humidity']} %<br>";
        echo "<hr>";
    }

    if (file_exists($arquivo_dados)) {
        echo "<h3>Último dado salvo no arquivo:</h3>";
        echo nl2br(file_get_contents($arquivo_dados));
    }*/
    echo "<h2>Últimos dados registrados:</h2>";

    // Obter página atual da URL (padrão: 1)
    $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $limite = 10;
    $offset = ($pagina - 1) * $limite;

    // Consulta paginada
    $stmt = $pdo->prepare("SELECT * FROM dados ORDER BY id DESC LIMIT :limite OFFSET :offset");
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: {$row['id']}<br>";
        echo "Temperatura: {$row['temperature']} °C<br>";
        echo "Umidade: {$row['humidity']} %<br>";
        echo "<hr>";
    }

    // Total de registros (para calcular número de páginas)
    $totalRegistros = $pdo->query("SELECT COUNT(*) FROM dados")->fetchColumn();
    $totalPaginas = ceil($totalRegistros / $limite);

    // Navegação de páginas
    echo "<div><strong>Páginas:</strong> ";
    for ($i = 1; $i <= $totalPaginas; $i++) {
        if ($i == $pagina) {
            echo "<strong>[$i]</strong> ";
        } else {
            echo "<a href='?pagina=$i'>$i</a> ";
        }
    }
    echo "</div><br>";

    // Mostrar último dado salvo no arquivo
    if (file_exists($arquivo_dados)) {
        echo "<h3>Último dado salvo no arquivo:</h3>";
        echo nl2br(file_get_contents($arquivo_dados));
    }

}
?>
