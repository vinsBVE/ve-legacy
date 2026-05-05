<?php
function Build_Div($countries,$x,$y,$RefLevelSup,$Nom,$exception=""){
	global $SITE_BGCOLOR;
?>
	<div class='divnav' onMouseMove="set_over_map(true)" onMouseOut="set_over_map(false)" id='<?=$Nom?>' style='top:<?=$y?>px;left:<?=$x?>px;z-index:2'>
<?  
	if( $exception ) {
?>
		<a onMouseOver="hide2()" href='javascript:LocOK("<?=$exception["C_XX"]?>",<?=$exception["ID"]?>);'>&nbsp;<?=$exception["C_XX"]?>&nbsp;</a><br>
<?
	}
	
	$aff = array();
	for($i=0;$i<count($countries[$RefLevelSup]);$i++){
		$p = $countries[$RefLevelSup][$i];
		if ($p["Level"] == "0"){
?>
			<a href='javascript:LocOK("<?=$p["C_XX"]?>",<?=$p["ID"]?>);'>&nbsp;<?=$p["C_XX"]?>&nbsp;</a><br>
<?
		}
		else {
?>
			<a href="#" onMouseOver="show2('c<?=$p["ID"]?>');">&nbsp;<?=$p["C_XX"]?>&nbsp;</a><br>
<?
			$aff[] = $p["ID"];
		}
	}
  
?>
	</div>
<?
	$x = $x + 130;
	for($i=0;$i<count($aff);$i++){
		Build_Div($countries, $x+130 , $y , $aff[$i] , "c".$aff[$i]);
	}
}
?>
