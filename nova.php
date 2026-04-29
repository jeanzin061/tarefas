<?php
include "conexao.php";
session_start();

if(!isset($_SESSION["usuario_id"])){
    header("Location: login.php");
    exit;
}

if($_POST){
    $titulo = $_POST["titulo"];
    $descricao = $_POST["descricao"];

    $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?,?,?)");
    $stmt->execute([$titulo,$descricao,$_SESSION["usuario_id"]]);

    header("Location: index.php");
    exit;
}
?>

<?php include "layout.php"; ?>

<form method="POST">
    <input class="form-control mb-2" name="titulo" placeholder="Título" required>
    <textarea class="form-control mb-2" name="descricao" placeholder="Descrição"></textarea>
    <button class="btn btn-success">Salvar</button>
</form>

</div></body></html>
