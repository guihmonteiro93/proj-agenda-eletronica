<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Minhas Atividades - Agenda</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>
    <h1>Minhas Atividades</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <p>
        <a href="<?= base_url('agenda/new') ?>" style="padding: 5px 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">+ Adicionar Nova Atividade</a>
    </p>

    <?php if (empty($atividades)): ?>
        <p>Você não tem nenhuma atividade agendada. Crie uma nova!</p>
    <?php else: ?>
        <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>Atividade</th>
                    <th>Início</th>
                    <th>Término</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atividades as $atividade): ?>
                    <tr>
                        <td><?= esc($atividade['nome']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($atividade['data_inicio'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($atividade['data_termino'])) ?></td>
                        <td><?= esc(ucfirst($atividade['status'])) ?></td>
                        <td>
                            <a href="<?= base_url('agenda/edit/' . $atividade['id']) ?>">Editar</a> |

                            <a href="<?= base_url('agenda/delete/' . $atividade['id']) ?>" onclick="return confirm('Tem certeza que deseja excluir esta atividade?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p style="margin-top: 20px;"><a href="<?= base_url('dashboard') ?>">Voltar ao Dashboard</a> | <a href="<?= base_url('logout') ?>">Sair</a></p>
</body>

</html>