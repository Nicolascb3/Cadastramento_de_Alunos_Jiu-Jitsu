<?php

require_once "conexao.php";
 // EXCLUI O ALUNO BASEANDO NO ID
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM alunos WHERE id = $id");

header("Location: lista.php");

?>