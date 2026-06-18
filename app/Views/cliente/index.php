<div class="container">
    <h1>Cliente</h1>
    <?=anchor(
        'Cliente/novo',
        'Novo cliente',
        ['class' => 'btn btn-primary']
    )?>
    <table class='table table-stripped mt-3'>
        <thead class='table table-primary'>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($clientes as $c) : ?>
                <tr>
                    <td><?=$c['id']?></td>

                    <td>
                    <?=anchor(
                        'Cliente/editar/'.$c['id'],
                        $c['nome'],
                        ['class' => 'btn btn-link']
                    )?>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

