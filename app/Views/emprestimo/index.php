<h2>Emprestimo</h2>
<?=anchor('HomeController/index','Home')?>
<hr>
<h3>Novo Emprestimo</h3>
<?=form_open('EmprestimoController/salvar')?>
    <label>Data de Inicio</label>
    <input type="date" name="data_inicio">
    <label>Data de Devolução</label>
    <input type="date" name="data_fim">
    <label>Usuário</label>
    <select name="id_usuario" id="">
        <option value="" selected disabled>Selecione...</option>
        <?php foreach($Usuario as $u) : ?>
            <option value='<?=$u['cpf']?>'>
                <?=$u['nome']?>
            </option>
        <?php endforeach?>
    </select>
    <label>Livro</label>
    <select name="id_livro" id="">
        <option value="" selected disabled>Selecione...</option>
        <?php foreach($Livro as $l) : ?>
            <option value='<?=$l['id']?>'>
                <?=$l['isbn']?>
            </option>
        <?php endforeach?>
    </select>
    <button type="submit">Cadastrar</button>
<?=form_close()?>
<h3>Livro</h3>
<table>
    <tr>
        <td>ID</td>
        <td>Data de Inicio</td>
        <TD>Data de Devolução</TD>
        <td>Usuário</td>
        <td>Livro</td>
    </tr> 
        <?php foreach($Emprestimo as $e) : ?>
            <tr>
                <td>
                    <?=anchor(
                        'EmprestimoController/editar/'.$e['id'],
                        $e['id']
                    )?>
                </td>
                <td>
                    <?=$e['data_inicio']?>
                <td>
                    <?=$e['data_fim']?>
                </td>
                <td>
                    <?php foreach($Livro as $l) : ?>
                        <?php if($e['id_livro'] == $l['id']) : ?>
                            <?= $l['isbn']?>
                        <?php endif?>
                    <?php endforeach ?>
                </td>
                <td>
                    <?php foreach ($Usuario as $u) : ?>
                        <?php if($e['id_usuario'] == $u['cpf']) : ?>
                            <?=$u['nome']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>
            </tr>
        <?php endforeach ?>
</table>