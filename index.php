<?php

include "includes/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];

    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $nome, $email);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Cadastro concluído com sucesso');</script>";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="cabeçalho">

    <div>
        <h1>Gerenciamento de Tarefas</h1>
    </div>

    <nav>
        <a href="index.php">Cadastro de Usuários</a>
        <a href="cadastro_tarefa.php">Cadastro de Tarefas</a>
        <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
    </nav>

</header>

<main>

    <div>
        <h2>Cadastro de Usuários</h2>
        <br>
    </div>

    <div class="formulario">

        <form action="index.php" method="POST">

            <label for="nome">Nome:</label>
            <br>

            <input type="text" id="nome" name="nome" required>

            <br><br>

            <label for="email">Email:</label>
            <br>

            <input type="email" id="email" name="email" required>

            <br><br>

            <button type="submit" class="botao">Cadastrar</button>

        </form>

    </div>

</main>

</body>

</html>