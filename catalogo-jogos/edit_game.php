<?php

require_once "config/connection.php";

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem = $_POST['imagem'];
    $categoria_id = $_POST['categoria_id'];

    if(empty($nome)){
        $erro = "Nome obrigatório.";
    }elseif($preco < 0){
        $erro = "Preço inválido.";
    }else{

        $sql = "UPDATE jogos
                SET nome = ?,
                    descricao = ?,
                    preco = ?,
                    imagem = ?,
                    categoria_id = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssdsii",
            $nome,
            $descricao,
            $preco,
            $imagem,
            $categoria_id,
            $id
        );

        $stmt->execute();

        header("Location: list_games.php");
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM jogos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$jogo = $stmt->get_result()->fetch_assoc();

$categorias = $conn->query("SELECT * FROM categorias");

include "templates/header.php";
?>

<h1>Editar Jogo</h1>

<?php if(isset($erro)){ ?>
<div class="alert alert-danger">
    <?= $erro ?>
</div>
<?php } ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input
            type="text"
            name="nome"
            class="form-control"
            value="<?= $jogo['nome'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Descrição</label>

        <textarea
            name="descricao"
            class="form-control"><?= $jogo['descricao'] ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Preço</label>

        <input
            type="number"
            step="0.01"
            name="preco"
            class="form-control"
            value="<?= $jogo['preco'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Imagem</label>

        <input
            type="text"
            name="imagem"
            class="form-control"
            value="<?= $jogo['imagem'] ?>">
    </div>

    <div class="mb-3">

        <label class="form-label">
            Categoria
        </label>

        <select
            name="categoria_id"
            class="form-select">

            <?php while($categoria = $categorias->fetch_assoc()){ ?>

                <option
                    value="<?= $categoria['id']; ?>"
                    <?= $categoria['id'] == $jogo['categoria_id'] ? 'selected' : '' ?>>

                    <?= $categoria['nome']; ?>

                </option>

            <?php } ?>

        </select>

    </div>

    <button class="btn btn-primary">
        Atualizar Jogo
    </button>

</form>

<?php include "templates/footer.php"; ?>