<?php
if( !defined('__COUNTRY_SELECT_FUN__') ){
	define('__COUNTRY_SELECT_FUN__', 1);
	include_once(Application::getPathBeginning().'/scripts/Translator.php');
	include_once(Application::getPathBeginning().'/scripts/load_balancer.php');
	include_once(Application::getPathBeginning().'/scripts/Country.fun.php');
	function CountrySelect($tab_pays,$langue,$avec_international,$form_name,$select_size=5,$pays_exclu=""){
		$all_countries_options = "";
		$selected_countries_options = "";
		if( $avec_international ) {
			$q = "SELECT C_".$langue." FROM common.`Country` WHERE `ID` = 8318 ";
			$r = mysql_load_balanced_query($q);
			if( $r && list($pays)=mysql_fetch_row($r) ){
				if ($pays_exclu && in_array("8318", $pays_exclu)) continue;
				$all_countries_options .= "<option value='8318'>" . mb_strtoupper($pays, PROJECT_CHARSET) . "</option>\n";
				if(in_array("8318",$tab_pays) ) $selected_countries_options .= "<option value='8318'>".mb_strtoupper($pays, PROJECT_CHARSET)."</option>\n";
			}
		}
		$q = "SELECT ID, C_".$langue." FROM common.`Country` WHERE `RefLevelSup` = 8318 ORDER BY C_".$langue." ASC";
		$r = mysql_load_balanced_query($q);
		while( $r && list($id,$pays)=mysql_fetch_row($r) ){
			if( $pays_exclu && in_array($id,$pays_exclu)) continue;
			$all_countries_options .= "<option value='".$id."'>".$pays."</option>\n";
			if(in_array($id,$tab_pays)) $selected_countries_options .= "<option value='".$id."'>".$pays."</option>\n";
		}
		$all_countries_options .= "<option value=''>---------</option>\n";
		$q = "SELECT ID, C_".$langue." as Nom from common.Country where (Level=0 or ID=70) Order by Nom ASC";
		$r = mysql_load_balanced_query($q);
		while( $r && list($id,$pays)=mysql_fetch_row($r) ){
			if( $pays_exclu && in_array($id,$pays_exclu)) continue;
			$all_countries_options .= "<option value='".$id."'>".$pays."</option>\n";
			if(in_array($id,$tab_pays)) $selected_countries_options .= "<option value='".$id."'>".$pays."</option>\n";
		}
?>
	<script language="javascript" type="text/javascript">
	function add_ZG(){
		destList = document.<?=$form_name?>.ZoneGeoSelected;
		srcList = document.<?=$form_name?>.ZoneGeoAll;
		var len = destList.length;
		for(var i = 0; i < srcList.length; i++) {
			if ((srcList.options[i] != null) && (srcList.options[i].selected) && (srcList.options[i].value!='')) {
				//Check if this value already exist in the destList or not
				//if not then add it otherwise do not add it.
				var found = false;
				for(var count = 0; count < len; count++) {
					if (destList.options[count] != null) {
						if (srcList.options[i].value == destList.options[count].value) {
							found = true;
							break;
						}
					}
				}
				if (found != true) {
					t = srcList.options[i].text;
					v = srcList.options[i].value;
					destList.options[len] = new Option(t,v);
					len++;
				}
		   }
		}
	}

	function del_ZG(){
		var destList = document.<?=$form_name?>.ZoneGeoSelected;
		var len = destList.options.length;
		for(var i = (len-1); i >= 0; i--) {
			if ((destList.options[i] != null) && (destList.options[i].selected == true)) {
				//destList.options[i] = null;
				destList.removeChild(destList.options[i]);
			}
		}
	}
	</script>
	<table border="0" cellspacing="4" cellpadding="0"><tr>
	<td>
		<font size="1" color="#FFFFFF" face="Arial,Helvetica,sans-serif"><?=Translate(551,$langue)?><br></font>
		<select size="<?=$select_size?>" name="ZoneGeoAll" multiple style='font-size:10px;width:200px'><?=$all_countries_options?></select>
	</td>
	<td align='center'>
		<font face="Arial,Helvetica,sans-serif" size="1" color="#FFFFFF"><?=Translate(550,$langue);?><br></font>
		<input type="button" name="add" value="     >>     " onClick="add_ZG();"><br>
		<font face="Arial,Helvetica,sans-serif" size="1" color="#FFFFFF"><?=Translate(178,$langue);?><br></font>
		<input type="button" name="del" value="     <<     " onClick="del_ZG();">
	</td>
	<td>
		<font size="1" color="#FFFFFF" face="Arial,Helvetica,sans-serif"><?=Translate(549,$langue)?><br></font>
		<select size="<?=$select_size?>" name="ZoneGeoSelected" multiple style='font-size:10px;width:200px'><?=$selected_countries_options?></select>
	</td>
	</tr></table>
<?php
	}
}
?>