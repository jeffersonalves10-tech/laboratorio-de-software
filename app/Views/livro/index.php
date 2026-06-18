<h2>Livro</h2>
<?=anchor('HomeController/index','Home')?>
<hr>
<h3>Novo Livro</h3>
<?=form_open('LivroController/salvar')?>
    <label>ISBN </label>
    <input type="number" name="isbn">
    <label>Quantidade de paginas</label>
    <input type="number" name="paginas" id="">
    <label>Ano</label>
    <input type="number" name="ano" id="">
    <select name="id_obra" id="">
        <option value="" selected disabled>Selecione...</option>
        <?php foreach($Obra as $o) : ?>
            <option value='<?=$o['id'] ?>'>
                <?=$o['titulo']?>
            </option>
        <?php endforeach?>
    </select>
    <select name="id_editora" id=""> 
        <option value="" selected disabled>Selecione...</option>
        <?php foreach($Editora as $e) : ?>
            <option value='<?=$e['id']?>'>
                <?=$e['nome']?>
            </option>
        <?php endforeach?>
    </select>
    <button type="submit">Cadastrar</button>
<?=form_close()?>
<h3>Livro</h3>
<table>
    <tr>
        <td>ID</td>
        <td>ISBN</td>
        <TD>QUANTIDADE DE PÁGINAS</TD>
        <td>ANO</td>
        <td>OBRA</td>
        <td>EDITORA</td>
    </tr> 
        <?php foreach($Livro as $l) : ?>
            <tr>
                <td><?=$l['id']?></td>
                <td>
                    <?=anchor(
                        'LivroController/editar/'.$l['id'],
                        $l['isbn']
                    )?>
                </td>
                <td>
                    <?=$l['paginas']?>
                </td>
                <td>
                    <?=$l['ano']?>
                </td>
                <td>
                    <?php foreach($Obra as $o) : ?>
                        <?php if($l['id_obra'] == $o['id']) : ?>
                            <?= $o['titulo']?>
                        <?php endif?>
                    <?php endforeach ?>
                </td>
                <td>
                    <?php foreach ($Editora as $e) : ?>
                        <?php if($l['id_editora'] == $e['id']) : ?>
                            <?=$e['nome']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>
            </tr>
        <?php endforeach ?>
</table>