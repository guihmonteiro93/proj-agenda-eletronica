<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro - Agenda Eletrônica</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>
    <h1>Criar Nova Conta</h1>

    <?php if (isset($validation)): ?>
        <div style="color: red; border: 1px solid red; padding: 10px;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="/auth/save" method="post">
        <?= csrf_field() ?>

        <label for="login">Login (Usuário):</label><br>
        <input type="text" id="login" name="login" value="<?= set_value('login') ?>" required><br><br>

        <label for="senha">Senha:</label><br>
        <input type="password" id="senha" name="senha" required><br><br>

        <label for="conf_senha">Confirmar Senha:</label><br>
        <input type="password" id="conf_senha" name="conf_senha" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem uma conta? <a href="/login">Faça Login</a></p>
</body>

</html>