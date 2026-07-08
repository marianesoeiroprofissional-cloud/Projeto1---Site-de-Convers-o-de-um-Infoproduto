<?php
// ==========================================================================
// 1. CONEXÃO COM O BANCO DE DADOS E PROCESSAMENTO DE AÇÕES
// ==========================================================================
$host = "localhost";
$dbname = "empresa_db"; // ⚠️ Troque pelo nome do seu banco
$username = "root";             // ⚠️ Troque pelo seu usuário do banco
$password = "";                 // ⚠️ Troque pela sua senha do banco

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Processa as requisições POST (Status, Nível de Acesso ou Edição Completa)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'], $_POST['id_admin'])) {
    $id_admin = intval($_POST['id_admin']);
    $acao = $_POST['acao'];

    if ($acao === 'mudar_nivel' && isset($_POST['novo_nivel'])) {
        $novo_nivel = $_POST['novo_nivel'];
        $stmt = $pdo->prepare("UPDATE administradores SET nivel_acesso = ? WHERE id = ?");
        $stmt->execute([$novo_nivel, $id_admin]);
    } 
    
    if ($acao === 'mudar_status' && isset($_POST['novo_status'])) {
        $novo_status = $_POST['novo_status'];
        $stmt = $pdo->prepare("UPDATE administradores SET status_conta = ? WHERE id = ?");
        $stmt->execute([$novo_status, $id_admin]);
    }

    if ($acao === 'editar_dados') {
        $nome_completo = $_POST['nome_completo'];
        $email_contato = $_POST['email_contato'];
        $usuario_email = $_POST['usuario_email'];
        $telefone = $_POST['telefone'];

        // ⚠️ Nota: Caso sua tabela use 'nome_usuario' ou similar, ajuste os nomes das colunas abaixo:
        $stmt = $pdo->prepare("UPDATE administradores SET nome_completo = ?, usuario_email = ?, email_contato = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$nome_completo, $usuario_email, $email_contato, $telefone, $id_admin]);
    }

    header("Location: gerenciar-admins.php");
    exit;
}

