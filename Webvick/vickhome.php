<?php
session_start();

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
	header('Location: loginvick.php');
	exit;
}

$host = 'localhost';
$usuario_bd = 'root'; 
$senha_bd = '';       
$nome_bd = 'progwebbd';

$conexao = new mysqli($host, $usuario_bd, $senha_bd, $nome_bd);

if ($conexao->connect_error) {
    die("Falha na conexão com o Banco de Dados: " . $conexao->connect_error);
}

$login_autenticado = $conexao->real_escape_string($_SESSION['username']);

$sql = "SELECT Nome, CPF, Endereco, Sigla_dos_Estados, DataNascimento, Sexo, Cinema, Musica, Info FROM clientes WHERE Login = '$login_autenticado'";
$resultado = $conexao->query($sql);

$cliente = null;
if ($resultado->num_rows > 0) {
    $cliente = $resultado->fetch_assoc();
}

$conexao->close();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Página Inicial Restrita</title>
        <style>
            table { border-collapse: collapse; width: 50%; margin-top: 20px; }
            th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
        </style>
    </head>
    <body>
        <h1>Bem-vindo, <?php echo $cliente['Nome'] ?? $_SESSION['username']; ?>!</h1>
        <p>Seus dados de cadastro estão abaixo:</p>
        
        <?php if ($cliente): ?>
            
            <table>
                <tr><th>Campo</th><th>Valor</th></tr>
                <tr><td>Login</td><td><?php echo $login_autenticado; ?></td></tr>
                <tr><td>Nome Completo</td><td><?php echo $cliente['Nome']; ?></td></tr>
                <tr><td>CPF</td><td><?php echo $cliente['CPF']; ?></td></tr>
                <tr><td>Endereço</td><td><?php echo $cliente['Endereco']; ?></td></tr>
                <tr><td>Estado (Sigla)</td><td><?php echo $cliente['Sigla_dos_Estados']; ?></td></tr>
                <tr><td>Data de Nascimento</td><td><?php echo date('d/m/Y', strtotime($cliente['DataNascimento'])); ?></td></tr>
                <tr><td>Sexo</td><td><?php echo $cliente['Sexo'] === 'M' ? 'Masculino' : 'Feminino'; ?></td></tr>
                <tr><td>Interesses</td><td>
                    <?php 
                        $interesses = [];
                        if ($cliente['Cinema'] == 1) $interesses[] = 'Cinema';
                        if ($cliente['Musica'] == 1) $interesses[] = 'Música';
                        if ($cliente['Info'] == 1) $interesses[] = 'Informática';
                        echo empty($interesses) ? 'Nenhum' : implode(', ', $interesses);
                    ?>
                </td></tr>
            </table>

        <?php else: ?>
            <p style="color: red;">Erro: Dados do cliente não encontrados no banco de dados.</p>
        <?php endif; ?>

        <p><a href="logoutvick.php">Sair (Logout)</a></p>
    </body>
</html>