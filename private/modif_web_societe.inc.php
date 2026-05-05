<?php
	/**
	 *
	 * Affiche partie coordonnées de la societe
	 *
	 * @param : $site_soc : url du site de la societe
	 * @param : $id_site
	 * @param : $lien_visible : texte du lien visible
	 * @param : $coordonnées : lien vers les coordonnées de la soc
	 *
	 * Appellé (en autre) par \private\modif_web_societe.php
 	 */
	function coordonnees_soc($site_soc,$id_site,$lien_visible,/*$coordonnees,*/$CAD=""){
		$out='';
		$out.='
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr height="30">
				<td align="right" width="20%">
					<font color="blue">Site Web&nbsp;&nbsp;</font>
				</td>
				<td align="left">
					<input type="text" value="'.$site_soc.'" name="site_web" id="site_web" size="70"/>
				</td>
				<td>
					<img 	alt="Verifier l\'adresse web" 
							src="../images_'.$id_site.'/2ai/loupe.gif" 
							style="cursor:pointer" 
							onclick="test_lien()"/>
				</td>
			</tr>
			<tr height="30" >
				<td>&nbsp;</td>
				<td align="left">
					<font color="gray">Lien visible&nbsp;&nbsp;&nbsp;</font>
					<input type="text" value="'.$lien_visible.'" name="lien_visible" size="40"/></td>
				<td>&nbsp;</td>
			</tr>';
		
		if($CAD){
			$out.='
			<tr height="30">
				<td align="right"> CAD</td>
				<td align="left"><input type="text" value="'.$CAD.'" name="CAD" size="70" /></td>
				<td>&nbsp;</td>
			</tr>';
		}
		return $out;
	}
?>
