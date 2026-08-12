<?php
/*
Uploadify v3.1.0
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
Released under the MIT License <http://www.opensource.org/licenses/mit-license.php> 
*/

// Define a destination

if (!empty($_FILES)) {
	$tempFile = $_FILES['Filedata']['tmp_name'];
	$folder = $_SERVER['DOCUMENT_ROOT']."/images/gallery/";
	$targetFile = rtrim($targetPath,'/') . '/' . $_FILES['Filedata']['name'];
	
	// Validate the file type
	$fileTypes = array('jpg','jpeg','gif','png'); // File extensions
	$fileParts = pathinfo($_FILES['Filedata']['name']);
	
	if (in_array($fileParts['extension'],$fileTypes)) {
        move_uploaded_file($_FILES['Filedata']['tmp_name'], "$folder/".$_FILES['Filedata']['name']);
        
    	echo '1'; // Important so upload will work on OSX

	} else {
		echo 'Tipo de arquivo invalido.';
	}
}
?>