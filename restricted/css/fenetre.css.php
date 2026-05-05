<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
require_once("/home/dirind/www/".$SITE_NAME."/scripts/VirtualExpoEnvironnement.class.php");

$fgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['FGCOLOR_CLAIR'];
$bgclair = VirtualExpoEnvironnement::$EnvTable[$SITE_ID]['BGCOLOR_CLAIR'];

// Test pour éviter une notice php qui pourrait casser la css
if(!isset($l))
    $l = Application::getLanguage();
?>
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
	height:100%;
	overflow:hidden;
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
	height:0px;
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
