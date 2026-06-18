<h2>Tipo_Usuario</h2>
<?=anchor('HomeController/index','Home')?>
<hr>
<h3>Novo Tipo de Usuario</h3>
<?=form_open('TipoUsuarioController/salvar')?>
    <p>
        <label>Nome</label>
        <input name="nome" type="text">
        <button type="submit">Cadastrar</button>
    </p>
<?=form_close()?>
<h3>Tipos Usuarios</h3>
<p>
    <table>
        <tr>
            <td>ID</td>
            <td>NOME</td>    
        </tr>
        <?php foreach($tipos_Usuario as $t) : ?>
            <tr>
                <td><?=$t['id']?></td>
                <td>
                    <?=anchor(
                        'TipoUsuarioController/editar/' .$t['id'],
                        $t['nome']
                    )?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</p>
