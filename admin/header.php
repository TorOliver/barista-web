	<!-- Begin header -->
	<div id="header">
		<div id="logo">
			<img src="images/logo.png" alt="logo" />
		</div>
		<div id="account_info">
			<img src="images/icon_online.png" alt="Online" class="mid_align"/>
            <?php
            $qry=mysql_query("SELECT * FROM h_contact WHERE readed='0'") or die(mysql_error());
            $nrows=@mysql_num_rows($qry);
            ?>
            <?php echo utf8_encode("Bem vindo(a) <strong>".$_SESSION['name']."</strong>! (<a href=\"contact.php\">$nrows mensagens não lidas</a>)"); ?> | <a href="logout.php">Sair</a>
		</div>
	</div>
	<!-- End header -->