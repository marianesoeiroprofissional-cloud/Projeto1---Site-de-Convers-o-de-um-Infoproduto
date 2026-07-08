<?php
$conn = new mysqli("localhost", "root", "", "empresa_db");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM mensagens WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php"); // Volta para a lista
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }
}
?>