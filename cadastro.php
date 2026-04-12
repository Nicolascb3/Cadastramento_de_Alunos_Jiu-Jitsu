<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Cadastro de Alunos</title>
</head>
<body>

<img src="logo.png" class="logo">
<h2>Cadastro de Alunos - Jiu-Jitsu</h2>

<form action="salvaraluno.php" method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" required><br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" required><br><br>

    <label>Faixa:</label><br>
    <select name="faixa" required>
        <option value="Branca">Branca</option>
        <option value="Azul">Azul</option>
        <option value="Roxa">Roxa</option>
        <option value="Marrom">Marrom</option>
        <option value="Preta">Preta</option>
    </select><br><br>

    <label>Método de pagamento:</label><br>
    <select name="metodo_pagamento" required>
        <option value="Pix">Pix</option>
        <option value="Dinheiro">Dinheiro</option>
        <option value="Cartão">Cartão</option>
    </select><br><br>

    <label>Dia de vencimento:</label><br>
    <input type="number" name="dia_vencimento" required><br><br>

    <label>Aluno ativo:</label><br>
    <select name="status">
        <option value="1">Sim</option>
        <option value="0">Não</option>
    </select><br><br>

    <button type="submit">Cadastrar</button>

</form>

<br>
<a href="lista.php">Ver alunos cadastrados</a>

</body>
</html>