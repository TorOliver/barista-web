<head>
<?php include 'head.php'; ?>
<link rel="stylesheet" href="css/colorbox.css" />

<script src="colorbox/jquery.colorbox.js"></script>
<script>
$(document).ready(function(){
//Examples of how to assign the ColorBox event to elements
  $(".ajax").colorbox();
});
</script>
</head>
			<!-- End shortcuts -->
            <ul id="shortcut">
    			<li>
                    <a href="index.php" title="Ir para a p&aacute;gina inicial.">
				    <img src="images/shortcut/home.png" alt="home"/><br/>
				    <strong>Inicial</strong>
				    </a>
                </li>
				<li>
                    <a class='ajax' href="myconfigs.php" title="Editar suas configura&ccedil;&otilde;es.">
				    <img src="images/shortcut/setting.png" alt="Configura&ccedil;&otilde;es"/><br/>
				    <strong>Configs</strong>
				    </a>
                </li>
                <li>
                    <a href="contact.php" id="shortcut_contacts" title="Ver mensagens de contato.">
				    <img src="images/shortcut/contacts.png" alt="Contato"/><br/>
				    <strong>Contato</strong>
				    </a>
                </li>
            </ul>
            <!-- Begin shortcuts -->
            
            
            <!-- Begin Loop for the non readed messages -->
            <?php
            $qry=mysql_query("SELECT * FROM h_contact WHERE readed='0'") or die(mysql_error());
            $nrows=@mysql_num_rows($qry);
            
            if($nrows > 0){
            ?>
            <!-- Begin shortcut notification -->
			<div id="shortcut_notifications">
				<span class="notification" rel="shortcut_contacts"><?php echo $nrows ?></span>
			</div>
			<!-- End shortcut noficaton -->
            <?php
            }
            ?>