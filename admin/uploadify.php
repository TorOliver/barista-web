<?php
/*
Uploadify v3.1.0
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
Released under the MIT License <http://www.opensource.org/licenses/mit-license.php> 
*/

// Define a destination

if (!empty($_FILES)) {
    // LIMPA DIRETORIO A CADA AÇÃO DE UPLOAD
    $dir = '../../images/slider/orig/';
    
    // Garante que o diretório exista
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            if (file_exists($dir . $file) && !is_dir($dir . $file)) @unlink($dir . $file);
        }
        closedir($dh);
    }
    
	$tempFile = $_FILES['Filedata']['tmp_name'];
	$folder = "../../images/slider/orig/";
	
	// Validate the file type
	$fileTypes = array('jpg','jpeg','gif','png'); // File extensions
	$fileParts = pathinfo($_FILES['Filedata']['name']);
    
    $img=$_FILES['Filedata']['name'];
	
    $targetFile = $folder.$img;
    
	if (in_array($fileParts['extension'],$fileTypes)) {
    move_uploaded_file($tempFile, $targetFile);
    
    echo '1'; // Important so upload will work on OSX
    
    /*save thumbnail location*/
    $save = "../../images/slider/".md5(time()).".jpg";

    // Magic Begins Here ......

    require "Wide/WideImage.php";

    $image = WideImage::load($targetFile);
    $thumb = $image->resize(900, 430, 'outside', 'any')->crop('center', 'center', 900, 430);

    $thumb->saveToFile($save);

	} else {
		echo 'Tipo de arquivo invalido.';
	}
}
?>