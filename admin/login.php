<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd"> 
<html> 
<head> 
<?php
	include("head.php");
?>
<script type="text/javascript">
	function validate() {
		var user=document.form.user_login.value;
		var password=document.form.user_pass.value;
		if (user=="") {
			window.alert("Por favor, digite um usuário.");
			document.form.user_login.focus();
			return false;
		}
		if (password=="") {
			window.alert("Por favor, digite uma senha.");
			document.form.user_pass.focus();
			return false;
		}
		return true;
		document.form.submit();
	}
</script>
</head>
<body class="login">

	<!-- Begin login window -->
	<div id="login_wrapper">
		<br class="clear"/>
		<div id="login_top_window">
			<img src="images/blue/top_login_window.png" alt="top window"/>
		</div>
		
		<!-- Begin content -->
		<div id="login_body_window">
			<div class="inner">
				<img src="images/login_logo.png" alt="logo"/>
				<form action="authenticate.php" method="post" id="form" name="form_login" onSubmit="return validate()">
					<p>
						<input type="text" id="username" name="user_login" style="width:285px" title="Usu&aacute;rio"/>
					</p>
					<p>
						<input type="password" id="password" name="user_pass" style="width:285px" title="******"/>
					</p>
					<p style="margin-top:20px">
						<input type="submit" id="submit" name="submit" value="Enviar" class="Login" style="margin-right:5px"/>
					</p>
				</form>
			</div>
		</div>
		<!-- End content -->
		
		<div id="login_footer_window">
			<img src="images/blue/footer_login_window.png" alt="footer window"/>
		</div>
		<div id="login_reflect">
			<img src="images/blue/reflect.png" alt="window reflect"/>
		</div>
	</div>
	<!-- End login window -->
	
</body>
</html>