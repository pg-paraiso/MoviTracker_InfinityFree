<?php
session_start();
require_once 'conexao.php';

$erro = '';

if ($_POST) {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if ($email && $senha) {
        $usuario = verificarLogin($email, $senha);
        
        if ($usuario) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];
            $_SESSION['usuario_email'] = $usuario['email'];
            
            // Redirecionar baseado no tipo de usuário
            if ($usuario['tipo'] == 'paciente') {
                header('Location: paciente.php');
            } else {
                header('Location: fisioterapeuta.php');
            }
            exit;
        } else {
            $erro = 'Email ou senha incorretos!';
        }
    } else {
        $erro = 'Por favor, preencha todos os campos!';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Movi Tracker</title>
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
            <p class="subtitle">Faça login em sua conta</p>
        </div>

        <?php if ($erro): ?>
            <div class="erro"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required value="<?php echo $_POST['email'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <button type="submit" class="btn">Entrar</button>
        </form>

        <div class="links">
            <a href="cadastro.php">Não tem conta? Cadastre-se</a>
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
        // Foco automático no primeiro campo
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });
    </script>
</body>
</html>
