<h2>Usuario</h2>
<?=anchor('HomeController/index','Home')?>
<hr>
<h3>Novo Usuario</h3>
<?=form_open('UsuarioController/salvar')?>
    <label>CPF:</label>
    <input type="number" name="cpf">
    <label>Nome:</label>
    <input type="text" name="nome">
    <label>Email:</label>
    <input type="email" name="email" id="">
    <label>Telefone:</label>
    <input type="number" name="telefone" id="">
    <label>Endereço:</label>
    <input type="text" name="endereco" id="">
    <label>Numero:</label>
    <input type="number" name="numero" id="">
    <label>Bairro:</label>
    <input type="text" name="bairro" id="">
    <label>Cidade:</label>
    <input type="text" name="cidade" id="">
    <label>UF:</label>
        <select id="uf" name="uf">
            <option value="" selected disabled>Selecione...</option>
            <option value="Acre">Acre</option>
            <option value="Alagoas">Alagoas</option>
            <option value="Amapá">Amapá</option>
            <option value="Amazonas">Amazonas</option>
            <option value="Bahia">Bahia</option>
            <option value="Ceará">Ceará</option>
            <option value="Distrito Federal">Distrito Federal</option>
            <option value="Espírito Santo">Espírito Santo</option>
            <option value="Goiás">Goiás</option>
            <option value="Maranhão">Maranhão</option>
            <option value="Mato Grosso">Mato Grosso</option>
            <option value="Mato Grosso do Sul">Mato Grosso do Sul</option>
            <option value="Minas Gerais">Minas Gerais</option>
            <option value="Pará">Pará</option>
            <option value="Paraíba">Paraíba</option>
            <option value="Paraná">Paraná</option>
            <option value="Pernambuco">Pernambuco</option>
            <option value="Piauí">Piauí</option>
            <option value="Rio de Janeiro">Rio de Janeiro</option>
            <option value="Rio Grande do Norte">Rio Grande do Norte</option>
            <option value="Rio Grande do Sul">Rio Grande do Sul</option>
            <option value="Rondônia">Rondônia</option>
            <option value="Roraima">Roraima</option>
            <option value="Santa Catarina">Santa Catarina</option>
            <option value="São Paulo">São Paulo</option>
            <option value="Sergipe">Sergipe</option>
            <option value="Tocantins">Tocantins</option>
        </select>
    <label>Data de Nascimento:</label>
    <input type="date" name="data_nascimento" id="">
    <select name="id_tipo_usuario" id="">
        <option value="" selected disabled>Selecione...</option>
        <?php foreach($TipoUsuario as $t) : ?>
            <option value="<?=$t['id']?>"><?=$t['nome']?></option>
        <?php endforeach ?>
    </select>
    <button type="submit">Cadastrar</button>
<?=form_close()?>
<h3>Usuarios</h3>
<p>
<table>
        <tr>
            <th>CPF</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Nº</th>
            <th>Bairro</th>
            <th>Cidade</th>
            <th>UF</th>
            <th>Nascimento</th>
            <th>Tipo de Usuario</th>
        </tr>
        <?php foreach($Usuario as $u) : ?>
            <tr>
                <td>
                    <?=anchor(
                        'UsuarioController/editar/' .$u['cpf'],
                        $u['cpf']
                    )?>
                </td>
                <td><?=$u['nome']?></td>
                <td><?=$u['email']?></td>
                <td><?=$u['telefone']?></td>
                <td><?=$u['endereco']?></td>
                <td><?=$u['numero']?></td>
                <td><?=$u['bairro']?></td>
                <td><?=$u['cidade']?></td>
                <td><?=$u['uf']?></td>
                <td><?=date('d/m/Y', strtotime($u['data_nascimento']))?></td>
                <td>
                    <?php foreach($TipoUsuario as $tipo) : ?>
                        <?php if($tipo['id'] == $u['id_tipo_usuario']) : ?>
                            <?=$tipo['nome']?>
                        <?php endif ?>
                    <?php endforeach?>
                </td>

            </tr>
        <?php endforeach ?>
</table>
</p>