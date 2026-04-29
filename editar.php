<?php
include "conexao.php";
session_start();

if(!isset($_SESSION["usuario_id"])) header("Location: login.php");

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id=?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();

if($_POST){
    $titulo = $_POST["titulo"];
    $descricao = $_POST["descricao"];
    $status = $_POST["status"];

    $stmt = $pdo->prepare("UPDATE tarefas SET titulo=?, descricao=?, status=? WHERE id=?");
    $stmt->execute([$titulo,$descricao,$status,$id]);

    header("Location: index.php");
    exit;
}
?>

<?php include "layout.php"; ?>

<form method="POST">
    <input class="form-control mb-2" name="titulo" value="<?=$tarefa["titulo"]?>">
    <textarea class="form-control mb-2" name="descricao"><?=$tarefa["descricao"]?></textarea>

    <select class="form-control mb-2" name="status">
        <option <?=$tarefa["status"]=="pendente"?"selected":""?>>pendente</option>
        <option <?=$tarefa["status"]=="concluida"?"selected":""?>>concluida</option>
    </select>

    <button class="btn btn-primary">Atualizar</button>
</form>

</div></body></html>
