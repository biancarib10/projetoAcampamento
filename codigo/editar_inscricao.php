<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idinscricao = $_GET['idinscricao'];

$sql = "SELECT * FROM inscricao WHERE idinscricao = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idinscricao);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$inscricao = mysqli_fetch_array($resultado);

// Buscar as observações da inscrição

$sql = "SELECT * FROM observacao WHERE inscricao_idinscricao = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idinscricao);

mysqli_stmt_execute($comando);

$resultado_observacao = mysqli_stmt_get_result($comando);


$alergia = "";
$lactose = "";
$remedio = "";
$seletividade = "";
$nenhuma = "";

while ($observacao = mysqli_fetch_array($resultado_observacao)) {

    if ($observacao['tipo'] == "Alergia a glutem") {
        $alergia = "checked";
    }

    if ($observacao['tipo'] == "intolerante a lactose") {
        $lactose = "checked";
    }

    if ($observacao['tipo'] == "remedio de uso continuo") {
        $remedio = "checked";
    }

    if ($observacao['tipo'] == "seletividade alimentar") {
        $seletividade = "checked";
    }

    if ($observacao['tipo'] == "Nenhuma") {
        $nenhuma = "checked";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar inscrição</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>

    <h1>Editar inscrição</h1>

    <form action="salvar_editar_inscricao.php" method="post">

        <input type="hidden" name="idinscricao"
        value="<?php echo $inscricao['idinscricao']; ?>">

        Participante: <br>

        <select name="idparticipante">

            <?php

            $sql = "SELECT * FROM participante";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_execute($comando);

            $participantes = mysqli_stmt_get_result($comando);

            while ($participante = mysqli_fetch_array($participantes)) {

                $idparticipante = $participante['idparticipante'];
                $nome = $participante['nome'];

                $selecionado = "";

                if ($idparticipante == $inscricao['idparticipante']) {
                    $selecionado = "selected";
                }

                echo "<option value='$idparticipante' $selecionado>$nome</option>";
            }

            ?>

        </select>

        <br><br>

        Acampamento: <br>

        <select name="idacampamento">

            <?php

            $sql = "SELECT * FROM acampamento";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_execute($comando);

            $acampamentos = mysqli_stmt_get_result($comando);

            while ($acampamento = mysqli_fetch_array($acampamentos)) {

                $idacampamento = $acampamento['idacampamento'];
                $nome = $acampamento['nome'];
                $ano = $acampamento['ano'];

                $selecionado = "";

                if ($idacampamento == $inscricao['idacampamento']) {
                    $selecionado = "selected";
                }

                echo "<option value='$idacampamento' $selecionado>$nome - $ano</option>";
            }

            ?>

        </select>

        <br><br>

        Função: <br>

        <select name="idfuncao">

            <?php

            $sql = "SELECT * FROM funcao";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_execute($comando);

            $funcoes = mysqli_stmt_get_result($comando);

            while ($funcao = mysqli_fetch_array($funcoes)) {

                $idfuncao = $funcao['idfuncao'];
                $tipo = $funcao['tipo'];

                $selecionado = "";

                if ($idfuncao == $inscricao['idfuncao']) {
                    $selecionado = "selected";
                }

                echo "<option value='$idfuncao' $selecionado>$tipo</option>";
            }

            ?>

        </select>

        <br><br>

        Observações: <br><br>

        <input type="checkbox" name="alergia" value="Alergia a glutem" <?php echo $alergia; ?>>
        Alergia a glutem

        <br>

        <input type="checkbox" name="lactose" value="intolerante a lactose" <?php echo $lactose; ?>>
        Intolerante a lactose

        <br>

        <input type="checkbox" name="remedio" value="remedio de uso continuo" <?php echo $remedio; ?>>
        Remédio de uso contínuo

        <br>

        <input type="checkbox" name="seletividade" value="seletividade alimentar" <?php echo $seletividade; ?>>
        Seletividade alimentar

        <br>

        <input type="checkbox" name="nenhuma" value="Nenhuma" <?php echo $nenhuma; ?>>
        Nenhuma

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>

    <a href="listar_inscricao.php">Voltar</a>

</body>
</html>
