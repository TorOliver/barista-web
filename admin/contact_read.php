<?php
//Iniciando a sessão
session_start();
include("config.php");
if($_SESSION['online'] == 1){
	$sql = mysql_query("SELECT * FROM h_users WHERE id = ".$_SESSION['usr_id']);
	if(mysql_num_rows($sql)){
		$user = mysql_fetch_array($sql);
        $_SESSION['name'] = $user['name'];
    }
?>
<div id='ajax' style="background:url(images/cbox_msg_ajax.png) center no-repeat #ffffff; height:335px; width:480px; padding:30px 10px;">
<?php
$id_msg=$_GET["id_msg"];

mysql_query("UPDATE `a2492840_db`.`h_contact` SET `readed` = '1' WHERE `h_contact`.`id` ='$id_msg';");

$sql=mysql_query("SELECT * FROM h_contact WHERE id='$id_msg'");
    while($row=mysql_fetch_array($sql)){
        $name=$row['name'];
        $email=$row['email'];
        $phone=$row['phone'];
        $date=$row['date'];
        $subject=$row['subject'];
        $msg=$row['message'];
    }
?>

<form name="form" enctype="multipart/form-data">

<p>
<strong>Nome:</strong><br/>
    <?php echo utf8_encode($name); ?>
</p>

<p>
<strong>E-mail:</strong><br/>
    <?php echo utf8_encode($email); ?>
</p>

<p>
<strong>Telefone:</strong><br/>
    <?php echo $phone; ?>
</p>

<p>
<strong>Data:</strong><br/>
<?php echo $date; ?>
</p>

<p>
<strong>Assunto:</strong><br/>
    <?php echo utf8_encode($subject); ?>
</p>

<br/>

<p>
<strong>Mensagem:</strong><br/>
    <?php echo utf8_encode($msg); ?>
</p>

<br/>

</form>
</div>
<?php
}else{
	header("Location: login.php");
}
?>