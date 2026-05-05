<?php
	//recupeartion des entetes
	include "entete.php";
?>

<FORM METHOD="POST" ACTION="Interface.php" name="frmInterface">
	
	<!-- titre -->
	<div align="center">
	<font color="white" size="+2"><i><b>Interface d'execution des requêtes MYSQL</b></i></font></div>
	<br /><br />
  
	<!--Date de recherche -->
    <div align="center">
	<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="<?php echo $SITE_FONTCOLOR;?>" bgcolor="<?php echo $SITE_FGCOLOR;?>"><tr><td>
	<table border="0" width="80%" cellspacing="0" cellpadding="0" bordercolor="<?php echo $SITE_FONTCOLOR;?>" bgcolor="<?php echo $SITE_FGCOLOR;?>">
		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Contexte : </font></td><td>
					<select name="id_contexte" id="id_contexte">
						<option value="">-Choisissez-</option>
						<option value="WWW">WWW</option>
						<option value="ADMIN">ADMIN</option>
						<option value="DEV">DEV</option>
					</select></td>
	    </tr>

		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Chaîne de requête : </font></td><td>
				<textarea name="li_requete" id="li_requete" cols="50" rows="6"></textarea></td>
	    </tr>

		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Loguer requêtes exécutés: </font></td><td>
				<input type="checkbox" name="chk_log" id="chk_log" value=""  onClick="javascript:affecterLogueMode();"/></td>
	    </tr>

		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Exécuter requetes croisées: </font></td><td>
				<input type="checkbox" name="chk_croisee" id="chk_croisee" value="" onClick="javascript:affecterCroisee();"/></td>
	    </tr>
		<tr><td colspan="2" >
			<fieldset><legend><b>Option d'exécution des requêtes</b></legend>
				<table>
				  <tr>
					<td><font color="<?php echo $SITE_FONTCOLOR;?>">Exécution pour chaque serveur: </font></td><td>
				<input type="checkbox" name="chk_serveurs" id="chk_serveurs" value="" onClick="javascript:affecterParcours();"/></td>
				  </tr><tr>
					<td><font color="<?php echo $SITE_FONTCOLOR;?>">Exécuter flush sur serveur: </font></td><td>
				<input type="checkbox" name="chk_flush" id="chk_flush" value="" onClick="javascript:affecterFlush();"/></td>
				  </tr>
				</table>
			</fieldset>

	</td></tr>
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2">&nbsp;</td></tr>
	<tr><td colspan="2"><div align="center"><input type="button" value="&nbsp;Exec&nbsp;" id="valider" name="valider" onclick="javascript:validerForm();"/></div></td></tr>
	</table></td></tr>
	</table>
	</div>
	<input type="hidden" value="0" name="logResult" id="logResult"/>
	<input type="hidden" value="0" name="croise" id="croise"/>
	<input type="hidden" value="0" name="parcoursServeurs" id="parcoursServeurs"/>
	<input type="hidden" value="0" name="flush" id="flush"/>
 </FORM>

 <?php
	//recupeartion des entetes
	include "pied.php";
?>
