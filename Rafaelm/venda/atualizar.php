<?php
include '../conexao.php';

$id = $_GET['id'];
$data = $_GET['data'];
$produto_vendido = $_GET['produto_vendido'];
$operacao = $_GET['operacao'];

$update = "UPDATE venda SET prod_vendido = '$produto_vendido', data = '$data', operacao = '$operacao'  WHERE id = $id";
$result = $conn->query($update);
?>

<div style="
    max-width: 500px;
    margin: 80px auto;
    padding: 25px;
    border-radius: 12px;
    background: #2c3f31ff;
    border: 1px solid #1c2920ff;
    color: #d3b700ff;
    font-family: Arial, sans-serif;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
">
    <h1 style="font-size: 22px; margin-bottom: 10px;">
        <?= $result === true ? "Atualizado com sucesso!" : "Erro ao atualizar!" ?>
    </h1>

    <a href="../index.php?pagina=venda" style="
        display: inline-block;
        margin-top: 15px;
        padding: 10px 18px;
        background: #0d6efd;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 15px;
        transition: 0.2s;
    ">Voltar</a>
</div>