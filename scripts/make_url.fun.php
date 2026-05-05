<?
if (! function_exists('get_lc_params')) {

	function get_lc_params()
	{
		$s = "";
		/**
		s'il y a un $l ou $c en GET ou POST qui n'est pas comme celui en COOKIE alors on le garde
		*/
		if( isset($_GET["l"]) && ($_GET["l"] != $_COOKIE["l"]) ) $s .= "&l=".$_GET["l"];
		if( isset($_POST["l"]) && ($_POST["l"] != $_COOKIE["l"]) ) $s .= "&l=".$_POST["l"];
		if( isset($_GET["c"]) && ($_GET["c"] != $_COOKIE["c"]) ) $s .= "&c=".$_GET["c"];
		if( isset($_POST["c"]) && ($_POST["c"] != $_COOKIE["c"]) ) $s .= "&c=".$_POST["c"];

		return $s;
	}
}
?>