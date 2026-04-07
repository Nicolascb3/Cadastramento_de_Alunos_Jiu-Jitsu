<?php
$host    = 'localhost';
$dbname  = 'academia_jiujitsu';
$usuario = 'root'; 
$senha   = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);

    // Configura o PDO para exibir erros (importante durante o desenvolvimento)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configura o modo de busca padrão para objetos, facilitando o uso posterior
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


    echo "Conexão realizada com sucesso!";

} catch (PDOException $e) {
    // Caso ocorra algum erro 
    die("Erro ao conectar com o banco de dados da academia: " . $e->getMessage());
}
?>