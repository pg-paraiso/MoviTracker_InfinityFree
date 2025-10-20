<?php
session_start();
require_once 'conexao.php';

// Verificar se o usuário está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'paciente') {
    header('Location: login.php');
    exit;
}

$usuario_nome = $_SESSION['usuario_nome'];
$usuario_email = $_SESSION['usuario_email'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Paciente - Movi Tracker</title>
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
            </nav>
            <div class="user-info">
                <span>Olá, <?php echo htmlspecialchars($usuario_nome); ?>!</span>
                <a href="logout.php" class="btn">Sair</a>
            </div>
        </div>
    </header>
    
    <main>
        <section class="section">
            <div class="container">
                <div class="welcome-card">
                    <h1>Bem-vindo à sua área!</h1>
                    <p>Gerencie seu tratamento e acompanhe seu progresso</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="dashboard-grid">
                    <div class="card">
                        <h3>📋 Meu Tratamento</h3>
                        <p>Visualize seu plano de tratamento atual, exercícios prescritos e próximas sessões.</p>
                        <div class="status-indicator status-active">Tratamento Ativo</div>
                        <br><br>
                        <a href="#" class="btn">Ver Detalhes</a>
                    </div>

                    <div class="card">
                        <h3>🏃‍♂️ Exercícios</h3>
                        <p>Acesse os exercícios recomendados pelo seu fisioterapeuta e acompanhe sua evolução.</p>
                        <div class="status-indicator status-pending">3 Exercícios Pendentes</div>
                        <br><br>
                        <a href="#" class="btn">Iniciar Exercícios</a>
                    </div>

                    <div class="card">
                        <h3>📊 Progresso</h3>
                        <p>Monitore seu progresso através de gráficos e relatórios detalhados.</p>
                        <div class="status-indicator status-active">Bom Progresso</div>
                        <br><br>
                        <a href="#" class="btn">Ver Relatórios</a>
                    </div>

                    <div class="card">
                        <h3>👨‍⚕️ Meu Fisioterapeuta</h3>
                        <p>Entre em contato com seu fisioterapeuta e agende consultas.</p>
                        <div class="status-indicator status-active">Dr. Maria Santos</div>
                        <br><br>
                        <a href="#" class="btn">Contatar</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="quick-actions">
                    <h3>⚡ Ações Rápidas</h3>
                    <div class="action-buttons">
                        <a href="#" class="btn">Agendar Consulta</a>
                        <a href="#" class="btn btn-secondary">Baixar Relatório</a>
                        <a href="#" class="btn btn-secondary">Alterar Dados</a>
                        <a href="clinica.php" class="btn btn-secondary">Informações da Clínica</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="card">
                    <h3>📅 Próximas Atividades</h3>
                    <p><strong>Hoje:</strong> Exercícios de alongamento (15 min)</p>
                    <p><strong>Amanhã:</strong> Sessão de fisioterapia - 14:00</p>
                    <p><strong>Próxima semana:</strong> Avaliação de progresso</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <div class="brand"><div class="logo-mark"></div> Movi&nbsp;Tracker</div>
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
        // Adicionar interatividade simples
        document.addEventListener('DOMContentLoaded', function() {
            // Animar cards ao carregar
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
