<?php
require_once 'conexao.php';

// Obter dados da clínica
$clinica = obterDadosClinica();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações da Clínica - Movi Tracker</title>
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
                <a href="logout.php" class="btn">Sair</a>
            </nav>
        </div>
    </header>
    <main>
        <section class="section">
            <div class="container">
                <div class="clinic-card">
                    <h1><?php echo htmlspecialchars($clinica['nome'] ?? 'Movi Tracker'); ?></h1>
                    <p class="subtitle">Especializada em Fisioterapia e Reabilitação Física</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="info-grid">
                    <div class="info-card">
                        <h3>📍 Localização</h3>
                        <p class="highlight"><?php echo htmlspecialchars($clinica['endereco'] ?? 'Rua das Flores, 123 - Centro'); ?></p>
                        <p>Fácil acesso por transporte público e estacionamento disponível.</p>
                    </div>

                    <div class="info-card">
                        <h3>📞 Contato</h3>
                        <p class="highlight"><?php echo htmlspecialchars($clinica['telefone'] ?? '(11) 99999-9999'); ?></p>
                        <p>Atendimento de segunda a sexta, das 7h às 19h.</p>
                    </div>

                    <div class="info-card">
                        <h3>⏰ Horário de Funcionamento</h3>
                        <p class="highlight">Segunda a Sexta: 7h às 19h</p>
                        <p class="highlight">Sábado: 8h às 12h</p>
                        <p>Domingos e feriados: Fechado</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="info-card">
                    <h3>ℹ️ Sobre a Clínica</h3>
                    <p><?php echo htmlspecialchars($clinica['descricao'] ?? 'Nossa clínica oferece tratamentos especializados em fisioterapia, com foco na reabilitação física e melhoria da qualidade de vida dos nossos pacientes. Contamos com profissionais qualificados e equipamentos modernos para garantir o melhor atendimento.'); ?></p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="info-card">
                    <h3>🩺 Nossos Serviços</h3>
                    <div class="services-grid">
                        <div class="service-card">
                            <h4>Fisioterapia Ortopédica</h4>
                            <p>Tratamento de lesões musculoesqueléticas e pós-operatórias</p>
                        </div>
                        <div class="service-card">
                            <h4>Fisioterapia Neurológica</h4>
                            <p>Reabilitação para pacientes com distúrbios neurológicos</p>
                        </div>
                        <div class="service-card">
                            <h4>Fisioterapia Respiratória</h4>
                            <p>Tratamento de problemas respiratórios e pulmonares</p>
                        </div>
                        <div class="service-card">
                            <h4>Pilates Clínico</h4>
                            <p>Exercícios terapêuticos para fortalecimento e alongamento</p>
                        </div>
                        <div class="service-card">
                            <h4>Hidroterapia</h4>
                            <p>Tratamento aquático para reabilitação e relaxamento</p>
                        </div>
                        <div class="service-card">
                            <h4>Acupuntura</h4>
                            <p>Terapia complementar para dor e relaxamento</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="contact-section">
                    <h3>📞 Entre em Contato</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <h4>Telefone</h4>
                            <p><?php echo htmlspecialchars($clinica['telefone'] ?? '(11) 99999-9999'); ?></p>
                        </div>
                        <div class="contact-item">
                            <h4>WhatsApp</h4>
                            <p><?php echo htmlspecialchars($clinica['telefone'] ?? '(11) 99999-9999'); ?></p>
                        </div>
                        <div class="contact-item">
                            <h4>Email</h4>
                            <p>contato@fisiovida.com.br</p>
                        </div>
                        <div class="contact-item">
                            <h4>Endereço</h4>
                            <p><?php echo htmlspecialchars($clinica['endereco'] ?? 'Rua das Flores, 123 - Centro'); ?></p>
                        </div>
                    </div>
                    <div>
                        <a href="index.html" class="btn">Voltar ao Início</a>
                        <a href="logout.php" class="btn btn-secondary">Sair</a>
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
        // Adicionar efeitos visuais
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.info-card, .service-card');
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
