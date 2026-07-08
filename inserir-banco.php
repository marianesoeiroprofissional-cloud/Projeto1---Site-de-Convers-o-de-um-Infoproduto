<?php
// Configurações do seu banco de dados
$host    = 'localhost';
$db_name = 'empresa_db'; // Substitua pelo nome do seu banco
$username = 'root';              // Substitua pelo usuário do seu banco (padrão local: root)
$password = '';                  // Substitua pela senha do seu banco (padrão local: vazia)

try {
    // Criação da conexão via PDO configurando o charset para aceitar acentos e caracteres especiais
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    
    // Configura o PDO para lançar exceções em caso de erros de SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Se a conexão falhar, exibe o erro e para a execução do sistema
    die("Erro crítico na conexão com o banco de dados: " . $e->getMessage());
}


// 1. Inclui o arquivo de conexão que criamos acima

// 2. Verifica se a requisição veio de fato do formulário (via método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Resgata e limpa os dados enviados pelos inputs (removendo espaços extras)
    $nome_completo = trim($_POST['nome_completo']);
    $cpf           = trim($_POST['cpf']);
    $telefone      = trim($_POST['telefone']);
    $usuario_email = trim($_POST['usuario_email']);
    $senha_limpa   = trim($_POST['senha']);
    $email_contato = trim($_POST['email_contato']);
    $status_conta  = trim($_POST['status_conta']);
    
    // Como este formulário é para o Chefe cadastrar os funcionários dele, 
    // definimos o nível de acesso fixo como 'operador' (acesso limitado)
    $nivel_acesso  = trim($_POST['nivel_acesso']);

    // 4. SEGURANÇA: Criptografa a senha usando o algoritmo nativo e seguro do PHP
    // Nunca salve senhas em texto limpo no banco de dados!
    $senha_criptografada = password_hash($senha_limpa, PASSWORD_DEFAULT);

    try {
        // 5. Prepara a Query SQL usando "Prepared Statements" (:nome, :cpf, etc.)
        // Isso impede completamente ataques de SQL Injection, que é quando tentam burlar o formulário
        $sql = "INSERT INTO administradores (nome_completo, cpf, telefone, usuario_email, senha, email_contato, status_conta, nivel_acesso) 
                VALUES (:nome_completo, :cpf, :telefone, :usuario_email, :senha, :email_contato, :status_conta, :nivel_acesso)";
        
        $stmt = $pdo->prepare($sql);
        
        // 6. Vincula os dados recolhidos aos parâmetros da Query e executa
        $stmt->execute([
            ':nome_completo' => $nome_completo,
            ':cpf'           => $cpf,
            ':telefone'      => $telefone,
            ':usuario_email' => $usuario_email,
            ':senha'         => $senha_criptografada,
            ':email_contato' => $email_contato,
            ':status_conta'  => $status_conta,
            ':nivel_acesso'  => $nivel_acesso
        ]);

        // 7. Se tudo deu certo, redireciona para a página de SUCESSO TOTAL que criamos!
          header("Location: mensagem_adm.html");
        exit();

    } catch (PDOException $e) {
        // Tratamento de erros caso algo falhe (ex: CPF ou Usuário já cadastrado)
        if ($e->getCode() == 23000) {
            // Código de erro 23000 geralmente aponta para duplicidade em campos UNIQUE
            echo "<script>
                    alert('Erro: O CPF ou o Nome de Usuário digitado já está cadastrado no sistema!');
                    window.history.back();
                  </script>";
        } else {
            // Exibe o erro genérico do banco caso seja outra falha
            echo "Erro ao salvar no banco de dados: " . $e->getMessage();
        }
    }

} else {
    // Se alguém tentar acessar esse arquivo direto pela URL sem passar pelo formulário, manda de volta
    header("Location: index.html");
    exit();
}
?>