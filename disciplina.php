<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $codigo = $_POST["codigo"];
    $cargaHoraria = $_POST["cargaHoraria"];

    if (!file_exists("disciplinas.txt")) {

        $arquivo = fopen("disciplinas.txt", "w");

        fwrite($arquivo, "nome;codigo;cargaHoraria\n");

        fclose($arquivo);
    }

    $arquivo = fopen("disciplinas.txt", "a");

    $dados = $nome . ";" . $codigo . ";" . $cargaHoraria . "\n";

    fwrite($arquivo, $dados);

    fclose($arquivo);

    $mensagem = "Disciplina cadastrada com sucesso!";
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Disciplina</title>

    <link rel="stylesheet" href="estilo.css">

</head>

<body>

    <div class="container">

        <h1>Cadastro de Disciplina</h1>

        <p>Digite os dados da disciplina:</p>

        <form method="POST">

            <label>Nome:</label>
            <input type="text" name="nome" required>

            <label>Código:</label>
            <input type="text" name="codigo" required>

            <label>Carga Horária:</label>
            <input type="number" name="cargaHoraria" required>

            <button type="submit">Cadastrar</button>

        </form>

        <?php

        if (isset($mensagem)) {
            echo "<p class='mensagem'>$mensagem</p>";
        }

        ?>

    </div>

</body>

</html>