// Busca os admins
$query = $pdo->query("SELECT * FROM administradores ORDER BY nome_completo ASC");
$administradores = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechVision | Gerenciar Administradores</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        /* ==========================================================================
           RESET E BASE DA PÁGINA (Estilo Premium TechVision)
           ========================================================================== */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body.admin-list-body {
            background-color: #0d0d0f;
            color: #ffffff;
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .list-container { width: 100%; max-width: 1200px; display: flex; flex-direction: column; gap: 30px; }

        .list-header {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;
        }
        .list-header h1 { font-size: 1.8rem; font-weight: 900; letter-spacing: -0.5px; }
        .list-header h1 span { color: #ffb400; }

        .btn-add-new {
            background: #ffb400; color: #000000; text-decoration: none; padding: 12px 24px;
            border-radius: 10px; font-weight: 700; font-size: 0.9rem; transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 180, 0, 0.2);
        }
        .btn-add-new:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 180, 0, 0.4); }

        /* GRID DE CARDS */
        .admins-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px; }

        .admin-card {
            background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px; padding: 24px; display: flex; flex-direction: column;
            justify-content: space-between; gap: 20px; transition: all 0.3s ease;
        }
        .admin-card:hover { border-color: rgba(255, 180, 0, 0.3); background: rgba(255, 255, 255, 0.03); transform: translateY(-4px); }

        .admin-profile { display: flex; align-items: center; gap: 15px; }
        .avatar-box {
            width: 55px; height: 55px; background: #141416; border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .admin-info h3 { font-size: 1.1rem; color: #ffffff; font-weight: 700; margin-bottom: 2px; }
        .admin-info p { font-size: 0.85rem; color: #71717a; }

        .card-badges { display: flex; gap: 8px; flex-wrap: wrap; }
        .badge { font-size: 0.75rem; font-weight: 700; padding: 6px 12px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-master { background: rgba(255, 180, 0, 0.1); color: #ffb400; border: 1px solid rgba(255, 180, 0, 0.2); }
        .badge-operador { background: rgba(255, 255, 255, 0.05); color: #a1a1aa; border: 1px solid rgba(255, 255, 255, 0.1); }
        .badge-status { display: inline-flex; align-items: center; gap: 5px; }
        .status-active { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
        .status-inactive { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }

        .admin-meta-data {
            background: #09090b; border: 1px solid rgba(255, 255, 255, 0.02);
            border-radius: 8px; padding: 12px; font-size: 0.8rem; color: #a1a1aa;
            display: flex; flex-direction: column; gap: 4px;
        }
        .admin-meta-data strong { color: #fff; }

        /* LINHA DE BOTÕES DO CARD (Agora com 3 botões divididos perfeitamente) */
        .card-actions-row {
            display: flex; flex-direction: column; gap: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 15px;
        }
        .action-buttons-subgrid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }

        .action-form { width: 100%; }

        .btn-action-trigger {
            width: 100%; padding: 10px; border-radius: 8px; font-size: 0.82rem; font-weight: 700;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: #141416; border: 1px solid rgba(255, 255, 255, 0.05); color: #ffffff; transition: all 0.2s ease;
        }
        .btn-action-trigger:hover { background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 255, 255, 0.15); }

        /* Botão Editar em Destaque */
        .btn-edit-full { background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.1); color: #e4e4e7; }
        .btn-edit-full:hover { background: rgba(255, 255, 255, 0.08); border-color: #ffffff; color: #fff; }

        .btn-toggle-status.to-inactive:hover { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; color: #ef4444; }
        .btn-toggle-status.to-active:hover { background: rgba(16, 185, 129, 0.1); border-color: #10b981; color: #10b981; }
        .btn-toggle-level:hover { background: rgba(255, 180, 0, 0.08); border-color: #ffb400; color: #ffb400; }

        .back-footer { margin-top: 20px; text-align: center; }
        .btn-back { color: #71717a; text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: #ffffff; }

        /* ==========================================================================
           ESTILOS DO MODAL DE EDIÇÃO (Efeito Glassmorphism Suspenso)
           ========================================================================== */
        .edit-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(5, 5, 5, 0.85); backdrop-filter: blur(8px);
            display: none; justify-content: center; align-items: center; z-index: 1000;
            padding: 20px;
        }

        .modal-card-box {
            background: #0d0d0f; border: 1px solid #1f1f23; border-radius: 16px;
            width: 100%; max-width: 500px; padding: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.8);
            position: relative; animation: fadeInModal 0.3s ease;
        }

        @keyframes fadeInModal { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .modal-card-box h2 { font-size: 1.4rem; font-weight: 900; margin-bottom: 20px; color: #ffb400; text-align: center; }
        
        .modal-input-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .modal-input-group label { font-size: 0.82rem; font-weight: 700; color: #a1a1aa; }
        .modal-input-group input {
            width: 100%; height: 48px; padding: 12px 16px; background: #09090b;
            border: 1px solid #1f1f23; border-radius: 8px; color: #fff; font-size: 0.92rem; outline: none; transition: all 0.3s;
        }
        .modal-input-group input:focus { border-color: #ffb400; background: #000; }

        .modal-footer-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 25px; }
        .btn-modal-save { background: #ffb400; color: #000; border: none; font-weight: 700; border-radius: 8px; cursor: pointer; transition: opacity 0.2s; }
        .btn-modal-save:hover { opacity: 0.9; }
        .btn-modal-cancel { background: #141416; border: 1px solid rgba(255,255,255,0.05); color: #fff; padding: 12px; font-weight: 700; border-radius: 8px; cursor: pointer; text-align: center; }
        .btn-modal-cancel:hover { background: rgba(255,255,255,0.05); }

        @media (max-width: 480px) {
            .list-header { flex-direction: column; text-align: center; }
            .btn-add-new { width: 100%; text-align: center; }
            .admins-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-list-body">

    <main class="list-container">
        
        <header class="list-header">
            <div>
                <h1>Administradores <span>Controle</span></h1>
                <p style="color: #71717a; font-size: 0.9rem; margin-top: 4px;">Gerenciamento de permissões e segurança de contas.</p>
            </div>
            <a href="cadastrar-admin.html" class="btn-add-new">➕ Novo Administrador</a>
        </header>

        <div class="admins-grid">

            <?php if (count($administradores) > 0): ?>
                <?php foreach ($administradores as $admin): 
                    $is_master = ($admin['nivel_acesso'] === 'master');
                    $is_ativo = true;
                    if(isset($admin['status_conta']) && $admin['status_conta'] === 'inativo') { $is_ativo = false; }
                ?>
                    <div class="admin-card">
                        <div style="display:flex; flex-direction:column; gap:15px;">
                            <div class="admin-profile">
                                <div class="avatar-box"><?= $is_master ? '👑' : '🛠️'; ?></div>
                                <div class="admin-info">
                                    <h3><?= htmlspecialchars($admin['nome_completo']); ?></h3>
                                    <p><?= htmlspecialchars($admin['usuario_email']); ?></p>
                                </div>
                            </div>

                            <div class="card-badges">
                                <span class="badge <?= $is_master ? 'badge-master' : 'badge-operador'; ?>"><?= $is_master ? '👑 Master' : '🛠️ Operador'; ?></span>
                                <span class="badge badge-status <?= $is_ativo ? 'status-active' : 'status-inactive'; ?>"><?= $is_ativo ? '🟢 Ativo' : '🔴 Inativo'; ?></span>
                            </div>

                            <div class="admin-meta-data">
                                <div><strong>Usuário:</strong> <?= htmlspecialchars($admin['usuario_email'] ?? 'Não definido'); ?></div>
                                <div><strong>Telefone:</strong> <?= htmlspecialchars($admin['telefone'] ?? 'Não informado'); ?></div>
                                <div><strong>CPF:</strong> <?= htmlspecialchars($admin['cpf'] ?? 'Não informado'); ?></div>
                            </div>
                        </div>

                        <div class="card-actions-row">
                            
                            <button type="button" class="btn-action-trigger btn-edit-full" 
                                    onclick="openEditModal(
                                        '<?= $admin['id']; ?>', 
                                        '<?= htmlspecialchars($admin['nome_completo'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($admin['usuario_email'], ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($admin['email_contato'] ?? '', ENT_QUOTES); ?>', 
                                        '<?= htmlspecialchars($admin['telefone'] ?? '', ENT_QUOTES); ?>'
                                    )">
                                ✏️ Editar Dados da Conta
                            </button>

                            <div class="action-buttons-subgrid">
                                <form action="" method="POST" class="action-form">
                                    <input type="hidden" name="id_admin" value="<?= $admin['id']; ?>">
                                    <input type="hidden" name="acao" value="mudar_nivel">
                                    <input type="hidden" name="novo_nivel" value="<?= $is_master ? 'operador' : 'master'; ?>">
                                    <button type="submit" class="btn-action-trigger btn-toggle-level">
                                        🔄 <?= $is_master ? 'Rebaixar' : 'Promover'; ?>
                                    </button>
                                </form>

                                <form action="" method="POST" class="action-form">
                                    <input type="hidden" name="id_admin" value="<?= $admin['id']; ?>">
                                    <input type="hidden" name="acao" value="mudar_status">
                                    <input type="hidden" name="novo_status" value="<?= $is_ativo ? 'inativo' : 'ativo'; ?>">
                                    <button type="submit" class="btn-action-trigger btn-toggle-status <?= $is_ativo ? 'to-inactive' : 'to-active'; ?>">
                                        <?= $is_ativo ? '🚫 Inativar' : '⚡ Ativar'; ?>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #71717a; grid-column: span 3; text-align: center; padding: 40px;">Nenhum administrador encontrado.</p>
            <?php endif; ?>

        </div>

        <footer class="back-footer">
            <a href="painel.html" class="btn-back">← Voltar ao Menu Principal</a>
        </footer>

    </main>

    <div class="edit-modal-overlay" id="editModal">
        <div class="modal-card-box">
            <h2>Editar Informações</h2>
            
            <form action="" method="POST">
                <input type="hidden" id="modal_id_admin" name="id_admin">
                <input type="hidden" name="acao" value="editar_dados">

                <div class="modal-input-group">
                    <label for="modal_nome">Nome Completo</label>
                    <input type="text" id="modal_nome" name="nome_completo" required>
                </div>

                <div class="modal-input-group">
                    <label for="modal_email">E-mail Profissional</label>
                    <input type="email" id="modal_usuario" name="email_contato" required>
                </div>

                <div class="modal-input-group">
                    <label for="modal_usuario">Nome de Usuário</label>
                    <input type="text" id="modal_email" name="usuario_email" required>
                </div>

                <div class="modal-input-group">
                    <label for="modal_telefone">Telefone / WhatsApp</label>
                    <input type="text" id="modal_telefone" name="telefone">
                </div>

                <div class="modal-footer-actions">
                    <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">Cancelar</button>
                    <button type="submit" class="btn-modal-save">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, nome, email, usuario, telefone) {
            document.getElementById('modal_id_admin').value = id;
            document.getElementById('modal_nome').value = nome;
            document.getElementById('modal_email').value = email;
            document.getElementById('modal_usuario').value = usuario;
            document.getElementById('modal_telefone').value = telefone;
            
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Fecha se o administrador clicar na parte escura borrada fora do card
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>

</body>
</html>