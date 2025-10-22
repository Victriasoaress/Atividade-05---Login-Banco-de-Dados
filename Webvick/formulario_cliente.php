<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>
</head>
<body>
    <h1>Cadastro de Cliente</h1>

    <form action="Cadastro_Cliente.php" method="post">
        <label for="Nome">Nome Completo:</label><br>
        <input type="text" name="Nome" id="Nome" required><br><br>

        <label for="CPF">CPF:</label><br>
        <input type="text" name="CPF" id="CPF" required pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" placeholder="000.000.000-00"><br><br>

        <label for="Login">Login:</label><br>
        <input type="text" name="Login" id="Login" required><br><br>

        <label for="Senha">Senha:</label><br>
        <input type="password" name="Senha" id="Senha" required><br><br>

        <label for="Sigla_dos_Estados">Estado:</label><br>
        <select name="Sigla_dos_Estados" id="Sigla_dos_Estados" required>
            <option value="">Selecione um estado</option>
            <?php
            
            $conn = new mysqli("localhost", "root", "", "progwebbd");
            if ($conn->connect_error) {
                die("Erro na conexão: " . $conn->connect_error);
            }
            $sql = "SELECT sigla, nome FROM estados ORDER BY nome";
            $resultado = $conn->query($sql);
            if ($resultado->num_rows > 0) {
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<option value='" . $linha['sigla'] . "'>" . $linha['nome'] . "</option>";
                }
            } else {
                echo "<option value=''>Nenhum estado disponível</option>";
            }
            $conn->close();
            ?>
        </select><br><br>

        <label for="Sexo">Sexo:</label><br>
        <select name="Sexo" id="Sexo" required>
            <option value="">Selecione</option>
            <option value="M">Masculino</option>
            <option value="F">Feminino</option>
        </select><br><br>

        <label for="Endereco">Endereço:</label><br>
        <input type="text" name="Endereco" id="Endereco" required><br><br>

        <label for="DataNascimento">Data de Nascimento:</label><br>
        <input type="date" name="DataNascimento" id="DataNascimento" required><br><br>

        <label>Interesses:</label><br>
        <label><input type="checkbox" name="Cinema"> Cinema</label><br>
        <label><input type="checkbox" name="Musica"> Música</label><br>
        <label><input type="checkbox" name="Info"> Informática</label><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
