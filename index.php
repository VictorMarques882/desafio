<?php
require __DIR__ . '/funcoes.php';
require __DIR__ . '/conexao.php';

$consulta = $pdo->query('SELECT id, nome, categoria, preco, quantidade FROM produtos ORDER BY id DESC');
$produtos = $consulta->fetchAll();

$totalProdutos = count($produtos);
$totalUnidades = array_sum(array_column($produtos, 'quantidade'));
$valorTotalEstoque = 0;
foreach ($produtos as $produto) {
    $valorTotalEstoque += (float) $produto['preco'] * $produto['quantidade'];
}

$tituloPagina = 'Produtos';
require __DIR__ . '/includes/header.php';

//Sistema de busca por nome
$buscarNome = trim(filter_input(INPUT_GET, 'buscar') ?? '');
$buscaCategoria = trim(filter_input(INPUT_GET, 'categoria') ?? '');

if ($buscarNome === '' && $buscaCategoria === '') {
    $consulta = $pdo->query('SELECT id, nome, categoria, preco, quantidade FROM produtos ORDER BY id DESC');
} else {
    $consulta = $pdo->prepare('SELECT id, nome, categoria, preco, quantidade FROM produtos WHERE nome LIKE :nome ORDER BY id DESC');
    $consulta->bindValue(':nome', $buscarNome . '%');
    $consulta->execute();
}

//Sistema de busca por categorias com select
if ($buscaCategoria != '') {
    $consulta = $pdo->prepare('SELECT id, nome, categoria, preco, quantidade FROM produtos WHERE categoria LIKE :categoria ORDER BY id DESC');
    $consulta->bindValue(':categoria', $buscaCategoria);
    $consulta->execute();
}

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);  
?>
<section class="cabecalho-pagina">
    <div>
        <p class="sobretitulo">PAINEL ADMINISTRATIVO</p>
        <h1>Controle de produtos</h1>
        <p class="descricao">Acompanhe o cadastro e as quantidades dispon&iacute;veis em estoque.</p>
    </div>
    <a class="botao botao--principal" href="cadastrar.php">+ Cadastrar produto</a>
</section>

<section class="resumo" aria-label="Resumo do estoque">
    <article class="resumo__cartao">
        <div class="resumo__rotulo">PRODUTOS CADASTRADOS</div>
        <div class="resumo__numero"><?= $totalProdutos ?></div>
        <div class="resumo__nota">Tipos de produtos no cat&aacute;logo</div>
    </article>
    <article class="resumo__cartao">
        <div class="resumo__rotulo">UNIDADES EM ESTOQUE</div>
        <div class="resumo__numero"><?= (int) $totalUnidades ?></div>
        <div class="resumo__nota">Soma das quantidades</div>
    </article>
    <article class="resumo__cartao resumo__cartao--destaque">
        <div class="resumo__rotulo">VALOR TOTAL DO ESTOQUE</div>
        <div class="resumo__numero"><?= moeda($valorTotalEstoque) ?></div>
        <div class="resumo__nota">Valor estimado dos itens cadastrados</div>
    </article>
</section>

<form action="index.php" method="GET">
    <input type="search" name="buscar" placeholder="Nome ou categoria">

    <select name="categoria" id="categoria">
        <option value="">Selecione uma categoria</option>
        <?php foreach (categorias() as $categoria): ?>
            <option value="<?= e($categoria) ?>"><?= e($categoria) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Filtrar</button>
</form>

<section class="painel">
    <div class="painel__cabecalho">

        <div>
            <h2>Produtos cadastrados</h2>
            <p>Consulte e gerencie os itens do estoque.</p>
        </div>
        <span class="contador"><?= $totalProdutos ?> registros</span>
    </div>
    <div class="tabela-rolagem">
        <table>
            <thead>
                <tr>
                    <th>COD.</th>
                    <th>PRODUTO</th>
                    <th>CATEGORIA</th>
                    <th>PRE&Ccedil;O UNIT&Aacute;RIO</th>
                    <th>QUANTIDADE</th>
                    <th class="alinhado-direita">A&Ccedil;&Otilde;ES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td class="codigo">#<?= (int) $produto['id'] ?></td>
                        <td class="nome-produto"><?= e($produto['nome']) ?></td>
                        <td><span class="tag-categoria"><?= e($produto['categoria']) ?></span></td>
                        <td><?= moeda($produto['preco']) ?></td>
                        <td><span class="tag-quantidade"><?= (int) $produto['quantidade'] ?> un.</span></td>
                        <td>
                            <div class="acoes">
                                <a class="botao botao--pequeno botao--secundario" href="editar.php?id=<?= (int) $produto['id'] ?>">Editar</a>
                                <form method="post" action="excluir.php" onsubmit="return confirm('Deseja realmente excluir este produto?');">
                                    <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                    <button type="submit" class="botao botao--pequeno botao--perigo">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($produtos)): ?>
                    <tr>
                        <td colspan="6" class="vazio">Nenhum produto cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>