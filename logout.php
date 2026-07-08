<?php
// 1. Inicia a sessão para ter acesso aos dados armazenados
session_start();

// 2. Limpa todas as variáveis salvas na sessão do administrador
$_SESSION = array();

// 3. Destrói o cookie da sessão no navegador do usuário (Garante a limpeza total)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Destrói a sessão ativa no servidor
session_destroy();

// 5. Redireciona o usuário de volta para a tela de login
header("Location: login.php"); // ⚠️ Altere para o nome da sua página de login
exit;
?>