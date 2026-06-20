<?php

require_once "config/connection.php";
require_once "functions/functions.php";
include "templates/header.php";

$busca = $_GET['busca'] ?? '';

$sql = "SELECT * FROM jogos";
$resultado = $conn->query($sql);

$jogos = [];

while($jogo = $resultado->fetch_assoc()){
    $jogos[] = $jogo;
}

$jogosFiltrados = [];

foreach($jogos as $jogo){

    if(
        empty($busca) ||
        stripos($jogo['nome'], $busca) !== false
    ){
        $jogosFiltrados[] = $jogo;
    }
}

?>

<h1>Filtrar Jogos</h1>

<form method="GET" class="mb-3">
    <input
        type="text"
        name="busca"
        class="form-control"
        placeholder="Buscar jogo..."
        value="<?= $busca ?>">
</form>

<table class="table table-striped">

    <tr>
        <th>Nome</th>
        <th>Preço</th>
    </tr>

    <?php foreach($jogosFiltrados as $jogo){ ?>

        <tr>

            <td><?= $jogo['nome']; ?></td>

            <td>
                R$ <?= number_format($jogo['preco'],2,",","."); ?>
            </td>

        </tr>

    <?php } ?>

</table>

<?php include "templates/footer.php"; ?>