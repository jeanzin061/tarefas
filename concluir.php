<?php
include "conexao.php";
session_start();

$id = $_GET["id"];

$stmt = $pdo->prepare("UPDATE tarefas SET status='concluida' WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
