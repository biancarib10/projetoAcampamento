<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Participantes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Lista dos Participantes</h2>

    <table border="1">

        <tr>
            <td>N° do Participante</td>
            <td>Foto</td>
            <td>Nome</td>
            <td>Data de nascimento</td>
            <td>Telefone</td>
            <td>Editar</td>
        </tr>

        <?php

        $sql = "SELECT * FROM participante";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_execute($comando);

        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idparticipante = $linha['idparticipante'];
            $foto = $linha['foto'];
            $nome = $linha['nome'];
            $data_nascimento = $linha['data_nascimento'];
            $telefone = $linha['telefone'];

            echo "<tr>";

                echo "<td>$idparticipante</td>";

                echo "<td><img src='foto_participante/$foto' width='100'></td>";

                echo "<td>$nome</td>";

                echo "<td>$data_nascimento</td>";

                echo "<td>$telefone</td>";

                echo "<td><a href='editar_participante.php?idparticipante=$idparticipante'>Editar</a></td>";

            echo "</tr>";
        }

        ?>

    </table>

    <br>

    <a href="form_participante.php">Cadastrar participante</a>

    <br><br>

    <a href="index.php">Voltar</a>

</body>
</html>
