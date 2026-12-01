<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idparticipante = $_POST['idparticipante'];
$nome = $_POST['nome'];
$data_nascimento = $_POST['data_nascimento'];
$telefone = $_POST['telefone'];

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$sql = "SELECT foto FROM participante WHERE idparticipante = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $idparticipante);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$participante = mysqli_fetch_array($resultado);

$novo_nome = $participante['foto'];

if ($nome_arquivo != "") {

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $nome_foto = uniqid() . "." . $extensao;

    $caminho_destino = "foto_participante/" . $nome_foto;

    if (move_uploaded_file($caminho_temporario, $caminho_destino)) {
        $novo_nome = $nome_foto;
    }
}

$sql = "UPDATE participante SET nome = ?, data_nascimento = ?, telefone = ?, foto = ? WHERE idparticipante = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssssi", $nome, $data_nascimento, $telefone, $novo_nome, $idparticipante);

mysqli_stmt_execute($comando);

header("Location: listar_participante.php");
?>
