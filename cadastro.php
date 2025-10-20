<?php
session_start();
require_once 'conexao.php';

$sucesso = '';
$erro = '';

if ($_POST) {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    
    // Validações
    if (empty($nome) || empty($email) || empty($senha) || empty($tipo)) {
        $erro = 'Por favor, preencha todos os campos!';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem!';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Email inválido!';
    } else {
        // Tentar cadastrar usuário
        if (cadastrarUsuario($nome, $email, $senha, $tipo)) {
            $sucesso = 'Cadastro realizado com sucesso! Você pode fazer login agora.';
            // Limpar formulário
            $_POST = array();
        } else {
            $erro = 'Erro ao cadastrar usuário. Email já existe ou erro no servidor.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Movi Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">Movi&nbsp;Tracker</div>
            <nav class="main-nav">
                <a href="index.html#sobre">Sobre nós</a>
                <a href="index.html#equipe">Nossa equipe</a>
                <a href="index.html#servicos">Serviços</a>
                <a href="clinica.php">Clínica</a>
                <a href="login.php" class="btn">Entrar</a>
            </nav>
        </div>
    </header>
    <div class="auth-page">
    <div class="auth-card">
        <a href="index.html" class="back-btn">← Voltar ao início</a>
        
        <div class="auth-header">
            <h1> Movi Tracker</h1>
            <p class="subtitle">Crie sua conta</p>
        </div>

        <?php if ($sucesso): ?>
            <div class="sucesso"><?php echo $sucesso; ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="erro"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" required value="<?php echo $_POST['nome'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required value="<?php echo $_POST['email'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label for="tipo">Tipo de Usuário:</label>
                <select id="tipo" name="tipo" required>
                    <option value="">Selecione...</option>
                    <option value="paciente" <?php echo ($_POST['tipo'] ?? '') == 'paciente' ? 'selected' : ''; ?>>Paciente</option>
                    <option value="fisioterapeuta" <?php echo ($_POST['tipo'] ?? '') == 'fisioterapeuta' ? 'selected' : ''; ?>>Fisioterapeuta</option>
                </select>
                <div class="tipo-info">
                    <strong>Paciente:</strong> Acesse exercícios, acompanhe seu tratamento<br>
                    <strong>Fisioterapeuta:</strong> Gerencie pacientes e crie planos de tratamento
                </div>
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required minlength="6">
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar Senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" required minlength="6">
            </div>

            <button type="submit" class="btn">Cadastrar</button>
        </form>

        <div class="links">
            <a href="login.php">Já tem conta? Faça login</a>
        </div>
    </div>
    </div>

    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <div class="brand">Movi&nbsp;Tracker</div>
                <p class="mt-2">Cuidando do seu movimento com ciência e acolhimento.</p>
            </div>
            <div>
                <h4>Contato</h4>
                <p>contato@movitracker.com.br</p>
                <p>(11) 99999-9999</p>
            </div>
            <div>
                <h4>Links</h4>
                <p><a href="clinica.php">Nossa Clínica</a></p>
                <p><a href="login.php">Entrar</a></p>
                <p><a href="cadastro.php">Criar conta</a></p>
            </div>
            <div>
                <h4>Redes</h4>
                <p><a href="#">Instagram</a></p>
                <p><a href="#">Facebook</a></p>
                <p><a href="#">LinkedIn</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Validação em tempo real da confirmação de senha
        document.getElementById('confirmar_senha').addEventListener('input', function() {
            const senha = document.getElementById('senha').value;
            const confirmarSenha = this.value;
            
            if (confirmarSenha && senha !== confirmarSenha) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#e1e5e9';
            }
        });

        // Foco automático no primeiro campo
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('nome').focus();
        });
    </script>
</body>
</html>
