<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Atividade - Agenda</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>
    <h1>Editar Atividade: <?= esc($atividade['nome']) ?></h1>

    <?php if (isset($validation)): ?>
        <div style="color: red; border: 1px solid red; padding: 10px;">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('agenda/save') ?>" method="post">
        <?= csrf_field() ?>

        <input type="hidden" name="id" value="<?= esc($atividade['id']) ?>">

        <label for="nome">Nome da Atividade:</label><br>
        <input type="text" id="nome" name="nome" value="<?= set_value('nome', $atividade['nome']) ?>" required><br><br>

        <label for="descricao">Descrição:</label><br>
        <textarea id="descricao" name="descricao"><?= set_value('descricao', $atividade['descricao']) ?></textarea><br><br>

        <label for="data_inicio">Data e Hora de Início:</label><br>
        <?php $dataInicio = date('Y-m-d\TH:i', strtotime($atividade['data_inicio'])); ?>
        <input type="datetime-local" id="data_inicio" name="data_inicio" value="<?= set_value('data_inicio', $dataInicio) ?>" required><br><br>

        <label for="data_termino">Data e Hora de Término:</label><br>
        <?php $dataTermino = date('Y-m-d\TH:i', strtotime($atividade['data_termino'])); ?>
        <input type="datetime-local" id="data_termino" name="data_termino" value="<?= set_value('data_termino', $dataTermino) ?>" required><br><br>

        <label for="status">Status:</label><br>
        <select id="status" name="status">
            <option value="pendente" <?= set_select('status', 'pendente', ($atividade['status'] == 'pendente')) ?>>Pendente</option>
            <option value="concluida" <?= set_select('status', 'concluida', ($atividade['status'] == 'concluida')) ?>>Concluída</option>
            <option value="cancelada" <?= set_select('status', 'cancelada', ($atividade['status'] == 'cancelada')) ?>>Cancelada</option>
        </select><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

    <p><a href="<?= base_url('agenda') ?>">Voltar para a Agenda</a></p>
</body>

</html>