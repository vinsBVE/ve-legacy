<?php
include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/Application.class.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
require_once("/home/dirind/www/".$SITE_NAME."/scripts/VirtualExpoEnvironnement.class.php");

$fgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['FGCOLOR_CLAIR'];
$bgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['BGCOLOR_CLAIR'];

$browser = mb_strtolower($_SERVER['HTTP_USER_AGENT'], PROJECT_CHARSET);
if(preg_match("/msie/",$browser)){
	$margin = "margin-top: -2px";
	$border = "3px";
}
else{
	$margin ="";
	$border = "1px";
}
// Test pour éviter une notice php qui pourrait casser la css
if(!isset($l))
    $l = Application::getLanguage();
?>
/**
 * Styles globaux
 */

div{
	margin:auto;
	padding:0px;
	display:block;
}
table{
	margin:auto;
}
img {
	behavior:url("/restricted/pngbehavior.htc");
}
/**
 * Styles spécial nouvelles box
 */
.ContactBox{
	width:842px;
	font-family:verdana,arial,sans-serif;
}
.ContactBox img{
	padding:0px;
	margin:0px;
	display:block;
}
.ContactBox .headBox{
	height:35px;
	width:842px;
	background-image:url('<?php echo("https://".make_url_site($l,"img")."/images_".$SITE_ID."/2ai/contact/")?>dossierdemandes_05.jpg');
	background-color:<?php echo($SITE_FGCOLOR)?>;
	font-weight:bold;
	color:#000000;
	float:left;
	text-align:center;
	font-size:11pt;
	line-height:35px;
	vertical-align:middle;
}
.ContactBox .headBox2{
	width:842px;
	background-color:<?php echo($SITE_FGCOLOR)?>;
	font-weight:normal;
	color:#FFFFFF;
	float:left;
	text-align:justify;
	font-size:8pt;
	vertical-align:middle;
	border-bottom:1px solid #FFFFFF;
}


.ContactBox .piedBtn{
	height:25px;
	background-color:#FFFFFF;
	border-bottom:2px solid #FFFFFF;
	text-align:center;
	float:left;
	width:842px;
}
.ContactBox .coldivhead{
	text-align:center;
	background-color:<?php echo($SITE_FGCOLOR)?>;
	color:#FFFFFF;
	font-size:9pt;
	font-weight:bold;
	height:25px;
	line-height:25px;
	vertical-align:middle;
}
.ContactBox fieldset{
	padding:0px;
	margin:0px;
	padding-top:15px;
	background-color:<?php echo($SITE_BGCOLOR)?>;
	border-top:1px solid #FFFFFF;
	border-bottom:1px solid #FFFFFF;
	border-right:1px solid #FFFFFF;
	border-left:1px solid #FFFFFF;
	height:186px;
}
.ContactBox label{
	font-size:8pt;
	font-family:verdana,arial,sans-serif;
	color:#FFFFFF;
	vertical-align:middle;
	font-weight:bold;
}
.ContactBox input[type="text"] {
	font-size:8pt;
	vertical-align:middle;
	border:1px solid #FFFFFF;
	font-weight:normal;
}
.ContactBox select{
	font-size:8pt;
	vertical-align:middle;
}
.ContactBox form{
	padding:0px;
	margin:0px;
}
.ContactBox table{
	background-color:<?php echo($SITE_BGCOLOR)?>;
}


.ContactBox th{
	font-size:9pt;
	font-weight:bold;
	background-color:<?php echo($SITE_FGCOLOR)?>;
	color:#FFFFFF;
	font-family:verdana,arial,sans-serif;
	height:25px;
}
.ContactBox td{
	font-size:8pt;
	border-bottom:1px solid #FFFFFF;
	color:#FFFFFF;
	font-family:verdana,arial,sans-serif;
	padding-top:10px;
	padding-bottom:10px;
	padding-left:5px;
	text-align:left;
}
.ContactBox button{
	line-height:20px;
	height:25px;
	font-weight:bold;
	vertical-align:middle;
}
.ContactBox button img{
	width:20px;
	height:20px;
	display:inline;
	vertical-align:middle;
}

/**
 * Les styles concernant la fenêtre volante
 */
.windows_jeff{
	width:300px;
	font-family: Trebuchet MS, Lucida Sans Unicode, Arial, sans-serif;
	font-size:0.9em;
	position:absolute;
	overflow:hidden;
	z-index:1000;
	border:1px solid #000000;
}
.windows_jeff_top{
	width:100%;
	height:30px;
	position:relative;
	cursor:move;
	text-align:left;
	font-weight:bold;
	line-height:30px;
	background-color: <?php echo($fgclair)?>;
	background-image:url('<?php echo("https://".make_url_site($l,"img")."/images_".$SITE_ID."/2ai/contact/")?>top_center2.gif');
}
.top_buttons{
	float:right;
	z-index:10;
	width:37px;
	height:30px;
	line-height:30px;
	text-align:right;
}
.windows_jeff_Middle{
	border-left:3px solid <?php echo($fgclair)?>;
}
.windows_jeff_Content{
	border-right:3px solid <?php echo($fgclair)?>;
	background-color:<?php echo($bgclair)?>;
	color:#FFFFFF;
	font-weight:bold;
	text-align:justify;
}
.windows_jeff_bottom{
	border-left: 3px solid <?php echo($fgclair)?>;
	border-right:3px solid <?php echo($fgclair)?>;
	border-bottom: 3px solid <?php echo($fgclair)?>;
	position:relative;
	background-color:#FFFFFF;
}
.windows_jeff_bottom img{
	float:right;
}
.topCenterImage{
	position:absolute;
	left:3px;
	width:5000px;
	height:17px;
}
.resizeImage{
	position:absolute;
	right:1px;
	bottom:1px;
}
.minimizeButton{
	vertical-align:middle;
	cursor:pointer;
}
.closeButton{
	vertical-align:middle;
	margin-left:2px;
	cursor:pointer;
}
.decoDroite{
	vertical-align:middle;
	cursor:pointer;
}
/**
 * cas particulier de l'intérieur d'une fenêtre pour présenter un contact
 */
