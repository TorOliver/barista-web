<?php
// Iniciando a sessão com verificação para evitar avisos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config.php");

if (isset($_SESSION['online']) && $_SESSION['online'] == 1) {
    $sql = mysql_query("SELECT * FROM h_users WHERE id = " . intval($_SESSION['usr_id']));
    if (mysql_num_rows($sql)) {
        $user = mysql_fetch_array($sql);
        $_SESSION['name'] = $user['name'];
    }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd"> 
<html> 
<head>
<?php include 'head.php'; ?>

<!-- VERIFICA SE O NOME DA IMAGEM A SER DELETADA FOI RECEBIDO PELO REQUEST -->
<?php 
    $img = isset($_REQUEST["image"]) ? $_REQUEST["image"] : "null";
    
    if ($img != "null") {
        $target_file = "../images/slider/" . basename($img);
        if (is_file($target_file)) {
            unlink($target_file);
            
            // -- INICIO LOG -- //
            $log_rows = isset($_SESSION["log_limit"]) ? $_SESSION["log_limit"] : 15;
            $now  = date("d-m-Y H:i:s");
            $usr = $_SESSION['name'];
            $msg = "Imagem deletada do Slider.";
            mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
            $last = mysql_insert_id();
            $lmt = $last - $log_rows;
            mysql_query("DELETE FROM h_log WHERE id='$lmt'");
            // -- FIM LOG -- //
            
            echo "<script>location.href='slider.php';</script>";
            exit();
        }
    }
?>

<script type="text/javascript">
    function del(img) {
        if (confirm('Deseja realmente apagar a imagem "' + img + '" ?')) {
            document.location = "slider.php?image=" + encodeURIComponent(img);
        }
    }
</script>

<!-- Estilo simples para a área de upload moderna -->
<style type="text/css">
    .upload-box {
        background: #f9f9f9;
        border: 2px dashed #ccc;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .upload-box input[type="file"] {
        margin-bottom: 10px;
    }
    .upload-btn {
        background: #4EA128;
        color: #fff;
        border: none;
        padding: 8px 18px;
        font-weight: bold;
        cursor: pointer;
        border-radius: 3px;
    }
    .upload-btn:disabled {
        background: #aaa;
        cursor: not-allowed;
    }
    #upload_status {
        margin-top: 10px;
        font-weight: bold;
    }
</style>

</head>
<body>
<div class="content_wrapper">

    <?php include 'header.php'; ?>
    <?php include 'left_menu.php'; ?>
    
    <!-- Begin content -->
    <div id="content">
        <div class="inner">
            <br class="clear"/>

            <!-- Begin left column window -->
            <div class="onecolumn">

                <div class="header">
                    <span>Slider</span>
                </div>
                <br class="clear"/>
                <div class="content">
                <?php if (!isset($_GET["action"])) { ?>
                    
                    <!-- HTML5 / AJAX Upload Modernizado -->
                    <div class="upload-box">
                        <label><strong>Fa&ccedil;a aqui o envio das imagens (JPG, PNG, GIF):</strong></label><br/><br/>
                        <form id="ajax_upload_form" enctype="multipart/form-data">
                            <input type="file" name="Filedata" id="file_select" accept="image/jpeg,image/png,image/gif" required />
                            <br/>
                            <button type="submit" id="upload_btn" class="upload-btn">Enviar Imagem</button>
                        </form>
                        <div id="upload_status"></div>
                    </div>
                    
                    <ul class="media_photos">
                    <?php
                        $slider_dir = "../images/slider";
                        if (!is_dir($slider_dir)) {
                            mkdir($slider_dir, 0777, true);
                        }

                        $images = array();
                        if ($handle = opendir($slider_dir)) {
                            while (false !== ($file = readdir($handle))) {
                                if ($file != "." && $file != ".." && $file != "orig" && !is_dir($slider_dir . "/" . $file)) {
                                    $images[] = $file;
                                }
                            }
                            closedir($handle);
                        }
                        natsort($images);
                        
                        foreach ($images as $file) {
                            $imgdir = $slider_dir . "/" . $file;
                    ?>
                            <div class="uploadfyimgs">
                                <?php if (is_file($imgdir)) { ?>
                                    <li>
                                        <a rel="slide" href="<?php echo $imgdir; ?>">
                                            <img src="thumb_makers/thumb_slider.php?file=<?php echo urlencode($file); ?>" border="0" align="middle" width="100" height="100" />
                                        </a>
                                    </li>
                                    <a href="javascript:del('<?php echo addslashes($file); ?>');">
                                        <img class="uploadfyimgsbtn" src="images/icon_delete.png" alt="Excluir" width="16" height="100" class="help" title="Clique aqui para deletar esta imagem."/>
                                    </a>
                                <?php } ?>
                            </div>
                    <?php } ?>
                    </ul>
                    <br class="clear"/>
                <?php } ?>
                </div>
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

<!-- Script de Envio AJAX sem Dependência de Flash -->
<script type="text/javascript">
$(document).ready(function() {
    $('#ajax_upload_form').on('submit', function(e) {
        e.preventDefault();
        
        var fileInput = $('#file_select')[0];
        if (fileInput.files.length === 0) {
            alert('Por favor, selecione uma imagem.');
            return;
        }

        var formData = new FormData(this);
        var $btn = $('#upload_btn');
        var $status = $('#upload_status');

        $btn.prop('disabled', true).text('Enviando...');
        $status.css('color', '#333').text('Processando imagem, aguarde...');

        $.ajax({
            url: 'uploadify/uploadify.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.trim() === '1' || response.trim() === '11') {
                    $status.css('color', 'green').text('Imagem enviada com sucesso! Recarregando...');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    $status.css('color', 'red').text('Resposta do servidor: ' + response);
                    $btn.prop('disabled', false).text('Enviar Imagem');
                }
            },
            error: function(xhr, status, error) {
                $status.css('color', 'red').text('Erro no envio da imagem.');
                $btn.prop('disabled', false).text('Enviar Imagem');
            }
        });
    });
});
</script>
</body>
</html>
<?php
} else {
    header("Location: login.php");
}
?>