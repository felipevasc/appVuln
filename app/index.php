<?php session_start();
$mensagem = "";
$usuario = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];
    $conexao = new mysqli(getenv("MYSQL_HOST"), getenv("MYSQL_USUARIO"), getenv("MYSQL_SENHA"), getenv("MYSQL_BASE"));
    if ($conexao->connect_error) {
        $mensagem = "falha na conexão";
    } else {
        $dados = $conexao->query("select senha from usuarios where usuario='" . $usuario . "'");
        if ($dados && $dados->num_rows > 0) {
            $linha = $dados->fetch_assoc();
            if ($linha["senha"] == md5($senha)) {
                $_SESSION["autenticado"] = true;
                header("Location:noticias.php");
                exit;
            } else {
                $mensagem = "senha incorreta";
            }
        } else {
            $mensagem = "usuário " . $usuario . " não encontrado";
        }
    }
}
$tema = "https://cdn.jsdelivr.net/npm/govbr-ds@3.7.0/dist/dsgov.min.css"; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Portal Proteção</title>
    <link rel="stylesheet" href="<?php echo $tema; ?>">
    <style>
        body {
            background: #f3f5f7;
            font-family: 'Rawline', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form {
            background: #fff;
            padding: 32px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 64, 128, .2);
            width: 360px;
        }

        h1 {
            text-align: center;
            color: #1351b4;
        }

        input,
        button {
            width: 100%;
            margin-top: 12px;
            padding: 12px;
            border: 1px solid #1351b4;
            border-radius: 6px;
            font-size: 16px;
        }

        button {
            background: #1351b4;
            color: #fff;
            cursor: pointer;
        }

        button:hover {
            background: #0b2f6c;
        }

        p {
            margin-top: 12px;
            color: #d1345b;
            text-align: center;
        }
    </style>
    <script>
        function validarCaracteres(valor) {
            return !/^[A-Za-z0-9 _]+$/.test(valor)
        }
        document.addEventListener("DOMContentLoaded", () => {
            let f = document.querySelector("form");
            let c = document.querySelector("input[name=usuario]");
            f.addEventListener("submit", e => {
                if (validarCaracteres(c.value)) {
                    e.preventDefault();
                    alert("caracteres inválidos");
                }
            });
        });
    </script>
</head>

<body>
    <form method="post">
        <h1>Painel GovBR</h1><input name="usuario" placeholder="usuário" value="<?php echo $usuario; ?>"><input type="password" name="senha" placeholder="senha"><button type="submit">Entrar</button>
        <p><?php echo $mensagem; ?></p>
    </form>
</body>

</html>