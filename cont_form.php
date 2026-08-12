<head>
<?php date_default_timezone_set('America/Sao_Paulo'); ?>
<script language="javascript" src="script.js" type="text/javascript"></script>

<script language="javascript" type="text/javascript">
<!--
function validate(){
	var name=document.form.Fname.value;
	var email=document.form.Femail.value;
	var phone=document.form.Fphone.value;
	var subject=document.form.Fsubject.value;
	var msg=document.form.Fmsg.value;
	
	if (name=="") {
		window.alert("Por favor, digite o seu nome.");
		document.form.Fname.focus();
		return false;
	}
	if (email=="") {
		window.alert("Por favor, digite o seu e-mail.");
		document.form.Femail.focus();
		return false;
	}
    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        window.alert("E-mail invalido, digite corretamente.");
        document.form.Femail.focus();
        return false;
	}
	if (phone=="") {
		window.alert("Por favor, digite o seu telefone.");
		document.form.Fphone.focus();
		return false;
	}
	if (subject=="") {
		window.alert("Por favor, digite o assunto da mensagem.");
		document.form.Fsubject.focus();
		return false;
	}
	if (msg=="") {
		window.alert("Por favor, digite a mensagem.");
		document.form.Fmsg.focus();
		return false;
	}
	
	return true;
	document.form.submit();
}
//-->
</script>
</head>
			<aside>
				<h2>Contato</h2>
				<p><strong>Barista Caf&eacute;</strong><br>
				Rua 15 de Novembro, 36, Central Parque - Sorocaba / SP<br>
				Fone: (15) 5555.2222 / 1111.3333<br>
				Mobile: +353 85 7724255</p>
                <?php
                    $action=@$_REQUEST["action"];
                    if(!$action){
                ?>
				<form name="form" method="post" action="?action=send" enctype="multipart/form-data" onsubmit="return validate()">
					<ul>
						<li>
							<label>Nome:</label>
							<input type="text" id="Fname" name="Fname" maxlength="200" />
						</li>
						<li>
							<label>Telefone:</label>
							<input type="text" id="Fphone" name="Fphone" maxlength="30" />
						</li>
						<li>
							<label>Email:</label>
							<input type="text" id="Femail" name="Femail" maxlength="200" />
						</li>
						<li>
							<label>Assunto:</label>
							<input type="text" id="Fsubject" name="Fsubject" maxlength="100" />
						</li>
						<li>
							<label>Mensagem:</label>
							<textarea name="Fmsg" id="Fmsg"></textarea>
						</li>
						<li>
							<input type="submit" value="Send" />
						</li>
					</ul>
				</form>
                
<?php
}else{
$Fname=utf8_decode($_POST['Fname']);
$Femail=utf8_decode($_POST['Femail']);
$Fphone=$_POST['Fphone'];
$Fsubject=utf8_decode($_POST['Fsubject']);
$Fmsg=utf8_decode($_POST['Fmsg']);
$date  = date("d-m-Y H:i:s");

mysql_query("INSERT INTO h_contact (id, name, email, phone, subject, message, date, readed) VALUES ('', '$Fname', '$Femail', '$Fphone', '$Fsubject', '$Fmsg', '$date', '0')");

echo "Mensagem enviada com sucesso. Redirecionando...";
echo "<script>location.href='contact.php';</script>";

/**
 * $para="victorguilhermeo@gmail.com";

 * $assunto="Contato - Cafeteria";
 * $headers = "From:Cafeteria<victorguilhermeo@gmail.com>\nReply-To:$Femail\nContent-Type:text/html";
 * 								
 * $msg="<font style=\"font:12px Arial;\">
 * Mensagem automatica, enviada devido ao preenchimento de um formulário de contato no site.<br /><br />
 * Nome: <strong>$Fname</strong><br />
 * Telefone: <strong>$Fphone</strong><br />
 * E-mail: <strong>$Femail</strong><br />
 * Assunto: <strong>$Fsubject</strong><br />
 * Mensagem: <strong>$Fmsg</strong><br />";
 * 								
 * if(mail($para, $assunto, $msg, $headers)){
 * echo "<script>window.alert('Mensagem enviada com sucesso.');</script>";
 * echo "<script>location.href='contact.php';</script>";
 * }else{
 * echo "<script>window.alert('Erro no envio da mensagem, tente novamente.');</script>";
 * echo "<script>location.href='contact.php';</script>";
 * }
 */
}
?>
				<div class="clear"></div>
			</aside>