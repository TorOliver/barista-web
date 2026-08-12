<head>
<?php
include 'head.php';
?>

</head>

<?php
if(!empty($_GET["valor"])){

$conexao=mysql_connect("mysql5.000webhost.com","a7905356_sigusr","wild3108") or die ("Connection attempt error!");
mysql_select_db("a7905356_sigdb") or die ("Database connection error!");

// Executa a instrução SELECT passando o que o usuário digitou
$sql="SELECT * FROM h_search WHERE name LIKE '$_GET[valor]%'";
$resultado=mysql_query($sql) or die (mysql_error());

//Verifica a quantidade de registros retornados
$linhas=mysql_num_rows($resultado);
    if($linhas>0){
// Executa um LOOP para mostrar os nomes das pessoas
echo "<br /><br />
    <table class=\"data\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
    <thead>
        <tr>
        <th style=\"width:10%\">ID</th>
        <th style=\"width:90%\">Nome</th>
        </tr>
    </thead>
    <tbody>";
// Vale lembrar que todos esses resultados serao mostrados dentro da pagina index.html dentro da DIV pagina
    while($row=mysql_fetch_array($resultado)){
        $id=$row['id'];
        $title=utf8_encode($row['name']);
        echo "<tr>
        <td>$id</td>
        <td>$title</td>
        </tr>";
    }
echo "</tbody>
</table>";
    }
    
mysql_close($conexao);
}

//SE NÃO HOUVER VALOR NENHUM NO INPUT DE PESQUISA, EXIBE TODO O CONTEÚDO NA TABELA
if(empty($_GET["valor"])){

$conexao=mysql_connect("mysql5.000webhost.com","a7905356_sigusr","wild3108") or die ("Connection attempt error!");
mysql_select_db("a7905356_sigdb") or die ("Database connection error!");

echo "<br /><br />
    <table class=\"data\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
    <thead>
        <tr>
        <th style=\"width:10%\">ID</th>
        <th style=\"width:90%\">Nome</th>
        </tr>
    </thead>
    <tbody>";
    
$resultado=mysql_query("SELECT * FROM h_search") or die (mysql_error());
    while($row=mysql_fetch_array($resultado)){
        $id=$row['id'];
        $title=utf8_encode($row['name']);
        echo "<tr>
        <td>$id</td>
        <td>$title</td>
        </tr>";
    }
echo "</tbody>
</table>";

mysql_close($conexao);
    }
?>