<?php
if(!$SITE_ID && $argv[1]) $SITE_ID = $argv[1];
if(!$SITE_NAME && $argv[2]) $SITE_NAME = $argv[2];

if (! function_exists('DownCountryPrivate')) {
	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	function DownCountryPrivate($c,$level)
	{
		if (!$level) $level = "0";

		$TabID = array();
		$TabID[] = $c;
		if ($level != "0")
		{
			$query = "Select ID,Level from common.Country Where RefLevelSup = '".$c."' ";
			$result = mysql_load_balanced_query($query);
			if ($result && mysql_num_rows($result))
			{
				while(list($ID,$level) = mysql_fetch_row($result)){
					$TabTMP = DownCountryPrivate($ID,$level);
					for ($i=0;$i < Count($TabTMP); $i++)
						$TabID[] = $TabTMP[$i];
				}
			}
		}
		return $TabID;
	}
}
?>
