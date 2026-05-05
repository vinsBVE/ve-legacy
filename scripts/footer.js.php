<? 
header("Content-Type: application/x-javascript"); 
?>
var fin_html = "";
var in_frame = false;
if( parent && (typeof(parent.Pub)!='undefined') ) in_frame = true;

if( !in_frame <? if($test_popup) echo " && window.name != 'popup'"; ?>) {
	fin_html = "</div>";
<?
if( $wait && stristr($_SERVER['HTTP_USER_AGENT'], "MSIE") ){	
?>
	if(document.getElementById('waitsearch')){
		document.getElementById('waitsearch').style.display = 'none';
	}
<?
}		
?>
}
else if( window.name=='Affichage' && wait=='FORCE'){ /* frame principale et forcer la wait page */
<? 
if( $wait && stristr($_SERVER['HTTP_USER_AGENT'], "MSIE") ){ 
?>
	if(document.getElementById('waitsearch')){
		document.getElementById('waitsearch').style.display = 'none';
	}
<? 
} 
?>
}