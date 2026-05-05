<?php
/**
 * @desc this interface to detect our link on partners page.
 *  verify that our link is always active and that link of partner exists always.
 * @author Skyo
 *
 */
include_once ("/home/dirind/www/" . $SITE_NAME . "/scripts/See.inc.php");
include_once ("/home/dirind/www/" . $SITE_NAME . "/scripts/utils.fun.php");
include_once ("/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php");
include_once ("/home/dirind/www/" . $SITE_NAME . "/restricted/helpZone/helpZoneAffichage.class.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
       "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitionnal.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Verification des liens avec les partenaires</title>
<style type="text/css">
body {
	background-color: <?=$SITE_BGCOLOR?>;
	font-family: verdana;
}

table {
	background-color: #FFFFFF;
	font-family: verdana;
	font-size: 12px;
	margin: auto;
	width: 80%;
	border: 1px solid black;
}

tr {
	border: 1px solid black;
}

th {
	background-color: <?= $SITE_FGCOLOR;?>
}

.redRow {
	background-color: red;
}

td {
	background-color:#F0F0F0;
	padding: 2px, 5px;
}

td.id {
	text-align: center;
}

td.DateLastVerif {
	text-align: center;
}

a {
	color: #0000ff;
	text-decoration: none;
	font-size: 11px;
}

a:hover {
	color: <?= $SITE_FGCOLOR;?>
}

h1 {
	background-color: #EEEEEE;
	color: #3246C8;
	margin: 0 0 30px 0;
	width: 80%;
}
</style>
<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
<script type="text/javascript"><!--
	var line = "||" ;
	var amount = "||";
	var counter = 0;
	function verify(){
		var progress_bar = document.getElementById("progressBar");
		var button = document.getElementById("Verify");
		counter =0;
		button.disabled = true;
		clear();

		loading ='<form name=loading><font face=arial color=white size=2>loading...<\/font>';
		loading +='<input style="padding-right: 0px; padding-left: 0px; font-weight: bolder; padding-bottom: 0px; color: green; border-top-style: none; padding-top: 0px; font-family: arial; border-right-style: none; border-left-style: none; background-color: white; border-bottom-style: none" size=46 name=chart><\/form>';
		progress_bar.innerHTML = loading;
		progress_bar.style.visibility = "visible"
		int=setInterval("load()",50)

		var url="partnerUsefulLinkVerification.ajax.php?task=create";
		xmlhttp_supp = xmlhttp_gen();
		xmlhttp_supp.open("GET",url,true);
		xmlhttp_supp.onreadystatechange = function(){
			if (xmlhttp_supp.readyState == 4) {
				if (xmlhttp_supp.status == 200) {
					ids = xmlhttp_supp.responseText;
					document.arr = ids.split(",");
					document.len = document.arr.length;
					pollServer();

				}

			}
		}
		xmlhttp_supp.send(null);
	}

	function clear(){
		var content=document.getElementById("list");
		var rows=content.getElementsByTagName("tr");
		for(var i=rows.length -1; i >=0; i--){
			content.deleteRow(i);
		}
	}
	function pollServer(){
		var arr = document.arr;
		id = arr[counter];
		var url="partnerUsefulLinkVerification.ajax.php?id="+id;
		xmlhttp = xmlhttp_gen();
		xmlhttp.open("GET",url,true);
		xmlhttp.onreadystatechange = function() {
			if (xmlhttp.readyState == 4) {
				var str = xmlhttp.responseText;
				eval(str);
				pollcallback(array);
			}
		}
		xmlhttp.send(null);

	}
	function pollcallback(array){
		var id = array[0];
		var name = array[1];
		var linkP = array[2];
		var linkDI = array[3];
		var DateLastVerif = array[4];
		var linkStatus = array[5];
		var row = document.createElement("tr");
		/*
		if (linkStatus !=0){
			row.setAttribute("class","redRow");
			row.setAttribute("className","redRow");
		}
		*/
		row.appendChild(createCellWithText(id,"id"));
		row.appendChild(createCellWithText(name,"name"));
		row.appendChild(createCellWithLink(linkP,linkStatus,"linkP"));
		row.appendChild(createCellWithLink(linkDI,linkStatus,"linkDI"));

		row.appendChild(createCellWithText(DateLastVerif,"DateLastVerif"));
		document.getElementById("list").appendChild(row);
		amount="||";
		counter ++;
		document.getElementById("cunt").innerHTML= counter;
		if(counter<document.len){
			pollServer();
		}else{
			counter =0;
			document.getElementById("progressBar").style.visibility = "hidden";
			document.getElementById("Verify").disabled = false;
			int=window.clearInterval(int);

		}
	}
	function createCellWithText(text,className) {
		var cell = document.createElement("td");
		cell.setAttribute("class",className);
		cell.setAttribute("className",className);
		cell.appendChild(document.createTextNode(text));
		return cell;
	}
	function createCellWithLink(text,linkStatus,className) {
		var magnifier = "/images_<?=$SITE_ID;?>/2ai/loupe.gif";
		var del = "/images_<?=$SITE_ID;?>/2ai/del-ico.gif";
		var img = document.createElement("img");
		img.setAttribute("align","right");
		img.setAttribute("border",0);
		img.setAttribute("src",magnifier);
		var a = document.createElement("a");
		a.setAttribute("target","_blank");
		a.setAttribute("href","http://"+text);
		a.appendChild(img);
		var cell = document.createElement("td");
		if(className =="linkP" && linkStatus<5 && linkStatus>0){
			cell.setAttribute("class","redRow");
			cell.setAttribute("className","redRow");
		}
		else if(className =="linkDI" && (linkStatus>5)){
			cell.setAttribute("class","redRow");
			cell.setAttribute("className","redRow");
		}
		else{
			cell.setAttribute("class",className);
			cell.setAttribute("className",className);
		}
		cell.appendChild(document.createTextNode(text));
		cell.appendChild(a);
		return cell;
	}



	function load(){
		amount =amount + line;
		document.loading.chart.value=amount;
		if(amount.length>100){
			amount="||";
		}
	}
--></script>
</head>
<body>
<center>
<h1>Verification des liens avec les partenaires</h1>
<input id="Verify" type='button' value='Verify'
	onclick='javascript:verify()' /><br />
<span style="margin: 10px auto; color: white"><span id="cunt">0</span>
Results</span>
<table border="0">
	<thead>
		<tr>
			<th width="5%">ID</th>
			<th width="20%">Name</th>
			<th width="35%">Link of partner</th>
			<th width="35%">link to <?=$SITE_LABEL?></th>
			<th width="5%">Last Verification</th>
		</tr>
	</thead>
	<tbody id="list"></tbody>
	<tfoot id="footer"></tfoot>
</table>
<div id="progressBar" style="padding: 2px; visibility: hidden"></div>
</center>
</body>
</html>