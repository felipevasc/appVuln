<?php session_start();
if (empty($_SESSION["autenticado"])) {
    header("Location:index.php");
    exit;
}
$id = $_GET["id"];
$conexao = new mysqli(getenv("MYSQL_HOST"), getenv("MYSQL_USUARIO"), getenv("MYSQL_SENHA"), getenv("MYSQL_BASE"));
$sql = "select titulo,texto from noticias where id=" . $id;
$resultado = $conexao->query($sql);
$tema = "https://cdn.jsdelivr.net/npm/govbr-ds@3.7.0/dist/dsgov.min.css"; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Detalhe</title>
    <link rel="stylesheet" href="<?php echo $tema; ?>">
    <style>
        body {
            background: #eef3fb;
            font-family: 'Rawline', sans-serif;
            margin: 0;
        }

        header {
            background: #1351b4;
            color: #fff;
            padding: 16px;
            text-align: center;
        }

        section {
            padding: 24px;
        }

        h2 {
            color: #0b2f6c;
        }

        pre {
            white-space: pre-wrap;
            background: #fff;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 0 12px rgba(0, 64, 128, .1);
        }
    </style>
</head>

<body>
    <header>
        <h1>Laboratório de Inteligência Cibernética</h1>
    </header>
    <section><?php if ($resultado) {
                    $dados = $resultado->fetch_assoc();
                    echo "<h2>" . $dados["titulo"] . "</h2><pre>" . $dados["texto"] . "</pre>";
                } else {
                    echo "<pre>" . $conexao->error . "</pre>";
                } ?></section>
</body>

</html>