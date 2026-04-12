<?php
require_once "conexao.php";

echo "<link rel='stylesheet' href='style.css'>";
echo "<img src='logo.png' class='logo'>";


$sql ="SELECT * FROM alunos";

$resultado = mysqli_query($conn, $sql);
?>

<h2>Lista de Alunos</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Telefone</th>
    <th>CPF</th>
    <th>Faixa</th>
    <th>Método de Pagamento</th>
    <th>Vencimento</th>
    <th>Mensalidade</th>
    <th>Ativo</th>
    <th>Ação</th>
</tr>

<?php while ($aluno = mysqli_fetch_assoc($resultado)) { ?>
<tr>
    <td><?php echo $aluno['id']; ?></td>
    <td><?php echo $aluno['nome']; ?></td>
    <td><?php echo $aluno['telefone']; ?></td>
    <td><?php echo $aluno['cpf']; ?></td>
    <td><?php echo $aluno['faixa']; ?></td>
    <td><?php echo $aluno['metodo_pagamento']; ?></td>
    <td><?php echo $aluno['dia_vencimento']; ?></td>
    <td>R$ <?php echo number_format($aluno['valor_mensalidade'], 2, ',', '.'); ?></td>
    <td><?php echo $aluno['status'] == 1 ? "Sim" : "Não"; ?></td>
    <td>
        <a href="excluir.php?id=<?php echo $aluno['id']; ?>">Excluir</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="cadastro.php">Novo cadastro</a>