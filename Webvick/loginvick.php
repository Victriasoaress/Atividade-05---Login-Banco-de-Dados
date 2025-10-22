<?php
session_start();

if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
    header('Location: vickhome.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <h1>Acessar o Sistema</h1>
        
        <?php 
        if (isset($_SESSION['erro_login'])) {
            echo "<p style='color: red;'>" . $_SESSION['erro_login'] . "</p>";
            unset($_SESSION['erro_login']);
        }
        ?>

        <form method="POST" action="vickalidar.php">
            <label>Usuário:</label>
            <input type="text" name="username" required><br>
            <label>Senha:</label>
            <input type="password" name="password" required><br>
            <button type="submit">Entrar</button>
        </form>
    </body>
</html>