<?php
session_start();
require_once 'conexao.php';

// Verificar se o usuário está logado e é fisioterapeuta
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'fisioterapeuta') {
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
    <title>Área do Fisioterapeuta - Movi Tracker</title>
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
                <span>Dr(a). <?php echo htmlspecialchars($usuario_nome); ?></span>
                <a href="logout.php" class="btn">Sair</a>
            </div>
        </div>
    </header>

    <main>
        <section class="section">
            <div class="container">
                <div class="welcome-card">
                    <h1>Área do Fisioterapeuta</h1>
                    <p>Gerencie seus pacientes e crie planos de tratamento eficazes</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Pacientes Ativos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">8</div>
                        <div class="stat-label">Consultas Hoje</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">24</div>
                        <div class="stat-label">Exercícios Prescritos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Taxa de Sucesso</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="dashboard-grid">
                    <div class="card">
                        <h3>👥 Meus Pacientes</h3>
                        <p>Gerencie a lista de pacientes, visualize prontuários e acompanhe o progresso de cada um.</p>
                        <a href="#" class="btn">Gerenciar Pacientes</a>
                    </div>
                    <div class="card">
                        <h3>📋 Planos de Tratamento</h3>
                        <p>Crie e personalize planos de tratamento específicos para cada paciente.</p>
                        <a href="#" class="btn btn-success">Criar Plano</a>
                    </div>
                    <div class="card">
                        <h3>🏃‍♂️ Exercícios</h3>
                        <p>Biblioteca de exercícios e prescrições personalizadas para seus pacientes.</p>
                        <a href="#" class="btn btn-warning">Biblioteca</a>
                    </div>
                    <div class="card">
                        <h3>📊 Relatórios</h3>
                        <p>Gere relatórios detalhados sobre o progresso e evolução dos tratamentos.</p>
                        <a href="#" class="btn btn-secondary">Gerar Relatórios</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="quick-actions">
                    <h3>⚡ Ações Rápidas</h3>
                    <div class="action-buttons">
                        <a href="#" class="btn">Nova Consulta</a>
                        <a href="#" class="btn btn-success">Adicionar Paciente</a>
                        <a href="#" class="btn btn-warning">Prescrever Exercícios</a>
                        <a href="#" class="btn btn-secondary">Agenda</a>
                        <a href="clinica.php" class="btn btn-secondary">Informações da Clínica</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="patient-list">
                    <h3>👥 Pacientes Recentes</h3>
                    <div class="patient-item">
                        <div class="patient-info">
                            <h4>João Silva</h4>
                            <p>Última consulta: 15/01/2024</p>
                        </div>
                        <div class="patient-status status-active">Ativo</div>
                    </div>
                    <div class="patient-item">
                        <div class="patient-info">
                            <h4>Maria Santos</h4>
                            <p>Última consulta: 14/01/2024</p>
                        </div>
                        <div class="patient-status status-pending">Aguardando</div>
                    </div>
                    <div class="patient-item">
                        <div class="patient-info">
                            <h4>Pedro Costa</h4>
                            <p>Última consulta: 13/01/2024</p>
                        </div>
                        <div class="patient-status status-active">Ativo</div>
                    </div>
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
            const cards = document.querySelectorAll('.card, .stat-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Simular contadores animados
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const finalValue = stat.textContent;
                const isPercentage = finalValue.includes('%');
                const numericValue = parseInt(finalValue.replace(/\D/g, ''));
                
                let currentValue = 0;
                const increment = numericValue / 30;
                
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= numericValue) {
                        currentValue = numericValue;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.floor(currentValue) + (isPercentage ? '%' : '');
                }, 50);
            });
        });
    </script>
</body>
</html>
