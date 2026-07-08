<?php
// ==========================================================================
// 1. CONEXÃO COM O BANCO DE DADOS E PROCESSAMENTO DE EDIÇÃO
// ==========================================================================
$host = "localhost";
$dbname = "empresa_db"; // ✅ Nome do banco atualizado
$username = "root";     
$password = "";         

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Processa a edição dos dados vindo do Modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'], $_POST['id_usuario'])) {
    $id_usuario = intval($_POST['id_usuario']);
    $acao = $_POST['acao'];

    if ($acao === 'editar_usuario') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $numero = $_POST['numero']; // ✅ Atualizado para 'numero'
        $assunto = $_POST['assunto'];
        $mensagem = $_POST['mensagem'];

        // ✅ Query atualizada perfeitamente para a tabela 'mensagens' e seus campos corretos
        $stmt = $pdo->prepare("UPDATE mensagens SET nome = ?, email = ?, numero = ?, assunto = ?, mensagem = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $numero, $assunto, $mensagem, $id_usuario]);
    }

    header("Location: gerencia_usuarios.php");
    exit;
}

// ✅ Busca todos os registros da tabela 'mensagens' trazendo os mais recentes primeiro
$query = $pdo->query("SELECT * FROM mensagens ORDER BY id DESC");
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVision | Gerenciar Mensagens</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        /* ==========================================================================
           ESTILIZAÇÃO PREMIUM (Identidade TechVision)
           ========================================================================== */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body.user-list-body {
            background-color: #0d0d0f;
            color: #ffffff;
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .list-container { width: 100%; max-width: 1200px; display: flex; flex-direction: column; gap: 30px; }

        /* HEADER */
        .list-header {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;
        }
        .list-header h1 { font-size: 1.8rem; font-weight: 900; letter-spacing: -0.5px; }
        .list-header h1 span { color: #ffb400; }

        /* GRID DE CARDS */
        .users-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px; }

        /* CARD INDIVIDUAL */
        .user-card {
            background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px; padding: 24px; display: flex; flex-direction: column;
            justify-content: space-between; gap: 20px; transition: all 0.3s ease;
        }
        .user-card:hover { border-color: rgba(255, 255, 255, 0.15); background: rgba(255, 255, 255, 0.03); transform: translateY(-4px); }

        /* PERFIL */
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar-box {
            width: 55px; height: 55px; background: #141416; border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
        }
        .user-info h3 { font-size: 1.1rem; color: #ffffff; font-weight: 700; margin-bottom: 2px; }
        .user-info p { font-size: 0.85rem; color: #71717a; word-break: break-all; }

        /* CONTEÚDO DO CARD */
        .user-meta-data {
            background: #09090b; border: 1px solid rgba(255, 255, 255, 0.02);
            border-radius: 8px; padding: 14px; font-size: 0.85rem; color: #a1a1aa;
            display: flex; flex-direction: column; gap: 8px;
        }
        .user-meta-data strong { color: #fff; }
        .message-box {
            background: rgba(255, 255, 255, 0.01); border-left: 2px solid #ffb400;
            padding: 6px 10px; margin-top: 4px; font-style: italic; color: #d4d4d8;
        }

        /* LINHA DE AÇÃO */
        .card-actions-row { border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 15px; }

        .btn-edit-user {
            width: 100%; padding: 12px; border-radius: 8px; font-size: 0.85rem; font-weight: 700;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-edit-user:hover { background: rgba(255, 255, 255, 0.08); border-color: #ffffff; }

        .btn-back-nav {
            color: #71717a; text-decoration: none; font-size: 0.9rem; transition: color 0.2s;
            border: 1px solid rgba(255,255,255,0.05); padding: 10px 20px; border-radius: 8px; background: #141416;
        }
        .btn-back-nav:hover { color: #ffffff; border-color: rgba(255,255,255,0.15); }

        /* ==========================================================================
           MODAL DE EDIÇÃO FLUTUANTE
           ========================================================================== */
        .edit-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(5, 5, 5, 0.85); backdrop-filter: blur(8px);
            display: none; justify-content: center; align-items: center; z-index: 1000; padding: 20px;
        }

        .modal-card-box {
            background: #0d0d0f; border: 1px solid #1f1f23; border-radius: 16px;
            width: 100%; max-width: 550px; padding: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.8);
            position: relative; animation: fadeInModal 0.3s ease;
        }

        @keyframes fadeInModal { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .modal-card-box h2 { font-size: 1.4rem; font-weight: 900; margin-bottom: 20px; color: #ffb400; text-align: center; }
        
        .modal-input-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
        .modal-input-group label { font-size: 0.82rem; font-weight: 700; color: #a1a1aa; }
        .modal-input-group input, .modal-input-group textarea {
            width: 100%; padding: 12px 16px; background: #09090b;
            border: 1px solid #1f1f23; border-radius: 8px; color: #fff; font-size: 0.92rem; outline: none; transition: all 0.3s;
        }
        .modal-input-group input:focus, .modal-input-group textarea:focus { border-color: #ffb400; background: #000; }
        .modal-input-group textarea { height: 90px; resize: none; font-size: 0.88rem; }

        .modal-footer-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 25px; }
        .btn-modal-save { background: #ffb400; color: #000; border: none; font-weight: 700; border-radius: 8px; cursor: pointer; transition: opacity 0.2s; }
        .btn-modal-save:hover { opacity: 0.9; }
        .btn-modal-cancel { background: #141416; border: 1px solid rgba(255,255,255,0.05); color: #fff; padding: 12px; font-weight: 700; border-radius: 8px; cursor: pointer; text-align: center; }
        .btn-modal-cancel:hover { background: rgba(255,255,255,0.05); }

        @media (max-width: 480px) {
            .list-header { text-align: center; justify-content: center; flex-direction: column; }
            .btn-back-nav { width: 100%; text-align: center; }
            .users-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="user-list-body">

    <main class="list-container">
        
        <header class="list-header">
            <div>
                <h1>Lista de Mensagens <span>Painel</span></h1>
                <p style="color: #71717a; font-size: 0.9rem; margin-top: 4px;">Gerencie as informações dos leads e mensagens recebidas.</p>
            </div>
            <a href="javascript:history.back()" class="btn-back-nav">← Voltar</a>
        </header>

        <div class="users-grid">

            <?php if (count($usuarios) > 0): ?>
                <?php foreach ($usuarios as $user): ?>
                    <div class="user-card">
                        <div style="display:flex; flex-direction:column; gap:15px;">
                            
                            <div class="user-profile">
                                <div class="avatar-box">✉️</div>
                                <div class="user-info">
                                    <h3><?= htmlspecialchars($user['nome']); ?></h3>
                                    <p><?= htmlspecialchars($user['email']); ?></p>
                                </div>
                            </div>

                            <div class="user-meta-data">
                                <div><strong>Número:</strong> <?= htmlspecialchars($user['numero'] ?? 'Não informado'); ?></div>
                                <div><strong>Assunto:</strong> <?= htmlspecialchars($user['assunto'] ?? 'Sem assunto'); ?></div>
                                <div>
                                    <strong>Mensagem:</strong>
                                    <div class="message-box">
                                        "<?= htmlspecialchars($user['mensagem'] ?? 'Nenhuma mensagem deixada.'); ?>"
                                    </div>
                                </div>
                                <?php if(!empty($user['data_envio'])): ?>
                                    <div style="margin-top: 5px; font-size: 0.78rem; color: #71717a;">
                                        🗓️ <strong>Enviado em:</strong> <?= date('d/m/Y H:i', strtotime($user['data_envio'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>

                        <div class="card-actions-row">
                            <button type="button" class="btn-edit-user" 
                                    onclick="openEditUserModal(
                                        '<?= $user['id']; ?>', 
                                        '<?= htmlspecialchars($user['nome'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($user['email'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($user['numero'] ?? '', ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($user['assunto'] ?? '', ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($user['mensagem'] ?? '', ENT_QUOTES); ?>'
                                    )">
                                ✏️ Editar Informações do Lead
                            </button>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #71717a; grid-column: span 3; text-align: center; padding: 40px;">Nenhuma mensagem encontrada no banco de dados.</p>
            <?php endif; ?>

        </div>

    </main>

    <div class="edit-modal-overlay" id="editUserModal">
        <div class="modal-card-box">
            <h2>Editar Informações do Lead</h2>
            
            <form action="" method="POST">
                <input type="hidden" id="modal_id_usuario" name="id_usuario">
                <input type="hidden" name="acao" value="editar_usuario">

                <div class="modal-input-group">
                    <label for="modal_nome">Nome Completo</label>
                    <input type="text" id="modal_nome" name="nome" required>
                </div>

                <div class="modal-input-group">
                    <label for="modal_email">E-mail</label>
                    <input type="email" id="modal_email" name="email" required>
                </div>

                <div class="modal-input-group">
                    <label for="modal_numero">Número / Celular</label>
                    <input type="text" id="modal_numero" name="numero">
                </div>

                <div class="modal-input-group">
                    <label for="modal_assunto">Assunto</label>
                    <input type="text" id="modal_assunto" name="assunto">
                </div>

                <div class="modal-input-group">
                    <label for="modal_mensagem">Mensagem Recebida</label>
                    <textarea id="modal_mensagem" name="mensagem"></textarea>
                </div>

                <div class="modal-footer-actions">
                    <button type="button" class="btn-modal-cancel" onclick="closeEditUserModal()">Cancelar</button>
                    <button type="submit" class="btn-modal-save">Salvar Modificações</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditUserModal(id, nome, email, numero, assunto, mensagem) {
            document.getElementById('modal_id_usuario').value = id;
            document.getElementById('modal_nome').value = nome;
            document.getElementById('modal_email').value = email;
            document.getElementById('modal_numero').value = numero;
            document.getElementById('modal_assunto').value = assunto;
            document.getElementById('modal_mensagem').value = mensagem;
            
            document.getElementById('editUserModal').style.display = 'flex';
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editUserModal');
            if (event.target == modal) {
                closeEditUserModal();
            }
        }
    </script>

</body>
</html>