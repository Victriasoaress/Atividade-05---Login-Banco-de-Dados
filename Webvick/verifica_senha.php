<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexão
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'progwebbd';

    $mysqli = new mysqli($host, $user, $pass, $db);
    if ($mysqli->connect_error) {
        die("Erro na conexão: " . $mysqli->connect_error);
    }

    $login = isset($_POST['login']) ? $mysqli->real_escape_string($_POST['login']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : ''; 

    if ($login === '' || $senha === '') {
        $msg = "Por favor preencha login e senha.";
    } else {
        $sql = "SELECT Senha FROM clientes WHERE Login = '$login' LIMIT 1";
        $res = $mysqli->query($sql);

        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            $hash = $row['Senha'];

            if (password_verify($senha, $hash)) {
                $msg = "Senha correta para o usuário <strong>" . htmlspecialchars($login) . "</strong>.";
            } else {
                $msg = "Senha incorreta para o usuário <strong>" . htmlspecialchars($login) . "</strong>.";
            }
        } else {
            $msg = "Usuário <strong>" . htmlspecialchars($login) . "</strong> não encontrado.";
        }
    }

    $mysqli->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Verificar Senha</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { margin-bottom: 20px; }
        input { padding: 6px; margin: 4px 0; width: 300px; }
        button { padding: 8px 12px; }
        .msg { padding: 10px; background: #f2f2f2; border: 1px solid #ddd; display: inline-block; }
    </style>
</head>
<body>
    <h2>Testar usuário + senha</h2>
    <p>Digite o login e a senha a testar (funciona com senhas que foram salvas usando <code>password_hash</code>).</p>

    <form method="post" action="">
        <label>Login:<br>
            <input type="text" name="login" required>
        </label><br>
        <label>Senha:<br>
            <input type="password" name="senha" required>
        </label><br><br>
        <button type="submit">Verificar</button>
    </form>

    <?php if (isset($msg)): ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php endif; ?>

    <hr>
    <small>Use apenas em localhost. Remova esse arquivo após os testes.</small>
</body>
</html>
