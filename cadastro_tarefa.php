<?php

include "includes/database.php";

$usuarios = mysqli_query($conexao, "SELECT * FROM usuarios");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefas</title>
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

        <h2>Cadastro de Tarefas</h2>

        <div class="formulario">

            <form action="cadastro_tarefa.php" method="POST">

                <label for="descricao">Descrição:</label>
                <br>
                <input type="text" id="descricao" name="descricao" required>

                <br>
                <br>

                <label for="setor">Setor:</label>
                <br>
                <input type="text" id="setor" name="setor" required>

                <br>
                <br>

                <label for="id_usuario">Usuário:</label>
                <br>

                <select id="id_usuario" name="id_usuario" required>

                    <option value="">Selecione um usuário</option>

                    <?php while ($usuario = mysqli_fetch_assoc($usuarios)) { ?>

                        <option value="<?php echo $usuario["id"]; ?>">
                            <?php echo $usuario["nome"]; ?>
                        </option>

                    <?php } ?>

                </select>

                <br>
                <br>

                <label for="prioridade">Prioridade:</label>
                <br>

                <select id="prioridade" name="prioridade" required>

                    <option value="">Selecione uma prioridade</option>
                    <option value="baixa">Baixa</option>
                    <option value="media">Média</option>
                    <option value="alta">Alta</option>

                </select>

                <br>
                <br>

                <button type="submit" class="botao">Cadastrar</button>

            </form>

        </div>

    </main>

</body>

</html>