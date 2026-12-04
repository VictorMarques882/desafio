<?php
require __DIR__ . '/funcoes.php';
exigirPost();
require __DIR__ . '/conexao.php';

$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$preco = (float) ($_POST['preco'] ?? 0);
$quantidade = (int) ($_POST['quantidade'] ?? 0);

if ($nome === '' || $categoria === '') {
    mensagem('erro', 'Preencha o nome e a categoria do produto.');
    redirecionar('cadastrar.php');
}

if ($preco < 1 || $quantidade < 1) {
    mensagem('erro', 'Não permitido números negativos.');
    redirecionar('index.php');
}

try {
    $comando = $pdo->prepare(
        'INSERT INTO produtos (nome, categoria, preco, quantidade) VALUES (:nome, :categoria, :preco, :quantidade)'
    );
    $comando->execute([
        ':nome' => $nome,
        ':categoria' => $categoria,
        ':preco' => $preco,
        ':quantidade' => $quantidade,
    ]);
    mensagem('sucesso', 'Produto cadastrado com sucesso.');
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    mensagem('erro', 'Nao foi possivel cadastrar o produto.');
}
redirecionar('index.php');
