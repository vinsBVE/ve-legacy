<html>
	<head>
		<title> Générer Récap Commerciaux Date Facture </title>
		<link rel="stylesheet" href="/scripts/global.css.php">
		<script language="javascript">
			function generer_form(){
				document.forms["generateRecap"].elements["generating"].value= "1";
				document.forms["generateRecap"].submit();
			}
		</script>
<?php 
	require_once("/home/dirind/www/".$SITE_NAME."/private/GenererRecapCommerciauxDateFacture.class.php");
	include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/waitSearch.class.php');
	
	$waitSearch = new waitSearch("Exporting data in progress, please wait...");
	$waitSearch->transparance = '80';
	echo $waitSearch->getHtmlHead();
?>
	</head>
	<body bgcolor="<?=$SITE_BGCOLOR?>">
		<form id="generateRecap" method="POST">
			<input type="hidden" value="" id="generating" name="generating">
			<table align="center" style="border-color:#FFFFFF;border-collapse:collapse;color:white;background-color:<?=$SITE_FGCOLOR?>" border="1">
				<tr>
					<td align="center">Générer Récap Commerciaux Date Facture </td>
				</tr>
				<tr>
					<td align="center"><input type="button" onclick="generer_form()" value="Générer"></td>
				</tr>
				<tr>
					<td>
<?php
				if($generating){					
					echo $waitSearch->getHtmlBody();flush();	
					$recap = new GenererRecapCommerciauxDateFacture();
					$recap->GenererTableauRecapCommerciauxDateFacture();
					echo $waitSearch->cacher();					
					if($recap->getErrorMessage()){			
						echo '	</td>
								</tr>
								<tr>
									<td align="center">Some errors in mysql occur, some data might not be exported successfully</td>
								</tr>
								<tr>
									<td align="left">Mysql error(s):<br/>'.$recap->getErrorMessage().'</td>
								</tr>';
					}				
					else{
						echo '	<tr>
									<td align="center">Data exporting done successfully</td>
								</tr>';
					}
				}
?>
			</table>
		</form> 
	</body>
</html>
