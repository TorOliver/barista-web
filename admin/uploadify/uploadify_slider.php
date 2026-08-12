<?php

	sleep(1);
	require_once '/thumb_lib/ThumbLib.inc.php';
    
	/*
	$targetFolder = $_SERVER['DOCUMENT_ROOT']."../../images/slider/$id";
	$handle = opendir($targetFolder);
	while(false !== ($file = readdir($handle))){
		if(($file == ".") or ($file == "..")){
			continue;
		}
		unlink($targetFolder."/".$file);
	}
	*/
	
	if (!empty($_FILES)) {
		$tempFile = $_FILES['Filedata']['tmp_name'];
		//$img=date("d_m_Y_H_i_s")."_".rand(0,1000).".jpg";
		
		$dir=$_SERVER['DOCUMENT_ROOT']."/images/slider/";
		
		$cont=0;
		$handle = opendir($dir);
		while(false !== ($file = readdir($handle))) {
			if ( $file != "." && $file != ".."){
				$cont++;
			}
		}
		$cont++;
		
		$img=$_FILES['Filedata']['name'];
		$img=substr($img,strlen($img)-4,strlen($img));
		
		$img=$cont."_".date("dmYHis")."_".rand(0,1000).$img;
		
		$targetFile = $dir.$img;
		$targetFileThumb = $dir."/0".$img;
		
		move_uploaded_file($tempFile,$targetFile);
		
		$thumb = PhpThumbFactory::create($targetFile);
		$thumb->resize(850, 850);
		$thumb->cropFromCenter(831, 362);
		$thumb->save($targetFileThumb);
		
		unlink($targetFile);
		
		echo str_replace($_SERVER['DOCUMENT_ROOT'],'',$targetFileThumb);
	}
	
	
?>