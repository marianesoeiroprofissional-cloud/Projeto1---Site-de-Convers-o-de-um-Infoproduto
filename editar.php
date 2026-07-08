<?php
$conn = new mysqli("localhost", "root", "", "empresa_db");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM mensagens WHERE id = $id");
$dado = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $numero = $_POST['numero'];
    
    $sql = "UPDATE mensagens SET nome='$nome', email='$email', numero='$numero' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 50px; background: #f4f4f4; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        input { width: 95%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; }
        button { background: #2ecc71; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
    </style>
</head>
<body>

    <form method="POST">
        <h3>Editar Informações</h3>
        <input type="text" name="nome" value="<?php echo $dado['nome']; ?>" required>
        <input type="email" name="email" value="<?php echo $dado['email']; ?>" required>
        <input type="text" name="numero" value="<?php echo $dado['numero']; ?>" required>
        <button type="submit">Salvar Alterações</button>
        <br><br>
        <a href="admin.php">Cancelar</a>
    </form>

</body>
</html>