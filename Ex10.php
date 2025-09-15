<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Método Get no Html</title>
    <link rel="stylesheet" href="./css/css_js/bootstrap/css/bootstrap.min.css">
    <script src="./css/css_js/bootstrap/js/bootstrap.min.js"></script>
</head>

<body>

    <header style="text-align: center;" class="alert alert-primary" role="alert">
        <h1>Método Get no PHP</h1>
        <h2>Exercicio 04</h2>
    </header>
<hr>

<form action="ex10.php" method="get" class="alert alert-dark" role="alert"
style="position: relative; margin: auto; width: 500px;">


    <small>Nome</small><br>
    <input type="text" name="txt_nome" size="60" autofocus required class="form-control"> <br><br>

    <smal>mensalidade</smal> <br>
    <input type="number" name="txt_mensalidade" required class="form-control"> <br><br>

    <small>Material</small><br>
    <input type="number" name="txt_material" required class="form-control"> 
    <br><br>

    <div class="d-grid gap-2 col-6 mx-auto">
        <input type="submit" value="Calcular" class="btn btn-primary">
        <input type="reset" value="Limpar" class="btn btn-primary">
    </div>
</form>
<hr>

<?php
if ($_GET) {
    
    echo("<div style='position: relative; margin: auto; width: 500px;'class='alert alert-dark' role='alert'>");
    echo("<h2 style='text-align:center;'>Valor total da mensalidade do aluno</h2>");

    //Recebendo valores digitados no formulário via método GET
    $nome_dg = $_GET['txt_nome'];
    $mensalidade_dg = $_GET['txt_mensalidade'];
    $material_dg = $_GET['txt_material'];
    
    $valor_total_mens = Floatval($mensalidade_dg)+ Floatval($material_dg);
    
    print("Nome: $nome_dg". 
    "<br>Valor total da mensalidade: R$". number_format($valor_total_mens,2,",","."));
   
    echo("</div>");
}
?>
</body>
</html>