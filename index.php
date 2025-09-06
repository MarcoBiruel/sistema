<?php
require 'includes/db.php';
require 'includes/email.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $plano_id = $_POST['plano_id'];
    $insta_user = $_POST['instagram_user'];
    $insta_pass = $_POST['instagram_pass'];

    // Criar cliente
    $stmt = $pdo->prepare("INSERT INTO clientes (nome, email, senha, plano_id, instagram_user, instagram_pass) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha, $plano_id, $insta_user, $insta_pass]);
    $cliente_id = $pdo->lastInsertId();

    // Criar fatura de implantação
    $stmt = $pdo->prepare("SELECT * FROM planos WHERE id=?");
    $stmt->execute([$plano_id]);
    $plano = $stmt->fetch();

    if ($plano) {
        $descricao = "Taxa de Implantação - Plano " . $plano['nome'];
        $valor = $plano['custo_implantacao'];
        $vencimento = date("Y-m-d", strtotime("+7 days"));

        $fatura = $pdo->prepare("INSERT INTO faturas (cliente_id, plano_id, descricao, valor, vencimento) VALUES (?, ?, ?, ?, ?)");
        $fatura->execute([$cliente_id, $plano_id, $descricao, $valor, $vencimento]);
    }

    // E-mail para o cliente
    $mensagemCliente = "
    <h2>Bem-vindo, $nome!</h2>
    <p>Sua conta foi criada com sucesso no <strong>Sistema Tem Notícias</strong>.</p>
    <p><strong>Plano:</strong> {$plano['nome']}</p>
    <p><strong>Login:</strong> $email</p>
    <p><strong>Senha:</strong> (a que você definiu)</p>
    <p>Acesse sua área de cliente e comece a criar posts 🚀</p>
    ";
    enviarEmail($email, "Bem-vindo ao Sistema Tem Notícias", $mensagemCliente);

    // E-mail para o admin
    $mensagemAdmin = "
    <h2>Novo Cliente Cadastrado</h2>
    <p><strong>Nome:</strong> $nome</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Plano:</strong> {$plano['nome']}</p>
    ";
    enviarEmail("admin@temnoticias.com", "Novo Cliente no Sistema", $mensagemAdmin);

    header("Location: obrigado.php");
    exit;
}

// Buscar planos
$planos = $pdo->query("SELECT * FROM planos ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Portal de Automação de Posts</title>
</head>
<body>
    <h1>Automatize seus Posts no Instagram</h1>
    <p>Nosso sistema cria posts automaticamente a partir dos dados que você fornece. Você aprova antes de publicar 🚀</p>

    <h2>Planos</h2>
    <div style="display:flex; gap:20px;">
        <?php foreach ($planos as $p): ?>
            <div style="border:1px solid #ccc; padding:15px; width:200px;">
                <h3><?= htmlspecialchars($p['nome']) ?></h3>
                <p><strong>Implantação:</strong> R$ <?= number_format($p['custo_implantacao'], 2, ',', '.') ?></p>
                <p><strong>Mensalidade:</strong> R$ <?= number_format($p['mensalidade'], 2, ',', '.') ?></p>
                <p><strong>Modelos:</strong> até <?= $p['quantidade_modelos'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Cadastro</h2>
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <label>Usuário Instagram:</label><br>
        <input type="text" name="instagram_user"><br><br>

        <label>Senha Instagram:</label><br>
        <input type="text" name="instagram_pass"><br><br>

        <label>Plano:</label><br>
        <select name="plano_id" required>
            <?php foreach ($planos as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Quero Começar</button>
    </form>
</body>
</html>
