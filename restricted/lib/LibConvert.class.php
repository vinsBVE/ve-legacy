<?php
function meter2footAndInche($val){
	$val_metre = $val['m'];
	$nb_inches = $val_metre * 3281;
	$nb_inches = $nb_inches / 1000;
	$nb_inches = $nb_inches * 12;
	$nb_inches = round($nb_inches);
	$inches = $nb_inches % 12;
	$ft = ($nb_inches - $inches) / 12;
	$val_ft = $ft."' ".$inches."\"";
	return $val_ft;
}

function footAndInche2meter($val){
	$val_ft = $val[0];
	$val_inc = $val[1];
	$nb_inc = $val_ft * 12 + $val_inc;
	$val_m = ($nb_inc * 1000) / (3281 * 12);
	$val_m = round($val_m,2);
	return $val_m;
}
?>
