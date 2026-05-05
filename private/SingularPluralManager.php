<?php
include_once(Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');
include(Application::getPathBeginning().'/scripts/UrlTool.var.php');
include(Application::getPathBeginning().'/scripts/singularPluralConfig.php');
$urlkeys = array_unique(array_merge(array_keys($tabcontexte), array_keys($singularPluralConfig)));
sort($urlkeys);
$places = array('url', 'pagetitle', 'breadcrumb', 'hx');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
		<title>Singular / Plural Manager</title>
		<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js" ></script>
  
		<style type="text/css">
			body{
				font-family:Verdana;
				font-size:10px;
			}
			table{
				border:1px solid grey;
				border-collapse:collapse;
				whidth:100%;
				text-align:center;
			}
			table td,table th {
				width:10%;
				border:1px solid #848484;
				padding:2px;
			}
			.keyname{
				text-align:left;
				cursor:pointer;
			}
		</style>
	</head>	
	<body>
		<strong>Legend:</strong><br />
		<div style="background-color:white;border:1px solid black; display:inline">&nbsp;&nbsp;&nbsp;</div> Uses DEFAULT Values<br />
		<div style="background-color:#DDFFBF;border:1px solid black; display:inline">&nbsp;&nbsp;&nbsp;</div> Uses CONFIG Values<br /><br />
		<table>
			<thead>
				<tr>
					<th rowspan="2">URL Key</th>
					<th colspan="4">Places</th>
				</tr>
				<tr>
					<? foreach($places as $place) :?>
						<th><?=$place?></th>
					<? endforeach; ?>
				</tr>
			</thead>
			<tbody>
			<? foreach($urlkeys as $key) :?>
				<tr<?=(!SingularPluralAccess::isConfigDefault($key))?" style='background-color:#DDFFBF'":""?>>
					<td class="keyname"><?=$key?></td>
					<? foreach($places as $place) :?>
					<td><?=(SingularPluralAccess::isSingular($place, $key))?"SINGULAR":"PLURAL";?></td>
					<? endforeach; ?>
				</tr>
			<? endforeach; ?>
			</tbody>
		</table>
	</body>
	<script type="text/javascript">
		$(function() {
			$('tbody tr').mouseover(function(){
				$(this).css("font-weight", "bold").css("color", "#AF4200");
			}).mouseout(function(){
				$(this).css("font-weight", "normal").css("color", "black");
			});	
		});
	</script>
</html>