/**
 * Styles spécial nouvelles box
 */
.DynContactBox{
	//width:843px;
	overflow: hidden;
	width:100%;
	font-family:verdana,arial,sans-serif;
	float:left;
}
.DynContactBox div{
	float:left;
	<?php echo($margin) ?>;
}
.DynContactBox img{
	padding:0px;
	margin:0px;
	display:block;
}
.DynContactBox .piedBtn{
	height:25px;
	background-color:#FFFFFF;
	text-align:right;
	float:left;
	width:842px;
}
.DynContactBox fieldset{
	padding:0px;
	margin:0px;

	border-top:<?php echo($border) ?> solid #FFFFFF;
	border-bottom:1px solid #FFFFFF;
	border-right:1px solid #FFFFFF;
	border-left:1px solid #FFFFFF;

	height:120px;
}
.DynContactBox label{
	font-size:8pt;
	font-family:verdana,arial,sans-serif;
	color:#FFFFFF;
	vertical-align:middle;
	font-weight:bold;
}
.DynContactBox input {
	font-size:8pt;
	vertical-align:middle;
	border:1px solid #FFFFFF;
}
.DynContactBox select{
	font-size:8pt;
	vertical-align:middle;
}
.DynContactBox button{
	line-height:20px;
	height:25px;
	font-weight:bold;
	margin-right:5px;
	vertical-align:middle;
}
.DynContactBox button img{
	width:20px;
	height:20px;
	display:inline;
	vertical-align:middle;
}
.ZonegeoG{
	font-size:8pt;
	margin-left:20px;
	text-align:left;
	width:200px;
	float:left;
}
.ZonegeoG select{
	font-size:8pt;
	width:200px;
}
.ZonegeoD{
	font-size:8pt;
	text-align:left;
	width:200px;
	float:left;
}
.ZonegeoD select{
	font-size:8pt;
	width:200px;
}
.ZonegeoM{
	font-size:8pt;
	text-align:center;
	width:100px;
	float:left;
}
.ZoneSave{
	text-align:center;
	//width:843px;
	width:100%;
	background-color:#FFFFFF;
	float:left;
}
.ZoneSave button{
	height:25px;
	font-weight:bold;
	margin-left:55px;
	width:200px;
}
.ZoneWaiting{
	display:none;
	position:absolute;
	z-index:1;
	top:0px;
	left:0px;
	background-color:#FFFFFF;
	-moz-opacity:0.9;
	opacity: 0.9;
	filter:alpha(opacity=90);
	text-align:center;
	font-size:8pt;
	font-family:verdana,arial,sans serif;
}
.ZoneWainting span{
	-moz-opacity:1;
	opacity: 1;
	filter:alpha(opacity=100);
	color:#000000;
	font-weight:bold;
}
#zonewaiting{
	display:none;
	position:absolute;
	z-index:1;
	top:0px;
	left:0px;
	background-color:#FFFFFF;
	-moz-opacity:0.9;
	opacity: 0.9;
	filter:alpha(opacity=90);
	text-align:center;
	font-size:8pt;
	font-family:verdana,arial,sans serif;
	border:0px;
	margin:0px;
	padding:0px;
}
#zonewainting span{
	-moz-opacity:1;
	opacity: 1;
	filter:alpha(opacity=100);
	color:#000000;
	font-weight:bold;
}
.trClair{
	cursor:pointer;
	background-color:<?php echo($SITE_BGCOLOR)?>;
}
.trClairOver{
	cursor:pointer;
	background-color:#5767D5;
}
.trPasClair{
	cursor:pointer;
	background-color:#980000;
}
.trPasClairOver{
	cursor:pointer;
	background-color:#986565;
}
.footerContactList{
	text-align:center;
}
.footerContactList p{
	display:inline;
	margin:0px;
	padding:0px;
}
.footerContactList img{
	display:inline;
	vertical-align:middle;
	margin-left:5px;
	padding:0px;
}

.form_is_not_set{
	cursor:pointer;
	margin-right:7px;
    /*
	background-color:<?php echo($SITE_BGCOLOR)?>;
	border:1px outset <?php echo($fgclair)?>;
	*/
	padding:1px 2px 1px 2px;
	color:#ffffff;
}

.form_is_set{
	cursor:pointer;
	margin-right:7px;
    /*
	background-color:<?php echo($fgclair)?>;
	border:1px inset <?php echo($SITE_BGCOLOR)?>;
	*/
	padding:1px 2px 1px 2px;
	color:#FF1111;
}

#info_bulle{
	background-color:#FFFFFF;
	border:1px solid #E3E3E3;
	text-align:center;
	font-size:8pt;
	font-family:verdana,arial,sans serif;
}
.img_loupe{
	cursor: pointer;
}
