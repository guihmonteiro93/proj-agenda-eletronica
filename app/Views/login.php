<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Agenda Eletrônica</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>
    <h1>Login</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div style="color: green; border: 1px solid green; padding: 10px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div style="color: red; border: 1px solid red; padding: 10px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="/auth/check" method="post">
        <?= csrf_field() ?>

        <label for="login">Login (Usuário):</label><br>
        <input type="text" id="login" name="login" required><br><br>

        <label for="senha">Senha:</label><br>
        <input type="password" id="senha" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p>Ainda não tem conta? <a href="/register">Crie sua conta</a></p>
</body>

</html>