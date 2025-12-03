<div class="container d-flex justify-content-center mt-4">
    <div class="col-12 col-md-6 bg-dark p-4 shadow rounded">
        <h2 class="text-warning fw-bold text-center mb-4">Cadastrar Produto</h2>

        <form action="estoque/inserir.php" method="get">
            <input class="form-control mb-3" type="text" placeholder="Nome do produto" required name="nome">

            <input class="form-control mb-3" type="number" placeholder="Insira a quantidade" required name="quantidade">

            <input class="form-control mb-3" type="decimal" placeholder="Insira o valor" required name="valor">


            <button class="btn btn-warning w-100" type="submit">Cadastrar</button>
        </form>
    </div>
</div>