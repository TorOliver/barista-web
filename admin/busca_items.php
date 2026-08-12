<?php
// Include global configuration and mysql-shim
include("config.php");

// Get search filter value safely
$valor = isset($_GET["valor"]) ? trim($_GET["valor"]) : "";

// Build SQL query based on whether a filter was provided
if (!empty($valor)) {
    $valor_escaped = mysql_real_escape_string($valor);
    $sql_query = "SELECT con.id as id, con.title as title, cat.title as category 
                  FROM h_services_content con, h_services cat 
                  WHERE con.id_service = cat.id AND con.title LIKE '%$valor_escaped%' 
                  ORDER BY category ASC";
} else {
    $sql_query = "SELECT con.id as id, con.title as title, cat.title as category 
                  FROM h_services_content con, h_services cat 
                  WHERE con.id_service = cat.id 
                  ORDER BY category ASC";
}

$qry = mysql_query($sql_query) or die(mysql_error());

// Output table if results are found
if (mysql_num_rows($qry) > 0) {
    echo "<br />
    <table class=\"data\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
    <thead>
    <tr>
    <th style=\"width:55%\">T&iacute;tulo</th>
    <th style=\"width:20%\">Categoria</th>
    <th style=\"width:25%\">A&ccedil;&atilde;o</th>
    </tr>
    </thead>
    <tbody>";

    while ($row = mysql_fetch_array($qry)) {
        $id = $row['id'];
        $title = utf8_encode($row['title']);
        $cat = utf8_encode($row['category']);
        
        echo "<tr>
                <td>$title</td>
                <td>$cat</td>
                <td>
                <a href=\"items_edit.php?id_item=$id\">
                <img src=\"images/icon_edit.png\" alt=\"Editar\" class=\"help\" title=\"Editar\"></a>
                <a href=\"javascript:void(0);\" onclick=\"confirmar($id,'" . addslashes($title) . "');\">
                <img src=\"images/icon_delete.png\" alt=\"Excluir\" class=\"help\" title=\"Excluir\"></a>
                </td>
            </tr>";
    }
    
    echo "</tbody>
    </table>";
} else {
    echo "<br />
    <div class=\"alert_error\">
        <p><img src=\"images/icon_error.png\" alt=\"delete\" class=\"mid_align\" /> Nenhum item encontrado.</p>
    </div>";
}
?>