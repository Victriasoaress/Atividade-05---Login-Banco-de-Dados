<?php
session_start();

$host = 'localhost';
$usuario_bd = 'root'; 
$senha_bd = '';       
$nome_bd = 'progwebbd';

$conexao = new mysqli($host, $usuario_bd, $senha_bd, $nome_bd);

if ($conexao->connect_error) {
    die("Falha na conexão com o Banco de Dados: " . $conexao->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $username_seguro = $conexao->real_escape_string($username);

    $sql = "SELECT Nome, Login, Senha FROM clientes WHERE Login = '$username_seguro'";
    $resultado = $conexao->query($sql);

    if ($resultado->num_rows == 1) {
        $cliente = $resultado->fetch_assoc();
        
        if (password_verify($password, $cliente['Senha'])) {
            $_SESSION['autenticado'] = true;
            $_SESSION['username'] = $cliente['Login']; 
            
            header('Location: vickhome.php');
            exit();
        } else {
            $_SESSION['erro_login'] = "Senha incorreta.";
            header('Location: loginvick.php');
            exit();
        }
    } else {
        $_SESSION['erro_login'] = "Usuário não encontrado.";
        header('Location: loginvick.php');
        exit();
    }
} else {
    header('Location: loginvick.php');
    exit();
}

$conexao->close();
?>