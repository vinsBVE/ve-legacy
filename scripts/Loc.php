<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/LocX.inc.php");

$q = "select ID , C_".$l." as C_XX, Level , RefLevelSup from common.Country where 1 order by C_".$l." ASC";
$r = mysql_load_balanced_query($q);
$countries = array();
while( $r && $d=mysql_fetch_assoc($r) ){
	$tmp = array( "ID" => $d["ID"] , "C_XX" => str_replace("'",'&#39;',$d["C_XX"]) , "Level" => $d["Level"] );
	$countries[$d["RefLevelSup"]][] = $tmp;
	if( $d["ID"] == 42 ) $canada = $tmp;
	if( ($_COOKIE['c']!="8318") && ($d["ID"] == $_COOKIE['c']) ) $cStr = $tmp["C_XX"];
}

$__GLOB__->getCSM()->registerStyle('test', '
    .divnav{cursor:pointer;text-align:left;font-weight:bold;font-size:10px;font-family:verdana;color:#000000;background-color:#F7F8FD;border-style:solid;border-width:1px;border-color:#000000;position:absolute;display:none;}
    a{text-decoration:none;color:#000000;}
    a:hover{font-weight:bold;color:'.$SITE_BGCOLOR.';text-decoration:none;}
');

$__GLOB__->getCSM()->registerScriptFile('/scripts/cookies.fun.js');


$__GLOB__->getCSM()->registerHeadVar('activemenu1', null);
$__GLOB__->getCSM()->registerHeadVar('activemenu2', null);

$__GLOB__->getCSM()->registerHeadVar('menu_size', 170);
$__GLOB__->getCSM()->registerHeadVar('menu', array(7));
$__GLOB__->getCSM()->registerHeadVar('over_map', true);

$locfunc = '


for (i=0;i<=6;i++){
	menu[i]= new Image();
}
menu[0].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map.gif";
menu[1].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-as.gif";
menu[2].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-af.gif";
menu[3].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-am.gif";
menu[4].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-na.gif";
menu[5].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-eu.gif";
menu[6].src= "https://'.make_url_site($l,"IMG").'/images_'.$SITE_ID.'/2ai/map-oc.gif";


function LocOK(nom,id){
	document.forms.Loc.country.value = nom;
	document.forms.Loc.c.value = id;
	document.forms.Loc.ok.value = "1";
	hideAll();
}

function show1(nomdiv,event){
	hideAll();
	activemenu1 = document.getElementById(nomdiv);
	activemenu1.style.left = event.clientX - 200;
	activemenu1.style.top =  event.clientY - 100;
	activemenu1.style.width = menu_size;
	activemenu1.style.display = "block";
}

function show2(nomdiv){
	hide2();
	activemenu2 = document.getElementById(nomdiv);
	activemenu2.style.left = parseInt(activemenu1.style.left) + menu_size;
	activemenu2.style.top = parseInt(activemenu1.style.top);
	activemenu2.style.display="block";
}

function hideAll(){
	hide1();
	hide2();
}

function hide1(){
	if (activemenu1 != null) activemenu1.style.display="none";
	activemenu1 = null;
}

function hide2(){
	if (activemenu2 != null) activemenu2.style.display="none";
	activemenu2 = null;
}

function EnregistreInfo (champ, valeur)
{
	pathname = "/";
	myDomain = create_domain();
	var largeExpDate = new Date();
	largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
	SetCookie(champ,valeur,largeExpDate,pathname,myDomain);
}

function Envoyer()
{
	if (document.forms.Loc.ok.value == "-1"){
		alert("'.Translate(369).'");
		return false;
	}
	else{
		EnregistreInfo("c",document.forms.Loc.c.value);
		var old_url_affichage = "'.$old_url_affichage.'?c="+document.forms.Loc.c.value;

		//var truc = (window.parent.Navigation.document.location.href.indexOf("?")==-1)?("?"):("&");

		//window.parent.Navigation.document.location = window.parent.Navigation.document.location + truc + "c=" + document.Loc.c.value;

		window.parent.document.location = "/?c="+document.forms.Loc.c.value;
	}
}

function m_over(idx){
	document.imgMonde.src= menu[idx].src;
}

function m_click(idx, nomdiv,event){
	document.imgMonde.src = menu[idx].src;
	show1(nomdiv,event);
}

function set_over_map(om){
	over_map = om;
}
';

$__GLOB__->getCSM()->registerStartEval('Loc Function', $locfunc);
?>

<br><br>
<center>
<font size=2 color="#000000"><?=Translate(372);?></font><br><br>

<form method="POST" name="Loc">
<input type="hidden" name="c" value="<?= $_COOKIE['c'] ?>">
<input type="hidden" name="l" value="<?=$l?>">
<input type="hidden" name="NoLoc" value="0">
<input type="hidden" name="ok" value="-1">

<map name="mapmonde">
<area shape="poly" coords="149,61,149,52,158,52,149,43,150,40,157,34,162,42,166,38,165,30,175,18,185,18,199,23,232,14,230,6,250,15,310,19,318,19,328,29,324,32,325,44,308,35,314,48,309,54,306,54,304,47,281,44,276,54,256,57,245,48,235,47,227,50,204,44,199,46,198,59,188,59,186,65,175,62,175,57,164,57,159,62,153,64" href="#" onMouseOver="m_over(5)" onClick="m_click(5,'euro',event)" onMouseMove="set_over_map(true)">
<area shape="poly" coords="198,58,197,47,202,44,228,50,233,46,245,45,256,57,275,53,278,45,304,48,306,56,315,51,321,66,304,79,313,104,333,118,326,125,311,129,287,124,276,107,276,93,267,86,259,105,247,94,238,81,225,77,226,67,215,55" href="#" onMouseOver="m_over(1)" onClick="m_click(1,'asie',event)" onMouseMove="set_over_map(true)">
<area shape="poly" coords="181,163,173,138,176,132,170,118,170,110,164,107,149,111,138,96,138,86,152,66,171,64,185,70,199,71,199,66,188,65,195,59,215,59,219,63,217,75,226,81,232,85,217,99,223,100,208,123,208,137,194,161" href="#" onMouseOver="m_over(2)" onClick="m_click(2,'afri',event)" onMouseMove="set_over_map(true)">
<area shape="poly" coords="46,79,21,67,21,58,26,46,22,33,13,33,7,36,2,31,20,20,30,19,53,21,58,15,75,12,75,19,92,7,113,6,96,14,104,23,98,31,106,49,87,53,68,70,67,80,64,80,59,72" onMouseOver="m_over(4)" onClick="m_click(4,'ameno',event)" href="#" onMouseMove="set_over_map(true)">
<area shape="poly" coords="94,191,90,186,89,174,104,149,112,144,118,124,100,115,99,110,83,100,83,89,65,82,54,86,45,86,47,79,23,67,29,83,43,92,65,108,61,123,75,140,79,173,83,188,95,193" onMouseOver="m_over(3)" onClick="m_click(3,'ame',event)" href="#" onMouseMove="set_over_map(true)">
<area shape="poly" coords="292,162,293,146,306,140,313,133,324,131,333,116,344,121,342,130,358,161,351,173,320,176,311,161,299,164" onMouseOver="m_over(6)" onClick="m_click(6,'ocea',event)" href="#" onMouseMove="set_over_map(true)">
</map>
<table border="0" cellpadding="2">
<tr><td><img src="http://<?= make_url_site($l,"IMG") ?>/images_<?= $SITE_ID ?>/2ai/map.gif" name="imgMonde" usemap="#mapmonde" border="0" onMouseOut="this.src='http://<?= make_url_site($l,"IMG") ?>/images_<?= $SITE_ID ?>/2ai/map.gif';set_over_map(false)" onMouseMove="set_over_map(true)"></td></tr>
<tr><td align="center"><input type="text" name="country" size="35" onFocus='document.Loc.country.blur()' style='font-size:smaller;font-weight:bold;text-align:center;border:medium none' value="<?=$cStr?>"></td></tr>
<tr><td align="center"><a href='#' onclick='javascript:Envoyer(); return false;'><img name="enter" alt="<?=Translate(47);?>" src="/images_<?= $SITE_ID ?>/2ai/send-<?=$l?>.gif" border=0></a></td></tr>
</table>

<?
Build_Div($countries , 120 , 40  , 8317 , "euro"  );
Build_Div($countries , 200 , 50  , 387  , "asie"  );
Build_Div($countries , 140 , 110 , 388  , "afri"  );
Build_Div($countries , 50  , 30  , 70   , "ameno" , $canada); // cas special du canada
Build_Div($countries , 30  , 140 , 8334 , "ame"   );
Build_Div($countries , 240 , 150 , 399  , "ocea"  );

?>
</form>
</center>