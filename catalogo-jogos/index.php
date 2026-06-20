<?php

require_once "config/connection.php";
include "templates/header.php";

$sql = "SELECT * FROM jogos";

$resultado = $conn->query($sql);

?>

<h1 class="mb-4">Catálogo de Jogos</h1>

<div class="row">

<?php while($jogo = $resultado->fetch_assoc()) { ?>

<div class="col-md-4 mb-4">

    <div class="card h-100">

        <img src="<?= $jogo['imagem']; ?>" class="card-img-top">

        <div class="card-body">

            <h5 class="card-title">
                <?= $jogo['nome']; ?>
            </h5>

            <p class="card-text">
                <?= $jogo['descricao']; ?>
            </p>

            <p>
                <strong>
                    R$ <?= number_format($jogo['preco'],2,",","."); ?>
                </strong>
            </p>

        </div>

    </div>

</div>

<?php } ?>

</div>

<?php include "templates/footer.php"; ?>