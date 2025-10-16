<?php session_start();
if (empty($_SESSION["autenticado"])) {
    header("Location:index.php");
    exit;
}
$conexao = new mysqli(getenv("MYSQL_HOST"), getenv("MYSQL_USUARIO"), getenv("MYSQL_SENHA"), getenv("MYSQL_BASE"));
$lista = $conexao->query("select id,titulo,resumo,pagina from noticias order by id");
$tema = "https://cdn.jsdelivr.net/npm/govbr-ds@3.7.0/dist/dsgov.min.css"; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Painel de Notícias</title>
    <link rel="stylesheet" href="<?php echo $tema; ?>">
    <style>
        body {
            background: #dfe9f5;
            font-family: 'Rawline', sans-serif;
            margin: 0;
        }

        header {
            background: #1351b4;
            color: #fff;
            padding: 16px;
            text-align: center;
        }

        main {
            display: grid;
            gap: 16px;
            padding: 24px;
        }

        article {
            background: #fff;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 0 12px rgba(0, 64, 128, .15);
        }

        h2 {
            margin: 0;
            color: #0b2f6c;
        }

        p {
            margin: 8px 0 16px;
            color: #333;
        }

        a.botao {
            display: inline-block;
            padding: 10px 16px;
            margin-right: 8px;
            border-radius: 6px;
            background: #1351b4;
            color: #fff;
            text-decoration: none;
        }

        a.destaque {
            background: #0a2b5f;
        }
    </style>
</head>

<body>
    <header>
        <h1>Centro Integrado de Proteção Digital</h1>
    </header>
    <main><?php while ($linha = $lista->fetch_assoc()) { ?><article>
                <h2><?php echo $linha["titulo"]; ?></h2>
                <p><?php echo $linha["resumo"]; ?></p><a class="botao" href="detalhe.php?id=<?php echo $linha["id"]; ?>">Abrir notícia</a><a class="botao destaque" href="modal.php?pagina=<?php echo $linha["pagina"]; ?>">Ampliar notícia</a>
            </article><?php } ?></main>
</body>

</html>