<?php
require __DIR__ . '/funcoes.php';
exigirPost();
require __DIR__ . '/conexao.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$preco = (float) ($_POST['preco'] ?? 0);
$quantidade = (int) ($_POST['quantidade'] ?? 0);

if (!$id || $id < 1 || $nome === '' || $categoria === '') {
    mensagem('erro', 'Confira os dados do produto.');
    redirecionar('index.php');
}

if ($preco <= 0 || $quantidade <= 0) {
    mensagem('erro', 'Não permitido números negativos.');
    redirecionar('index.php');
}

try {
    $comando = $pdo->prepare(
        'UPDATE produtos SET nome = :nome, categoria = :categoria, preco = :preco, quantidade = :quantidade WHERE id = :id'
    );
    $comando->execute([
        ':nome' => $nome,
        ':categoria' => $categoria,
        ':preco' => $preco,
        ':quantidade' => $quantidade,
        ':id' => $id,
    ]);
    mensagem('sucesso', 'Produto atualizado com sucesso.');
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    mensagem('erro', 'Nao foi possivel atualizar o produto.');
}
redirecionar('index.php');
