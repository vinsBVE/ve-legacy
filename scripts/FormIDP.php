<?php

	/**
	* Crée le formulaire utile a l'affichage de la popup de visualisation des IDP
	*/
	function form_idp() {
		?>
		<form name="redirect_form" method="POST" target="_blank">
		<input type="hidden" name="IDV" value="">
		<input type="hidden" name="idvisite" value="">
		<input type="hidden" name="l" value="">
		<input type="hidden" name="c" value="">
		<input type="hidden" name="s" value="">
		<input type="hidden" name="MotCle" value="">
		<input type="hidden" name="RefCat" value="">
		<input type="hidden" name="TypeDem" value="">
		<input type="hidden" name="URL" value="">
		<input type="hidden" name="ID" value="">
		<input type="hidden" name="IDProduit" value="">
		<input type="hidden" name="SourceType" value="">
		<input type="hidden" name="idp_frameset" value="">
		<input type="hidden" name="NomSociete" value="">
		<input type="hidden" name="ignoreIdentif" value="">		
		</form>
		<?
	}

?>
