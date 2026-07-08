<?php
// ==========================================================================
// 1. PROCESSAMENTO DO LOGIN (PHP) - AJUSTADO CONFORME A TABELA REAL
// ==========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    header('Content-Type: application/json; charset=utf-8');

    $host = "localhost";
    $dbname = "empresa_db"; 
    $username = "root";     
    $password = "";         

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $identificador = isset($_POST['usuario_email']) ? trim($_POST['usuario_email']) : '';
        $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

        if (empty($identificador) || empty($senha)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
            exit;
        }

        // ✅ Busca usando a coluna exata da sua imagem: 'usuario_email'
        $stmt = $pdo->prepare("SELECT * FROM administradores WHERE usuario_email = ? LIMIT 1");
        $stmt->execute([$identificador]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // ✅ Validação usando password_verify para ler a senha criptografada ($2y$10$)
        if ($admin && password_verify($senha, $admin['senha'])) {
            
            // ✅ Checa a coluna 'status_conta' como está na imagem
            if (isset($admin['status_conta']) && $admin['status_conta'] === 'inativo') {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Sua conta administrativa está inativa.']);
                exit;
            }

            // Grava os dados na sessão usando os nomes de coluna certos ('nome_completo' e 'nivel_acesso')
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nome'] = $admin['nome_completo'];
            $_SESSION['admin_nivel'] = $admin['nivel_acesso']; 

            echo json_encode([
                'sucesso' => true,
                'nivel' => $admin['nivel_acesso']
            ]);
            exit;

        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Credenciais inválidas. Verifique os dados.']);
            exit;
        }

    } catch (PDOException $e) {
        echo json_encode([
            'sucesso' => false, 
            'mensagem' => 'Erro no Banco de Dados: ' . $e->getMessage()
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode([
            'sucesso' => false, 
            'mensagem' => 'Erro interno: ' . $e->getMessage()
        ]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVision | Admin Login</title>
    <link rel="stylesheet" href="style_login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        .alert-erro {
            display: none;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body class="admin-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-admin"> Tech<span>Vision</span></div>
                <h1>Login do Administrador</h1>
                <p>Entre com suas credenciais de acesso</p>
            </div>

            <div class="alert-erro" id="caixaErro"></div>

            <form id="formLogin">
                <div class="input-group">
                    <label for="usuario_email">Usuário ou E-mail</label>
                    <input type="text" id="usuario_email" name="usuario_email" placeholder="Digite seu usuário ou e-mail" required autocomplete="off">
                </div>

                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">ACESSAR SISTEMA</button>
            </form>
            
            <div class="login-footer">
                <a href="index.html">← Voltar para o site</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formLogin').addEventListener('submit', function(event) {
            event.preventDefault(); 

            const caixaErro = document.getElementById('caixaErro');
            caixaErro.style.display = 'none'; 

            const dadosFormulario = new FormData(this);

            fetch('login.php', {
                method: 'POST',
                body: dadosFormulario
            })
            .then(resposta => resposta.json()) 
            .then(dados => {
                if (dados.sucesso) {
                    if (dados.nivel === 'master') {
                        window.location.href = 'painel.html';
                    } else if (dados.nivel === 'operador') {
                        window.location.href = 'gerencia_usuarios_operadores.php';
                    }
                } else {
                    caixaErro.textContent = dados.mensagem;
                    caixaErro.style.display = 'block';
                }
            })
            .catch(erro => {
                caixaErro.textContent = "⚠️ Erro de comunicação ou formato inválido do servidor.";
                caixaErro.style.display = 'block';
            });
        });
    </script>
</body>
</html>