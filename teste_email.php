<?php
require 'includes/email.php';

if (enviarEmail("SEU_EMAIL_PESSOAL@gmail.com", "Teste SMTP com Config", "<h1>Funcionou!</h1><p>Teste usando config-email.php 🚀</p>")) {
    echo "✅ E-mail enviado com sucesso!";
} else {
    echo "❌ Falha ao enviar e-mail (veja o log de erros no servidor).";
}
