<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'progwebbd';

    $mysqli = new mysqli($host, $user, $pass, $db);
    if ($mysqli->connect_error) {
        die("Erro na conexão: " . $mysqli->connect_error);
    }

    $login = isset($_POST['login']) ? trim($_POST['login']) : '';
    $nova   = isset($_POST['nova']) ? $_POST['nova'] : '';
    $conf   = isset($_POST['conf']) ? $_POST['conf'] : '';

    if ($login === '' || $nova === '' || $conf === '') {
        $msg = "Preencha todos os campos.";
    } elseif ($nova !== $conf) {
        $msg = "As senhas não conferem.";
    } else {
        $login_esc = $mysqli->real_escape_string($login);
        $sql = "SELECT idClientes FROM clientes WHERE Login = '$login_esc' LIMIT 1";
        $res = $mysqli->query($sql);
        if (! $res || $res->num_rows !== 1) {
            $msg = "Usuário '" . htmlspecialchars($login) . "' não encontrado.";
        } else {
            $hash = password_hash($nova, PASSWORD_DEFAULT);
            $hash_esc = $mysqli->real_escape_string($hash);
            $sql2 = "UPDATE clientes SET Senha = '$hash_esc' WHERE Login = '$login_esc'";
            if ($mysqli->query($sql2)) {
                $msg = "Senha atualizada com sucesso para o usuário <strong>" . htmlspecialchars($login) . "</strong>.";
            } else {
                $msg = "Erro ao atualizar senha: " . $mysqli->error;
            }
        }
    }

    $mysqli->close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Redefinir senha (local)</title>
<style>body{font-family:Arial;padding:20px} input{padding:6px;margin:6px 0;width:300px} button{padding:6px 10px}</style>
</head>
<body>
    <h2>Redefinir senha (apenas localhost)</h2>
    <p>Informe o <strong>Login</strong> do usuário e a nova senha. Apague este arquivo após o uso.</p>

    <form method="post" action="">
        Login:<br><input name="login" required><br>
        Nova senha:<br><input name="nova" type="password" required><br>
        Confirme nova senha:<br><input name="conf" type="password" required><br><br>
        <button type="submit">Redefinir senha</button>
    </form>

    <?php if (isset($msg)): ?>
        <div style="margin-top:12px;padding:10px;background:#f2f2f2;border:1px solid #ddd;"><?php echo $msg; ?></div>
    <?php endif; ?>

    <hr>
    <small>Remova este arquivo após redefinir a senha.</small>
</body>
</html>
