<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Agenda</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>"> 
</head>

<body>
    <h1>Bem-vindo, <?= $login ?>!</h1>
    <h2><a href="<?= base_url('agenda') ?>">Acessar Minha Agenda</a></h2>

    <p style="margin-top: 20px;"><a href="<?= base_url('logout') ?>">Sair</a></p>
</body>

</html>