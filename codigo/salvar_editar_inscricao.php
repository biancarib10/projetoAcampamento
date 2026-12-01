<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idinscricao = $_POST['idinscricao'];
$idparticipante = $_POST['idparticipante'];
$idacampamento = $_POST['idacampamento'];
$idfuncao = $_POST['idfuncao'];

$sql = "UPDATE inscricao SET idparticipante = ?, idacampamento = ?, idfuncao = ? WHERE idinscricao = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "iiii", $idparticipante, $idacampamento, $idfuncao, $idinscricao);

mysqli_stmt_execute($comando);


// Excluir observações antigas

$sql = "DELETE FROM observacao WHERE inscricao_idinscricao = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idinscricao);

mysqli_stmt_execute($comando);


// Inserir novas observações

$sql = "INSERT INTO observacao (tipo, inscricao_idinscricao) VALUES (?, ?)";

$comando = mysqli_prepare($conexao, $sql);


if (isset($_POST['nenhuma'])) {

    $tipo = "Nenhuma";

    mysqli_stmt_bind_param($comando, "si", $tipo, $idinscricao);

    mysqli_stmt_execute($comando);

} else {

    if (isset($_POST['alergia'])) {

        $tipo = "Alergia a glutem";

        mysqli_stmt_bind_param($comando, "si", $tipo, $idinscricao);

        mysqli_stmt_execute($comando);
    }

    if (isset($_POST['lactose'])) {

        $tipo = "intolerante a lactose";

        mysqli_stmt_bind_param($comando, "si", $tipo, $idinscricao);

        mysqli_stmt_execute($comando);
    }

    if (isset($_POST['remedio'])) {

        $tipo = "remedio de uso continuo";

        mysqli_stmt_bind_param($comando, "si", $tipo, $idinscricao);

        mysqli_stmt_execute($comando);
    }

    if (isset($_POST['seletividade'])) {

        $tipo = "seletividade alimentar";

        mysqli_stmt_bind_param($comando, "si", $tipo, $idinscricao);

        mysqli_stmt_execute($comando);
    }
}

header("Location: listar_inscricao.php");
?>