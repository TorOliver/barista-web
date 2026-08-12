<?php
//Iniciando a sessão
session_start();
include("config.php");
if($_SESSION['online'] == 1){
	$sql = mysql_query("SELECT * FROM h_users WHERE id = ".$_SESSION['usr_id']);
	if(mysql_num_rows($sql)){
		$user = mysql_fetch_array($sql);
        $usr = $user[1];
        $_SESSION['name'] = $usr;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd"> 
<html> 
<head>
<!-- Website Title --> 
<title>Sigma CMS | Sistema de Administra&ccedil;&atilde;o de Conte&uacute;do</title>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8"> 

<?php
header( 'Content-Type: text/html; charset=utf-8' );
date_default_timezone_set('America/Sao_Paulo');
?>

<!-- Template stylesheet -->
<link href="css/screen.css" rel="stylesheet" type="text/css" media="all">
<link href="css/datepicker.css" rel="stylesheet" type="text/css" media="all">
<link href="css/tipsy.css" rel="stylesheet" type="text/css" media="all">
<link href="js/visualize/visualize.css" rel="stylesheet" type="text/css" media="all">

<!-- Jquery and plugins -->
<script type="text/javascript" src="js/jquery-ui.js"></script>
<script type="text/javascript" src="js/jquery.img.preload.js"></script>
<script type="text/javascript" src="js/hint.js"></script>
<script type="text/javascript" src="js/visualize/jquery.visualize.js"></script>
<script type="text/javascript" src="js/jquery.tipsy.js"></script>
<script type="text/javascript" src="js/custom_green.js"></script>

<!-- SE OCORREU UMA AÇÃO DE EDIÇÃO DOS DADOS DO ADMIN, EXECUTA AS EDIÇÕES NO BD -->
    <?php
	if(isset($_GET['action']) && $_GET['action'] == "editcfg"){
    $name=$_POST["name"];
	$login=$_POST["login"];
	$login=strtolower($login);
	$password=$_POST["password"];
	$password=strtolower($password);
	$email=$_POST["email"];
	$email=strtolower($email);
								
	mysql_query("UPDATE h_users SET name='$name', login='$login', password='$password', email='$email' WHERE id='".$_SESSION["usr_id"]."'");
	$_SESSION["name"]=$name;
    // -- INICIO LOG -- //
        $log_rows = $_SESSION["log_limit"];
        $now  = date("d-m-Y H:i:s");
        $usr = $_SESSION['name'];
        $msg = "Configura&ccedil;&otilde;es do administrador alteradas.";
        mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
        $last = mysql_insert_id();
        $lmt = $last-$log_rows;
        mysql_query("DELETE FROM h_log WHERE id='$lmt'");
        // -- FIM LOG -- //

       	echo "<script>location.href='index.php';</script>";
    }
    ?>
 <!-- SE OCORREU UMA AÇÃO DE EDIÇÃO DOS DADOS DO ADMIN, EXECUTA AS EDIÇÕES NO BD -->
</head>
<body>
<div class="content_wrapper">


    <?php
    include 'header.php';
    ?>
	
	<?php
    include 'left_menu.php';
    ?>
    	
	<!-- Begin content -->
	<div id="content">
    <?php
        include 'shortcut.php';
    ?>
        <div class="inner">
        
        <?php
            include 'log.php';
        ?> 

		<br class="clear"/><br class="clear"/>
		
        </div>
	<!-- End content -->
</div>
</body>
</html>
<?php
    }
}else{
	header("Location: login.php");
}
?>