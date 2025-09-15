<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 13</title>
</head>
<body>
    <header style="text-align: center;">
           <h1>Metodo POST no PHP</h1>
           <h2>Exercicio 13</h2>
    </header>
    <form action="Ex13.php" method="post">
      <label for="txt_nome">Nome</label><br>
      <input type="text" name="txt_nome" size="60" placeholder="Nome Completo" autofocus>
<br>
      <label for="txt_endereco">Endereço</label><br>
      <input type="text" name="txt_endereco" size="60" placeholder="Av/Rua: Tal,00000">
<br>
      <label for="txt_telefone">Telefone</label><br>
      <input type="text" name="txt_telefone" placeholder="(00)0000-00000">
<br>
      <label for="txt_celular">Celular</label><br>
      <input type="text" name="txt_celular" placeholder="(00)90000-0000">
<br>
      <label for="txt_email">E-mail</label><br>
      <input type="email" name="txt_email" placeholder="seu_email.email.com">
<br>
    <label for="txt_data_nascimento">Data Nascimento</label><br>
    <input type="date" name="txt_data_nascimento">
<br>
    <label for="txt_turma">Turma</label><br>
    <input type="number" name="txt_turma">
<br>
 

    <br><br>
<input type="submit" value="Salvar">
<input type="reset" value="Limpar">
</form>
<?php

$nome = $_POST['txt_nome'];
$endereco = $_POST['txt_endereco'];
$telefone = $_POST['txt_telefone'];
$celular = $_POST['txt_celular'];
$email = $_POST['txt_email'];
$data_nascimento = $_POST['txt_data_nascimento'];
$turma = $_POST['txt_turma'];

echo("<h3> Dados do cadastro no curso de informatica</h3>
Nome: $nome <br> Endereço: $endereco <br>
Telefone: $telefone <br> Celular: $celular <br> Emai: $email <br>
Data de Nascimento: $data_nascimento <br> Turma: $turma");
?>

</body>
</html>