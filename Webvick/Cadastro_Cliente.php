<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="Exercício - Cadastro de Cliente.css">
</head>

<body>

<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formulario_cliente.php");
    exit();
}

$Conexao = mysqli_connect("localhost", "root", "", "ProgWebBD")
    or die("Não foi possível conectar: " . mysqli_connect_error());

$Nome = mysqli_real_escape_string($Conexao, $_POST['Nome'] ?? '');
$CPF = mysqli_real_escape_string($Conexao, $_POST['CPF'] ?? '');
$Login = mysqli_real_escape_string($Conexao, $_POST['Login'] ?? '');
$Senha = isset($_POST['Senha']) ? password_hash($_POST['Senha'], PASSWORD_DEFAULT) : '';
$Estado = mysqli_real_escape_string($Conexao, $_POST['Sigla_dos_Estados'] ?? '');
$Sexo = mysqli_real_escape_string($Conexao, $_POST['Sexo'] ?? '');
$Endereco = mysqli_real_escape_string($Conexao, $_POST['Endereco'] ?? '');
$DataNascimento = mysqli_real_escape_string($Conexao, $_POST['DataNascimento'] ?? '');

$Cinema = isset($_POST['Cinema']) ? 1 : 0;
$Musica = isset($_POST['Musica']) ? 1 : 0;
$Info = isset($_POST['Info']) ? 1 : 0;

if (empty($Nome) || empty($CPF) || empty($Login) || empty($Senha) || empty($Estado) || empty($Sexo) || empty($Endereco) || empty($DataNascimento)) {
    echo "<div class='Formulario'><h2>Erro: Preencha todos os campos obrigatórios.</h2></div>";
    exit();
}

$SQL = "INSERT INTO clientes 
        (Nome, CPF, Login, Senha, Sigla_dos_Estados, Sexo, Endereco, DataNascimento, Cinema, Musica, Info) 
        VALUES 
        ('$Nome', '$CPF', '$Login', '$Senha', '$Estado', '$Sexo', '$Endereco', '$DataNascimento', $Cinema, $Musica, $Info)";

if (mysqli_query($Conexao, $SQL)) {
    echo "<div class='Formulario'><h2>Cadastro realizado com sucesso!</h2></div>";
} else {
    echo "<div class='Formulario'><h2>Erro ao cadastrar: " . mysqli_error($Conexao) . "</h2></div>";
}

mysqli_close($Conexao);
?>

</body>
</html>
