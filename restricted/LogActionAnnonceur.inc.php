<?php
if(Url::ipExterne()){
	die("");
}
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/LogActionAnnonceur.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/helpZone/helpZoneAffichage.class.php");
//On peut afficher les résultats par societe, par utilisateur
$params = array();
/***********************************************************FILTRE*******************************************************************/
if($filtre and !empty($filtre)){
	$params['filtre'] = mb_strtolower($filtre, PROJECT_CHARSET);
}
else{
	$params['filtre'] = 'client-interne-stats';
}
/***********************************************************DATE*********************************************************************/
if($from){						//Si on a un from
	$params['from'] = $from;
	if(!$to){
		$fromArray = preg_split("/[^A-Za-z0-9]/", $from);
		$to=date("d/m/Y",mktime(0,0,0,$fromArray[1]+1,$fromArray[0],$fromArray[2]));
	}
}
elseif($to){					//Si on en a pas mais qu'on a un to => to - 1 mois
	$toArray = preg_split("/[^A-Za-z0-9]/", $to);
	$from=date("d/m/Y",mktime(0,0,0,$toArray[1]-1,$toArray[0],$toArray[2]));
	$params['from'] = $from;

}
else{							//Si ni l'un ni l'autre => sur 1 an
	$to = date("d/m/Y");
	$from=date("d/m/Y",mktime(0,0,0,date("m")-1,date("d"),date("Y")));
	$params['from'] = $from;
}
if($from and $to){
	$params['to'] = $to;
}
/***********************************************************ID SOCIETE****************************************************************/
if($id_societes){
    $id_societes = preg_replace("/[^0-9\-]/", "", $id_societes);
    $params['id_societes'] = $id_societes;
}
/**********************************************************TEMPS***************************************************************/
if($id_temps){
	$params['id_temps'] = (int)$id_temps;
}
/**********************************************************STATUTCOM***************************************************************/
if($statutcom){
	$params['statutcom'] = mb_strtolower($statutcom, PROJECT_CHARSET);
}
/**********************************************************STATUTCOM***************************************************************/
if($statuttech){
	$params['statuttech'] = mb_strtolower($statuttech, PROJECT_CHARSET);
}
/**********************************************************MODIFICATEUR***************************************************************/
if($user){
	$params['user'] = mb_strtolower($user, PROJECT_CHARSET);
}
/*************************************************************ASSOCOM*****************************************************************/
if($asso_com){
	$params['asso_com'] = mb_strtolower($asso_com, PROJECT_CHARSET);
}
/*************************************************************ASSOTECH*****************************************************************/
if($asso_tech){
	$params['asso_tech'] = mb_strtolower($asso_tech, PROJECT_CHARSET);
}
/***********************************************************ORDRE DE TRI**************************************************************/
if($keys){
    $params['keys'] = mb_strtolower($keys, PROJECT_CHARSET);
}
else{
    $params['keys'] = 'date-assoc-assot-soc-user-statut-statuc';
}
$log  = new LogActionAnnonceur($params);
?>
<html>
<head>
<title>Historique Annonceur</title>
<style type="text/css">
body{
	font-family:Verdana;
	font-size:10px;
	padding:0px;
	margin:0px;
}
form{
	padding:0px;
	margin:0px;
}
h1{
	font-size:14px;
}
h1.INTERNE{
	border-top:1px solid #319663;
	border-bottom:1px solid #319663;
	background-color:#D0EEDF;
}
h1.CLIENT{
	border-top:1px solid #395DEF;
	border-bottom:1px solid #395DEF;
	background-color:#CFD8FA;
}
h1.STATS{
	border-top:1px solid #395DEF;
	border-bottom:1px solid #395DEF;
	background-color:#CFD8FA;
}
h2{
	font-size:12px;
	padding-left:10px;
}
h3{
	margin-left:50px;
	font-style:italic;
}
hr{
	margin:0px;
}
.search_table{
	border:none;
}
.search_head td{
	background-color:#DEDEDE;
	border:1px solid #E2E2E2;
	padding:10px;
	font-size:10px;
}
.search_input td{
	border:1px solid #E2E2E2;
	font-size:10px;
	wrap:nowrap;
}
.search_submit{
	background-color:#DEDEDE;
	border:1px solid #E2E2E2;
	padding:10px;
	color:black;
}
.search_submit_hover{
	background-color:#848690;
	border:1px solid #E2E2E2;
	padding:10px;
	color:white;
}
.noborder td{
	border:none;
}
.sortable_green{
	border:1px dotted #319663;
	background-color:#EEFFEE;
}
.sortable_red{
	border:1px dotted #973131;
	background-color:#FFEEEE;
}
.tbl{
	border-collapse:collapse;
	width:100%;
}
.tbl td{
	border:solid 1px #C6C3C6;
	font-size:10px;
	text-align:center;
}
.tbl_noborder{
	border-collapse:collapse;
}
.tbl_noborder td{
	border:solid 1px #C6C3C6;
	border-top:none;
	border-left:none;
	font-size:10px;
	text-align:center;
}
.tbl_head td{
	color:#FFFFFF;
}
.tbl_champ{
	background-color:#E7E7E7;
	width:35px;
}
.tbl_nbs{
	width:140px;
	background-color:#FFFFFF;
	padding-left:0px 2px;
	cursor:pointer;
	-moz-user-select:none;
}
.tbl_row{
	text-align:center;
}
#simuleTitle td{
	font-size:10px;
}
#head{
	cursor:move;
}
#headStats{
	cursor:move;
}
.ancre{
	text-decoration:none;
	border:1px solid grey;
	background-color:#E4E4E4;
	padding:2px;
}
.ancre:hover{
	background-color:#319663;
	color:white;
}
li.purple {
	background-color:#ECF3E1;
	border:1px solid #C5DEA1;
	cursor:move;
	margin:2px;
	padding:2px;
	list-style:decimal;
}
.tableStats{
	margin-left:100px;
	border-collapse:collapse;
}
.tableStats th{
	border:1px solid #C6C3C6;
	background-color:#3159EF;
	color:white;
	font-size:12px;
}
.tableStats td{
	font-size:10px;
	text-align:center;
	border:1px solid #C6C3C6;
}
code{
	border: 1px solid #8C8A8C;
	background-color: #FFFFCE;
	display:block;
	margin-left:15px;
}
</style>
<style type="text/css">@import url(/lib/calendar/css/calendar-win2k-1.css);</style>
<script type="text/javascript" src="/lib/calendar/calendar.js"></script>
<script type="text/javascript" src="/lib/calendar/lang/calendar-fr.js"></script>
<script type="text/javascript" src="/lib/calendar/calendar-setup.js"></script>
<script type="text/javascript" src="/lib/scriptaculous/lib/prototype.js"></script>
<script type="text/javascript" src="/lib/scriptaculous/src/scriptaculous.js"></script>
<script type="text/javascript">
/*********** updateFiltre ********************************************************************/
function updateFiltre(){
	var _result = new Array();
	if($('filtre_client').checked)	_result.push('client');
	if($('filtre_interne').checked)	_result.push('interne');
	if($('filtre_stats').checked)	_result.push('stats');
	$('filtre').value = _result.join('-');
}
/*********** Calendar ************************************************************************/
_canShowCalendar = false;
function selected(cal, date) {
	cal.sel.value = date;
	if (cal.dateClicked && (cal.sel.id == "sel1" || cal.sel.id == "sel3"))
	cal.callCloseHandler();
}
function closeHandler(cal) {
	cal.hide();                        // hide the calendar
	_dynarch_popupCalendar = null;
}
function showCalendar(id, format, showsTime, showsOtherMonths) {
	if(_canShowCalendar){
		var el = $(id);
		if (_dynarch_popupCalendar != null) {
			_dynarch_popupCalendar.hide();                 // so we hide it first.
		}
		else {
			var cal = new Calendar(1, null, selected, closeHandler);
			// uncomment the following line to hide the week numbers
			// cal.weekNumbers = false;
			if (typeof showsTime == "string") {
				cal.showsTime = true;
				cal.time24 = (showsTime == "24");
			}
			if (showsOtherMonths) {
				cal.showsOtherMonths = true;
			}
			_dynarch_popupCalendar = cal;                  // remember it in the global var
			cal.setRange(1900, <?= date("Y") ?>);        // min/max year allowed.
			cal.create();
		}
		_dynarch_popupCalendar.setDateFormat(format);    // set the specified date format
		_dynarch_popupCalendar.parseDate(el.value);      // try to parse the text in field
		_dynarch_popupCalendar.sel = el;                 // inform it what input field we use
		// the reference element that we pass to showAtElement is the button that
		// triggers the calendar.  In this example we align the calendar bottom-right
		// to the button.
		_dynarch_popupCalendar.showAtElement(el, "Br");        // show the calendar
	}
	return false;
}
/*********** Window ****************************************************************************/
var _maxScroll = 1000000000;
function getClientWidth(){
	return parseInt(window.innerWidth || (window.document.documentElement.clientWidth || window.document.body.clientWidth));
}
function getClientHeight(){
	return parseInt(window.innerHeight || (window.document.documentElement.clientHeight || window.document.body.clientHeight));
}
function getScrollTop(){
	return parseInt(document.body.scrollTop);
}
function getTop(id){
	return parseInt($(id).getStyle('top') || $(id).offsetTop);
}
function scrollPage(){
	_headPos = 220;
	_headStatsPos = 100;
<?php
if($CONTEXT=='DEV'){
	echo "$('debug').innerHTML = 'document.body.scrollTop='+document.body.scrollTop;";
}
?>
	if(document.body.scrollTop>_headPos && (document.body.scrollTop+80)<_maxScroll){
		if($('head'))	$('head').style.top = document.body.scrollTop-_headPos;
	}
	else if(document.body.scrollTop>_maxScroll+_headStatsPos){
		if($('headStats'))	$('headStats').style.top = document.body.scrollTop-_maxScroll-_headStatsPos;
	}
}
</script>
<?php
echo $log->objSimuleTitle->getJavascript();
echo(jsAide());
?>
</head>
<body>
<?php
global $__GLOB__;
// affichage du bouton activer / désactiver l'aide
echo helpZoneAffichage::getHtmlBoutonsOnOff();
// déclaration des aides sur les cellules du bandeau haut de recherche
$help1=new helpZoneAffichage("logaction","periode","1px solid red");
$help2=new helpZoneAffichage("logaction","filtresocuser","1px solid red");
$help3=new helpZoneAffichage("logaction","regrouperpar","1px solid red");
$help4=new helpZoneAffichage("logaction","consulrecapddes","1px solid red");
$help5=new helpZoneAffichage("logaction","consuldetails","1px solid red");
$help6=new helpZoneAffichage("logaction","exportddexls","1px solid red");
$help7=new helpZoneAffichage("logaction","exportvisitid","1px solid red");
$__GLOB__->NoteDebug->Calque();
?>
	<br/>
	<a name="TOP"></a>
