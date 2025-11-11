<?php
// Configuração do banco de dados
$host = "localhost";
$user = "root";
$pass = "";
$db = "guilherme";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Inserir nova mensagem
if (isset($_POST['enviar'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $mensagem = $conn->real_escape_string($_POST['mensagem']);

    if (!empty($nome) && !empty($mensagem)) {
        $sql = "INSERT INTO usuario (nome, email, mensagens) VALUES ('$nome', '$email', '$mensagem')";
        $conn->query($sql);
    }
}

// Buscar mensagens
$result = $conn->query("SELECT * FROM usuario ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mural de Mensagens</title>
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #d10000;
            padding: 20px;
            text-align: center;
            color: white;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background: #1a1a1a;
            padding: 20px;
            border-radius: 8px;
        }
        h2 {
            color: #ff3333;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            margin-bottom: 30px;
        }
        input, textarea {
            margin: 8px 0;
            padding: 10px;
            border: 1px solid #ff3333;
            background: #222;
            color: white;
            border-radius: 5px;
        }
        button {
            background: #d10000;
            border: none;
            padding: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background: #ff3333;
        }
        .mensagem {
            background: #222;
            border-left: 4px solid #d10000;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .mensagem h4 {
            color: #ff5555;
            margin: 0;
        }
        .mensagem p {
            margin: 5px 0 0;
        }
        .avatar {
            display: block;
            margin: 0 auto 20px auto;
            width: 120px;
            border-radius: 50%;
            border: 3px solid #ff3333;
        }
    </style>
</head>
<body>

<header>
    <h1>Mural de Mensagens</h1>
</header>

<div class="container">
    <img src="https://static1.purepeople.com.br/articles/0/39/51/60/@/4511977-novo-visual-de-davi-brito-dividiu-opini-580x0-1.jpg" alt="Avatar" class="avatar">
    <h2>Deixe sua mensagem</h2>
    <form method="post">
        <input type="text" name="nome" placeholder="Seu nome" required>
        <input type="email" name="email" placeholder="Seu e-mail (opcional)">
        <textarea name="mensagem" rows="4" placeholder="Escreva sua mensagem..." required></textarea>
        <button type="submit" name="enviar">Enviar</button>
    </form>

    <h2>Mensagens recentes</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="mensagem">
            <h4><?= htmlspecialchars($row['nome']) ?></h4>
            <p><?= nl2br(htmlspecialchars($row['mensagens'])) ?></p>
            <small style="color:#888;">Email: <?= htmlspecialchars($row['email']) ?></small>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>

