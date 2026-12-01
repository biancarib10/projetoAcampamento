<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idparticipante = $_POST['idparticipante'];
$idacampamento = $_POST['idacampamento'];
$idfuncao = $_POST['idfuncao'];

$observacao = $_POST['observacao'] ?? array();

$sql = "INSERT INTO inscricao 
        (idparticipante, idacampamento, idfuncao) 
        VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "iii",
    $idparticipante,
    $idacampamento,
    $idfuncao
);

mysqli_stmt_execute($comando);

$idinscricao = mysqli_insert_id($conexao);


// Gravar observações

foreach ($observacao as $tipo) {

    $sql = "INSERT INTO observacao 
            (tipo, inscricao_idinscricao)
            VALUES (?, ?)";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $comando,
        "si",
        $tipo,
        $idinscricao
    );

    mysqli_stmt_execute($comando);
}

header("Location: listar_inscricao.php");
exit();

?>