<?php
echo $log->getRecherche($help1,$help2,$help3);
echo $log->objSimuleTitle->getDiv();
if(!$from){
	die();
}
?>
	<form id="form_histo" method="post">
<?php
if(isset($log->filtre['client'])){
	echo $log->createTabResult('CLIENT');
}
if(isset($log->filtre['interne'])){
	echo $log->createTabResult('INTERNE');
}
?>
		<div id="stopScroll">&nbsp;</div>
<?php
if(isset($log->filtre['stats'])){
	echo('
		<br /><br /><br /><br />
		'.$log->createTabResult('STATS',$help4,$help5,$help6,$help7));
}
?>
	</form>
	<br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
	<br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
	<br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
	<br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
	<br /><br /><br /><br /><br /><br /><br />
<script type="text/javascript">
// <![CDATA[
/* Les listes sortables rouge et verte */
Sortable.create("regroup",
	{dropOnEmpty:true,containment:["regroup", "regroup_no"],constraint:false,onUpdate: function(container){
			var serialize=Sortable.serialize(container.id);
			for(var i=0; i<7; i++){
				serialize = serialize.replace("regroup[]=", "");
				serialize = serialize.replace("&", "-");
			}
			document.getElementById("keys").value = serialize;
		}
	}
);
Sortable.create("regroup_no", {dropOnEmpty:true,containment:["regroup","regroup_no"],constraint:false});
if($('head'))		new Draggable("head", {constraint:"vertical"});
if($('headStats'))	new Draggable("headStats", {constraint:"vertical"});
_maxScroll = $('stopScroll').offsetTop;
// ]]>
_canShowCalendar = true;
</script>
<?php
$__GLOB__->NoteDebug->Affiche();
//Fermeture du script de la zone d'aide
echo(initAide(false));
?>
</body>
</html>
