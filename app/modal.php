<?php session_start();
if (empty($_SESSION["autenticado"])) {
    http_response_code(403);
    exit;
}
$pagina = $_GET["pagina"];
$tema = "https://cdn.jsdelivr.net/npm/govbr-ds@3.7.0/dist/dsgov.min.css"; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Ampliação</title>
    <link rel="stylesheet" href="<?php echo $tema; ?>">
    <style>
        body {
            margin: 0;
            background: rgba(0, 32, 64, .9);
            color: #fff;
            font-family: 'Rawline', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        div {
            background: #0b2f6c;
            padding: 32px;
            border-radius: 12px;
            width: 80vw;
            max-width: 900px;
            box-shadow: 0 0 24px rgba(0, 0, 0, .5);
        }

        h2 {
            margin-top: 0;
            color: #ffdd00;
        }

        section {
            background: #fff;
            color: #000;
            padding: 16px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div><?php include $pagina; ?></div>
</body>

</html>