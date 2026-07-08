<?php
// Forçar exibição de erros durante o desenvolvimento
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Garante texto limpo sem cache
header('Content-Type: text/plain; charset=utf-8');

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "empresa_db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("ERRO DE CONEXÃO: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta os dados limpando espaços extras
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');
    
    // Validação mínima para garantir que não chegue vazio no banco
    if (empty($nome) || empty($email) || empty($numero) || empty($assunto)) {
        die("ERRO: Campos obrigatórios não preenchidos.");
    }

    // Usando Prepared Statements para evitar gravação nula ou falhas por aspas/caracteres
    $stmt = $conn->prepare("INSERT INTO mensagens (nome, email, numero, assunto, mensagem) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt) {
        // "sssss" indica que os 5 parâmetros são do tipo string
        $stmt->bind_param("sssss", $nome, $email, $numero, $assunto, $mensagem);
        
        if ($stmt->execute()) {
            echo "SUCESSO_TOTAL";
        } else {
            echo "ERRO_SQL: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "ERRO_PREPARE: " . $conn->error;
    }
} else {
    echo "ERRO: O formulário não foi enviado via POST.";
}

$conn->close();
?>