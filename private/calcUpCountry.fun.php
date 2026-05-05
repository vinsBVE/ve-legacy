<?php
if(!$SITE_ID && $argv[1]) $SITE_ID = $argv[1];
if(!$SITE_NAME && $argv[2]) $SITE_NAME = $argv[2];

if (! function_exists('UpCountryPrivate')) {
	include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
	function UpCountryPrivate($c)
	{
		if (!$c) $c = "8318";

		$TabID = array();
		$TabID[] = $c;
		if ($c != "8318")
		{
			$query = "Select RefLevelSup from common.Country Where ID = '".$c."'";
			$result = mysql_load_balanced_query($query);
			if ($result && mysql_num_rows($result))
			{
				list($RefLevelSup) = mysql_fetch_row($result);
				$TabTMP = UpCountryPrivate($RefLevelSup);
				for ($i=0;$i < count($TabTMP); $i++)
					$TabID[] = $TabTMP[$i];
			}
		}
		return $TabID;
	}
}
?>
