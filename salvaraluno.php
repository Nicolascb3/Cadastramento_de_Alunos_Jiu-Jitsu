<?php

require_once "conexao.php";

// VERIFICAR SE OS CAMPOS FORAM PREENCHIDOS
if (
    empty($_POST['nome']) ||
    empty($_POST['telefone']) ||
    empty($_POST['cpf']) ||
    empty($_POST['faixa']) ||
    empty($_POST['dia_vencimento'])
) {
    echo "<script>alert('Preencha todos os campos!'); window.location='cadastro.html';</script>";
    exit;
}

// ARMAZENA 
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$cpf = $_POST['cpf'];
$faixa = $_POST['faixa'];
$metodo_pagamento = $_POST['metodo_pagamento'];
$dia_vencimento = $_POST['dia_vencimento'];
$status = $_POST['status'];

// VERIFICA A DUPLICIDADE DO CPF PQ EM BANCO É UNIQUE
$verifica = mysqli_query($conn, "SELECT id FROM alunos WHERE cpf = '$cpf'");

if (mysqli_num_rows($verifica) > 0) {
    echo "<script>alert('CPF já cadastrado!'); window.location='cadastro.php';</script>";
    exit;
}


// INSERIR
$sql = "INSERT INTO alunos (nome, telefone, cpf, faixa,metodo_pagamento, dia_vencimento,status, valor_mensalidade)
        VALUES ('$nome', '$telefone', '$cpf', '$faixa','$metodo_pagamento', '$dia_vencimento','$status',100)";

if (mysqli_query($conn, $sql)) {
    header("Location: lista.php");
} else {
    echo "Erro ao cadastrar aluno.";
}

?>   