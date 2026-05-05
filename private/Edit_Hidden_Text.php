<?php
if($hidden_txt_debut && $hidden_txt_fin){
	$regexp_hidden_txt = $hidden_txt_debut.".*".$hidden_txt_fin;
}
elseif($hidden_txt){
	$regexp_hidden_txt = $hidden_txt;
}
if($debut){
	$regexp_hidden_txt = "^".$regexp_hidden_txt;
}
if($fin){
	$regexp_hidden_txt = $regexp_hidden_txt."$";
}
$qu = "Update PDF Set HiddenText = '".addslashes(stripslashes($regexp_hidden_txt))."' Where ID = '".$id."'";
$ru = mysql_load_balanced_query($qu);
if($ru){
	echo "1";
}
else{
	echo "0";
}
?>