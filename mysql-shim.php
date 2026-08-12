<?php
// mysql-shim.php — Translates legacy mysql_* calls to mysqli_*
if (!function_exists('mysql_connect')) {
    global $global_mysqli_conn;

	function mysql_connect($host, $user, $password) {
		global $global_mysqli_conn;
		$global_mysqli_conn = mysqli_connect($host, $user, $password);
		if ($global_mysqli_conn) {
			// Match the legacy database character encoding
			mysqli_set_charset($global_mysqli_conn, 'latin1');
			
			// Disables Strict Mode
			mysqli_query($global_mysqli_conn, "SET SESSION sql_mode=''");
		}
		return $global_mysqli_conn;
	}

    function mysql_select_db($dbname) {
        global $global_mysqli_conn;
        return mysqli_select_db($global_mysqli_conn, $dbname);
    }

	function mysql_query($query) {
		global $global_mysqli_conn;
		
		// Automatically strip old hardcoded database prefixes
		$query = str_replace('`a2492840_db`.', '', $query);
		$query = str_replace('a2492840_db.', '', $query);

		return mysqli_query($global_mysqli_conn, $query);
	}

    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        return mysqli_fetch_array($result, $result_type);
    }

    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }

    function mysql_insert_id() {
        global $global_mysqli_conn;
        return mysqli_insert_id($global_mysqli_conn);
    }

    function mysql_error() {
        global $global_mysqli_conn;
        return mysqli_error($global_mysqli_conn);
    }

    function mysql_real_escape_string($string) {
        global $global_mysqli_conn;
        return mysqli_real_escape_string($global_mysqli_conn, $string);
    }
}
?>