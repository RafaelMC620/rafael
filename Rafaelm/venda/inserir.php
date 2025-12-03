<?php
include '../conexao.php';

$data = $_GET['data'];
$produto_vendido = $_GET['produto_vendido'];
$operacao = $_GET['operacao'];

$insert = "INSERT INTO venda VALUES('', '$data', '$produto_vendido', '$operacao')";
$result = $conn->query($insert);

$select = "SELECT quantidade FROM produto WHERE nome = '$produto_vendido'";
$result2 = $conn->query($select);

$produto = $result2->fetch_object();

$quantidadeAtual = intval($produto->quantidade);

if ($operacao == 'entrada') {
    $quantidadeAtual++;
} else{
    $quantidadeAtual--;
}

$update = "UPDATE produto SET quantidade = $quantidadeAtual WHERE nome = '$produto_vendido'";
$result3 = $conn->query($update);


?>

<div class="container mt-5">
    <?php if ($result === true): ?>
        <div class="alert alert-success text-center fw-bold shadow-sm">
            Adicionado com sucesso!
        </div>
    <?php else: ?>
        <div class="alert alert-danger text-center fw-bold shadow-sm">
            Erro ao adicionar!
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="../index.php?pagina=venda" class="btn btn-primary px-4">
            Voltar
        </a>
    </div>
</div>