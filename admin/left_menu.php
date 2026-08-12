<?php
//Iniciando a sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config.php");
if($_SESSION['online'] == 1){
	$sql = mysql_query("SELECT * FROM h_users WHERE id = ".$_SESSION['usr_id']);
	if(mysql_num_rows($sql)){
		$user = mysql_fetch_array($sql);
        $_SESSION['name'] = $user['name'];
    }
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
</head>

	<!-- Begin left panel -->
	<a href="javascript:;" id="show_menu">&raquo;</a>
	<div id="left_menu">
		<a href="javascript:;" id="hide_menu">&laquo;</a>
		<ul id="main_menu">
			<li><a href="index.php"><img src="images/icon_home2.png" alt="" border="0" />Administra&ccedil;&atilde;o</a></li>
            <li>
				<a href=""><img src="images/icon_home.png" alt="" border="0"/>Inicial</a>
				<ul>
                    <li><a href="slider.php">Slider</a></li>
					<li><a href="serv.php">Servi&ccedil;os</a></li>
                    <li><a href="promo.php">Promo&ccedil;&otilde;es</a></li>
				</ul>
			</li>
            <li>
				<a href=""><img src="images/icon_about.gif" alt="" border="0"/>Sobre</a>
				<ul>
                    <li><a href="content.php">Conte&uacute;do</a></li>
					<li><a href="img_about.php">Imagens</a></li>
				</ul>
			</li>
            <li>
				<a href=""><img src="images/coffeecup.png" alt="" border="0"/>Servi&ccedil;os</a>
				<ul>
                    <li><a href="services.php">Conte&uacute;do</a></li>
					<li><a href="items_add.php">Incluir Item</a></li>
                    <li><a href="items.php">Editar Item</a></li>
				</ul>
			</li>
            <li><a href="gallery.php"><img src="images/icon_image.png"/>Galeria</a></li>
            <li><a href="youtube.php"><img src="images/icon_video.png"/>Videos</a></li>
		</ul>
        
		<br class="clear"/>
		
		<!-- Begin left panel calendar -->
		<div id="calendar"></div>
		<!-- End left panel calendar -->
		
	</div>
	<!-- End left panel -->
<?php
}else{
	header("Location: login.php");
}
?>