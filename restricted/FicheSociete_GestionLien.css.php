<?php
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/Application.class.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
require_once("/home/dirind/www/".$SITE_NAME."/scripts/VirtualExpoEnvironnement.class.php");

$fgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_FGCOLOR'];
$bgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['SITE_BGCOLOR'];

// Test pour éviter une notice php qui pourrait casser la css
if(!isset($l))
    $l = Application::getLanguage();
?>

.div_intro{
	padding: 8px 6px 8px 6px;
	text-align:center;
}

.div_intro td{
	border:0px;
}


.div_redirect{
	padding: 8px 6px 4px 6px;
	margin-left:10px;
}

.div_form{
	padding: 8px 6px 8px 6px;
	margin-left:10px;
}

.bouton_lien_on{
	background-repeat:no-repeat;
	color:#FFFFFF;
	cursor:pointer;
	display:block;
	font-size:10px;
	font-family:Verdana;
	height:35px;
	line-height:12px;
	margin: 5px auto;
	padding-top:5px;
	text-align:center;
	text-decoration:none;
	width:115px;
	background-image:url('http://<?=make_url_site($l,"img")?>/images_<?=$SITE_ID?>/2ai/fond-bouton-demande.gif');
}

.bouton_lien_off{
	background-repeat:no-repeat;
	color:#FFFFFF;
	cursor:pointer;
	display:block;
	font-size:10px;
	font-family:Verdana;
	height:35px;
	line-height:12px;
	margin: 5px auto;
	padding-top:5px;
	text-align:center;
	text-decoration:none;
	width:115px;
	background-image:url('http://<?=make_url_site($l,"img")?>/images_<?=$SITE_ID?>/2ai/fond-bouton-demande-off.gif');
}

.url_lien{
	width:500px;
	top:2px;
	position:relative;
	vertical-align:middle;
	align:center;
}

.prer_visible{
	position:relative;
}

.prer_hidden{
	visibility:hidden;
	position:absolute;
}

.bouton_save{
	height:25px;
	width:200px;
	text-align:center;
	margin-top:20px;
	margin-left:auto;
	margin-right:auto;
	font-family:verdana,arial,sans-serif;
	color:#000000;
	font-weight:bold;
	font-size:10pt;
}

#table_lien{
	width:400px;
	color:#EFEFEF;
	z-index:0;
	height:100%;
	margin:0px;
	padding:0px;
	float:left;
	border:0px;
}

#table_lien th{
	text-align:center;
	padding:0px;
	border-right:1px solid #EFEFEF;
	border-bottom:1px solid #EFEFEF;
}

#table_lien th div{
	margin-top:5px;margin-bottom:5px;
}

#table_lien td{
	text-align:center;
	padding:0px;
	border-right:1px solid #EFEFEF;
	border-bottom:1px solid #EFEFEF;
	vertical-align:middle;
	cursor:pointer;
}


.div_visible{
	background-color:<?php echo($bgclair)?>;
	border: 3px outset <?php echo($fgclair)?>;
	position:absolute;
	/*
	top:250px;
	left:250px;
	*/
	z-index:300;
	width:855px;
}

.div_hidden{
	background-color:<?php echo($bgclair)?>;
	border: 2px groove <?php echo($fgclair)?>;
	position:absolute;
	visibility:hidden;
}


.div_lien_details_hidden{
	margin-top:5px;
	margin-bottom:5px;
	position:absolute;
	visibility:hidden;
}

.div_lien_details {
	background-color:<?php echo($bgclair)?>;
	border:0px;
	padding:5px 2px 5px 2px;
	margin-left:30px;
}

.div_lien_details table{
	margin:8px 10px 8px 10px;
}

.div_lien_details p{
	background-color:<?php echo($bgclair)?>;
	border:0px;
	margin:4px 8px 4px 8px;
	padding:2px 2px 2px 2px;
	line-height:12px;
}

.div_lien_details tr td{
	background-color:<?php echo($bgclair)?>;
	border:0px;
	margin:2px 2px 2px 2px;
	padding:2px 2px 2px 2px;
	height:20px;
}

.div_lien_details input[type="text"]{
	background-color:#FFFFFF;
	margin:2px 2px 2px 2px;
	padding:2px 2px 2px 2px;
	width:500px;
}

.div_lien_details *{
	margin:0px;
	padding:0px;
}

#div_redirect_rdv{
	visibility:hidden;
	position:absolute;
}

#div_form_tel{
	visibility:hidden;
	position:absolute;
}

.div_form{
	margin-top:5px;
	margin-bottom:5px;
}

.div_save{
	text-align:center;
	margin-top:10px;
	margin-bottom:10px;
}

.bouton_save span{
	padding:0px 0px 0px 0px;
	text-align:center;
	vertical-align:top;
	line-height:100%;
}



.accept_notif{
	text-align:center;
        margin:2px 4px 2px 4px;
}

.div_entete{
	background-color:<?php echo($fgclair)?>;
	height:20px;
	line-height:18px;
	padding-left:10px;
	padding-right:2px;
	color:#000000;
}

.div_entete img{
	float:right;
}

#MontDePiete{
	visibility:hidden;
	position:absolute;
}

.pas_visible{
    background-color:#C0C0C0;
	font-size:8pt;
}

.visible{
	font-size:8pt;
}
