<?php
include("config.php");
date_default_timezone_set('America/Sao_Paulo');
 
//Recebendo os dados do formulário
$login = addslashes($_POST["user_login"]);
$pass = addslashes($_POST["user_pass"]);
 
$sql = mysql_query("SELECT * FROM h_users WHERE login = '$login' AND password = '$pass'");
 
if(mysql_num_rows($sql) == 1) {
	$user = mysql_fetch_array($sql);
	//conferindo o login e senha para segurança
	if($login == $user['login']){
		//se entrou, entao o login é igual
		if($pass == $user['password']){
			//se entrou, então a senha também é igual
			$online = "1"; // LOGADO PARA ONLINE
			$usr_id = $user['id'];
            $usr_name = $user['name'];
 
			//criando a sessão
			session_start();
			$_SESSION["usr_id"] = $usr_id;
			$_SESSION["online"] = $online;
            $_SESSION["log_limit"] = 15;
            
            // -- INICIO LOG -- //
                $log_rows = $_SESSION["log_limit"];
                $now  = date("d-m-Y H:i:s");
                $usr = $usr_name;
                $msg = "Administrador se logou no sistema.";
                mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                $last = mysql_insert_id();
                $lmt = $last-$log_rows;
                mysql_query("DELETE FROM h_log WHERE id='$lmt'");
            // -- FIM LOG -- //
 
			//depois que criarmos a sessão, 
                        //vamos redirecionar para a página privada
			header("Location: index.php");
		} else {
			header("Location: log_error.php");
 
		}
	} else {
		header("Location: log_error.php");
	}
}else {
	header("Location: log_error.php");
}
?>