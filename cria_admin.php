<?php
require 'includes/db.php';

$nome  = "Administrador Master";
$email = "admin@sistema.com";
$senha = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO administradores (nome, email, senha) VALUES (?, ?, ?)");
$stmt->execute([$nome, $email, $senha]);

echo "Admin criado com sucesso: $email / admin123";
