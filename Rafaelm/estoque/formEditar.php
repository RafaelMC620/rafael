<?php
include "conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $nome = $_GET['nome'];
    $valor = $_GET['valor'];
    $quantidade = $_GET['quantidade'];
    $select = "SELECT * FROM produto WHERE id = $id";
    $result = $conn->query($select);
    $produto = $result->fetch_object();
}
?>

<div class="container d-flex justify-content-center ">
    <div class="col-12 col-md-6 bg-dark p-4 shadow rounded">
        <h2 class="text-warning fw-bold text-center mb-4">Atualizar Produtos</h2>

        <form action="estoque/atualizar.php" method="get">
            <input type="hidden" name="id" value="<?= $produto->id ?>">

            <input class="form-control mb-3" type="text" required placeholder="Nome do produto"
                value="<?= $produto->nome ?>" name="nome">

            <input class="form-control mb-3" type="number" required placeholder="Insira a quantidade do produto"
                value="<?= $produto->quantidade ?>" name="quantidade">

                <input class="form-control mb-3" type="float" required placeholder="Insira o valor do produto"
                value="<?= $produto->valor ?>" name="valor">

            <button class="btn btn-warning w-100" type="submit">Atualizar</button>
        </form>
    </div>
</div>