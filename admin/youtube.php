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
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd"> 
<html> 
<head>
<?php
	include("head.php");
?>

<script language="javascript" type="text/javascript">
<!--
function validate(){
	var urlv=document.form.url.value;

	if (urlv=="") {
		window.alert("Por favor, digite a url do video.");
		document.form.url.focus();
		return false;
	}

	return true;
	document.form.submit()
}
//-->
</script>

<script type="text/javascript">
    function del(id, vid){
        if(confirm('Deseja realmente apagar o video "'+vid+'" ?')){
        document.location = "youtube.php?delete=del&id="+id;
        }
    }
</script>

<?php
function getYoutubeId($url)
{
$url_string = parse_url($url, PHP_URL_QUERY);
parse_str($url_string, $args);
return isset($args['v']) ? $args['v'] : false;
}
?>

</head>
<body>
<div class="content_wrapper">

	<?php
    include 'header.php';
    ?>
	
	<?php
    include 'left_menu.php';
    ?>
    
    <?php
	if(isset($_REQUEST["delete"]) && $_REQUEST["delete"] == "del"){
		$id = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;
		mysql_query("DELETE FROM h_videos WHERE id='$id'");
	}
    ?>
	
	<!-- Begin content -->
	<div id="content">
		<div class="inner">
			<br class="clear"/>

            <!-- Begin left column window -->
			<div class="onecolumn">
					<div class="header">
					<span>Videos</span>
					</div>
					<br class="clear"/>
					<div class="content">
                    <?php
                    	if(!isset($_REQUEST["action"])){
                            $action = "null";
                        }else{
                            $action = $_REQUEST["action"];
                        }
						if($action == "null"){
					?>
                    	<form name="form" method="post" action="?action=edit" enctype="multipart/form-data" onSubmit="return validate()">
                        
                        <p>
							<label>Url:</label><br/>
							<input type="text" id="url" style="width:300px" name="url" /><br />
                            <i>Exemplo: http://www.youtube.com/watch?v=jZkHpNnXLB0</i>
						</p>
                        
                        <br />
                        
                        <p>
							<input type="submit" id="btn_modal" value="Enviar"  />
						</p>
                        
                        </form>
                        <?php
                       	$sql=mysql_query("SELECT * FROM h_videos ORDER BY id ASC");
						$nrows=mysql_num_rows($sql);
						
						if($nrows>0){
							echo "<br /><br />";
						}
						
						while($row=mysql_fetch_array($sql)){
							$id=$row['id'];
							$vid_id=$row['video_id'];
                        ?>
                            <div class="vids">
                                <iframe width="235" height="173" src="http://www.youtube.com/embed/<?php echo $vid_id ?>" frameborder="0"></iframe>
                                <div class="vidslink"><a href="javascript:del(<?php echo $id; ?>, '<?php echo $vid_id; ?>');"><img class="vidsbtn" src="images/icon_delete.png" alt="Excluir" width="16" height="100" class="help" title="Clique aqui para deletar este video."/></a></div>
                            </div>
                        <?php
                        }
                        ?>
                        <br class="clear"/>
                    <?php
						}
						else{
                        
                        $vid = getYoutubeId($_POST['url']);
                        
							
							mysql_query("INSERT INTO h_videos (id, video_id) VALUES ('', '$vid')");
                            
                            // -- INICIO LOG -- //
                            $log_rows = $_SESSION["log_limit"];
                            $now  = date("d-m-Y H:i:s");
                            $usr = $_SESSION['name'];
                            $msg = "Video inserido na &aacute;rea Videos.";
                            mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                            $last = mysql_insert_id();
                            $lmt = $last-$log_rows;
                            mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                            // -- FIM LOG -- //
                            
                            echo "Video Inserido, Redirecionando...";
							echo "<script>location.href='youtube.php';</script>";
							
                            }
					?>   		
                        <br class="clear" />
                    </div>
                    
				<!-- End left column window -->
                
		</div>
		
		<br class="clear"/><br class="clear"/>
		
		
		<!-- Begin footer -->
		<?php include("footer.php"); ?>
		<!-- End footer -->
        
	</div>
	<!-- End content -->
</div>
</div>
</body>
</html>
<?php
}else{
	header("Location: login.php");
}
?>