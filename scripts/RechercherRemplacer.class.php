<?php
/**
 * @theme Classe qui permet de rechercher et de remplacer des éléments de texte dans un formulaire
 * recherche les champs type input text ou textarea et remplace l'élément recherché par ce qui est demandé
 *
 */

class RechercherRemplacer{

	var $Form;	//Formulaire sur lequel on fait la recherche
	var $listeChamps; 	//optionel: pour optimiser on peut passer le nom de tous les champs du formulaire
						//(pour éviter au navigateur les tests javascript sur le type de cahque éléments du formulaire)
						//note: je pense qu'on peut continiuer dans ce sens pour récupérer plus de données en php et faire les tests
						//idée: appel ajax qui renvoi la liste des champs à modifier et/ou trouvés
	/**
	 * @theme : constructeur de la classe
	 *
	 * @param string $form= nom du formulaire
	 * @return RechercherRemplacer
	 */
	function RechercherRemplacer($form, $listeChamps=''){
		$this->Form				= $form;
		$this->listeChamps		= $listeChamps;
	}

	/**
	 * @theme fonction qui affiche les éléments nécessaires à la recherche
	 *
	 * @return string : code HTML correspondant
	 *
	 */
	function PrintRecherche(){

		// zone d'aide de la partie admin
		$bAfficheZoneAide = false;
		if (strcmp($this->Form, "modif_multi") == 0)
		{
			// dÚclaration des aides sur le formulaire de recherche
			$bAfficheZoneAide = true;
			$test10=new helpZoneAffichage("modifgroup","recherche","1px solid red");
			$test11=new helpZoneAffichage("modifgroup","remplacerpar","1px solid red");
			$test12=new helpZoneAffichage("modifgroup","btrecherche","1px solid red");
			$test13=new helpZoneAffichage("modifgroup","btremplace","1px solid red");
			$test14=new helpZoneAffichage("modifgroup","btremplacetout","1px solid red");
			$test15=new helpZoneAffichage("modifgroup","btajoutdebut","1px solid red");
			$test16=new helpZoneAffichage("modifgroup","btajoutfin","1px solid red");

			$test17=new helpZoneAffichage("modifgroup","remplacerparajouter","1px solid red");
			$test18=new helpZoneAffichage("modifgroup","listecouleur","1px solid red");
			$test19=new helpZoneAffichage("modifgroup","listelangue","1px solid red");
			$test20=new helpZoneAffichage("modifgroup","listenombre","1px solid red");

		}

		$html="
			<table>
				<tr>
					<td align='right'>
						Rechercher :
					</td>
					<td ";
		if ($bAfficheZoneAide) $html .= $test10->inTheBalise();
		$html .= ">
						<input 	type=\"text\"
								id=\"texte_rech_RechercherRemplacer\"
								value=\"Rechercher\"
								onblur=\"raz_rechercherRemplacer(document.".$this->Form.")\"
								size=\"50\" />
					</td>
				</tr>
				<tr>
					<td  align='right'>
						Remplacer par / Ajouter :
					</td>
					<td ";
		if ($bAfficheZoneAide) $html .= $test17->inTheBalise();
		$html .= ">
								<input type=\"text\" id=\"texte_remp_RechercherRemplacer\" value=\"\" size=\"50\" />
					</td>
				</tr>
				<tr>
					<td  align='right'>
						Couleur pour le surlignage :
					</td>
					<td style='text-align:left;'";
		if ($bAfficheZoneAide) $html .= $test18->inTheBalise();
		$html .= ">
							<select id=\"bgcolor_RechercherRemplacer\">
							<option value=\"red\">rouge</option>
							<option value=\"green\">vert</option>
							<option value=\"yellow\">jaune</option>
						</select>
					</td>
				</tr>
				<tr>
					<td  align='right'>
						Langue :
					</td>
					<td  style='text-align:left;'";
		if ($bAfficheZoneAide) $html .= $test19->inTheBalise();
		$html .= ">
							<select id=\"langue_RechercherRemplacer\" >
							<option value=\"Fr\">Fr</option>
							<option value=\"En\">En</option>
							<option value=\"De\">De</option>
							<option value=\"Es\">Es</option>
							<option value=\"It\">It</option>
							<option value=\"Toutes\" selected=\"selected\">Toutes</option>
						</select>
					</td>
				</tr>
				<tr>
					<td align='right'>
						Nombre :
					</td>
					<td  style='text-align:left;'";
		if ($bAfficheZoneAide) $html .= $test20->inTheBalise();
		$html .= ">
							<select id=\"genre_RechercherRemplacer\" >
							<option value=\"T\" selected=\"selected\">singulier et Pluriel</option>
							<option value=\"Sg\">Singulier</option>
							<option value=\"Pl\">Pluriel</option>
						</select>
					</td>
				</tr>
			</table>
			<br /><br />";
		$html .= "<table cellpadding=\"0\" cellspacing=\"5\" border=\"0\"><tr><td ";
		if ($bAfficheZoneAide) $html .= $test12->inTheBalise();
		$html .= "> ";
		$html .= "<input type=\"button\"
 					value=\"Rechercher\"
					onclick=\"rechercher_rechercherRemplacer(document.".$this->Form.");\" />";
		$html .= "</td><td ";
		if ($bAfficheZoneAide) $html .= $test13->inTheBalise();
		$html .= ">";
		$html .= "<input type=\"button\"
					value=\"Remplacer\"
					onclick=\"remplacer_rechercherRemplacer(document.".$this->Form.")\" />";
		$html .= "</td><td ";
		if ($bAfficheZoneAide) $html .= $test14->inTheBalise();
		$html .= ">";
		$html .= "<input type=\"button\"
					value=\"Remplacer Tous\"
					onclick=\"remplacer_tous_rechercherRemplacer(document.".$this->Form.")\" />";
		$html .= "</td><td ";
		if ($bAfficheZoneAide) $html .= $test15->inTheBalise();
		$html .= ">";
		$html .= "<input type=\"button\"
					value=\"Ajouter au Début\"
					onclick=\"ajouter_rechercherRemplacer(document.".$this->Form.", 'before')\" />";
		$html .= "</td><td ";
		if ($bAfficheZoneAide) $html .= $test16->inTheBalise();
		$html .= ">";
		$html .= "<input type=\"button\"
					value=\"Ajouter à la Fin\"
					onclick=\"ajouter_rechercherRemplacer(document.".$this->Form.", 'after')\" />";
		$html .= "</td></tr></table>";
		//$html.="<input type=\"button\" value=\"Raz\" onclick=\"raz_rechercherRemplacer(document.".$this->Form.")\">";
		return $html;
	}

	function getHtmlHead(){
		$out = '
		<script type="text/javascript" src="/lib/jquery/jquery.js"></script>'."
		<script type='text/javascript'>
			//<![CDATA[
			// function transformant une chaine de caractère en expression reguliere
			function StrToRegExp(text) {
			  if (!arguments.callee.sRE) {
			    var specials = [
			      '/', '.', '*', '+', '?', '|',
			      '(', ')', '[', ']', '{', '}', '\\\\'
			    ];
			    arguments.callee.sRE = new RegExp(
			      '(\\\\' + specials.join('|\\\\') + ')', 'g'
			    );
			  }
			  return text.replace(arguments.callee.sRE, '\\\\$1');
			}

			var var_courante_rechercherRemplacer=0;
			var elem_prec = false;
			var bgcolor='';

			//fonction qui cherche un élément dans un formulaire
			function rechercher_rechercherRemplacer(form){
				filtreLangue = document.getElementById('langue_RechercherRemplacer').value.toLowerCase();
				if(filtreLangue == 'toutes')	filtreLangue = false;

				filtreGenre = document.getElementById('genre_RechercherRemplacer').value.toLowerCase();
				if(filtreGenre == 't') filtreGenre = false;

				elem=getElem_rechercherRemplacer(var_courante_rechercherRemplacer,form);
				if(filtreLangue || filtreGenre){
					while(elem && ((filtreLangue && (elem.id.substr(0,2).toLowerCase()!=filtreLangue)) || (filtreGenre && (elem.id.substr(3,2).toLowerCase()!=filtreGenre)))) {
						var_courante_rechercherRemplacer++;
						elem=getElem_rechercherRemplacer(var_courante_rechercherRemplacer,form);
					}
				}
				if(elem_prec!=false){
					elem_prec.style.background='#FFF';
				}
				if(elem==''){
					alert('Recherche terminée.');
					var_courante_rechercherRemplacer=0;
				}else{
					bgcolor=elem.style.background;
					elem.style.background=getColor_rechercherRemplacer();
					elem.focus();
					elem_prec = elem;
					var_courante_rechercherRemplacer++;
				}
			}

			//fonction qui remplace un élément d'un formulaire par un autre
			function remplacer_rechercherRemplacer(form){
				filtreLangue = document.getElementById('langue_RechercherRemplacer').value.toLowerCase();
				if(filtreLangue == 'toutes')	filtreLangue = false;

				filtreGenre = document.getElementById('genre_RechercherRemplacer').value.toLowerCase();
				if(filtreGenre == 't') filtreGenre = false;

				elem = getElem_rechercherRemplacer(var_courante_rechercherRemplacer,form);
				if(filtreLangue || filtreGenre){
					while(elem && ((filtreLangue && (elem.id.substr(0,2).toLowerCase()!=filtreLangue)) || (filtreGenre && (elem.id.substr(3,2).toLowerCase()!=filtreGenre)))) {
						var_courante_rechercherRemplacer++;
						elem=getElem_rechercherRemplacer(var_courante_rechercherRemplacer,form);
					}
				}
				if(elem==''){
					alert('Fin de la liste atteinte, retour en début de liste');
					var_courante_rechercherRemplacer=0;
				}
				else{
					elem.value = elem.value.replace(document.getElementById('texte_rech_RechercherRemplacer').value, document.getElementById('texte_remp_RechercherRemplacer').value);
					if(var_courante_rechercherRemplacer<form.elements.length){
						var_courante_rechercherRemplacer++;
					}
				}
			}

			//fonction qui remplace tous les éléments d'un formulaire par un autre
			function remplacer_tous_rechercherRemplacer(form){
				filtreLangue = document.getElementById('langue_RechercherRemplacer').value.toLowerCase();
				if(filtreLangue == 'toutes') filtreLangue = false;

				filtreGenre = document.getElementById('genre_RechercherRemplacer').value.toLowerCase();
				if(filtreGenre == 't') filtreGenre = false;

				";
		if($this->listeChamps!=''){
			$i=0;
			$out.= "
				aTester=document.getElementById('texte_rech_RechercherRemplacer').value;
				longueurATester = document.getElementById('texte_remp_RechercherRemplacer').value.length;
				aRemplasser=document.getElementById('texte_remp_RechercherRemplacer').value;

			";
			foreach($this->listeChamps as $champs){
				$out.="
					valeurChamps = form.".$champs.".value;
					index=-1
					j=0;
					while(valeurChamps.indexOf(aTester)>index && j<5 &&
						(!filtreLangue || (form.elements[i].id.substr(0,2).toLowerCase()==filtreLangue)) &&
						(!filtreGenre || (form.elements[i].id.substr(3,2).toLowerCase()==filtreGenre))
					){
						index = valeurChamps.indexOf( aTester )+ longueurATester;
						valeurChamps = valeurChamps.replace(aTester,aRemplasser);
						form.".$champs.".value=valeurChamps;
						j++;
					}";
				$i++;
			}
		}
		else{
			$out.="
				for (i=0; i<form.elements.length; i++){
					if( (form.elements[i].type == 'text') || (form.elements[i].type == 'textarea') ){
						eval_str=form.elements[i].value;
						atester=document.getElementById('texte_rech_RechercherRemplacer').value;
						index=-1
						j=0;
						while(eval_str.indexOf(atester)>index && j<5 &&
							(!filtreLangue || (form.elements[i].id.substr(0,2).toLowerCase()==filtreLangue)) &&
							(!filtreGenre || (form.elements[i].id.substr(3,2).toLowerCase()==filtreGenre))
						){
							index=eval_str.indexOf(atester)+document.getElementById('texte_remp_RechercherRemplacer').value.length;
							form.elements[i].value=eval_str.replace(document.getElementById('texte_rech_RechercherRemplacer').value,document.getElementById('texte_remp_RechercherRemplacer').value);
							eval_str=form.elements[i].value;
							j++;
						}
					}
				}";
		}
			$out .= "
			}

			//fonction qui ajoute un mot avant ou apres les element du formulaire
			//les valeurs vrai ou faux des return servent juste à ne pas faire des return vide
			function ajouter_rechercherRemplacer(form, pos){
				var filtreLangue = document.getElementById('langue_RechercherRemplacer').value.toLowerCase();
				if(filtreLangue == 'toutes') filtreLangue = false;

				var filtreGenre = document.getElementById('genre_RechercherRemplacer').value.toLowerCase();
				if(filtreGenre == 't') filtreGenre = false;

				var aAjouter = document.getElementById('texte_remp_RechercherRemplacer').value;

				for (var i=0; i<form.elements.length; i++){
					if(form.elements[i].type.match(/^text(area)?$/i)){
						// Si on a le filtre langue et qu'il n'est pas validé on ne faire rien
						var faireModif = true;
						if(filtreLangue && form.elements[i].id.substr(0, 2).toLowerCase()!=filtreLangue) {
							faireModif = false;
						}
						// Si on a le filtre genre et qu'il n'est pas validé on ne faire rien
						if(filtreGenre && form.elements[i].id.substr(3, 2).toLowerCase()!=filtreGenre) {
							faireModif = false;
						}

						if(faireModif) {
							switch(pos) {
								case 'before': form.elements[i].value = aAjouter + form.elements[i].value; break;
								case  'after': form.elements[i].value += aAjouter; break;
							}
						}
					}
				}
			}

			//fonction qui réinitialise la recherche
			function raz_rechercherRemplacer(form){
				if(var_courante_rechercherRemplacer>=1){
					elem_prec=getElem_rechercherRemplacer(var_courante_rechercherRemplacer-1,form, false);
					elem.style.background=bgcolor;
				}
				var_courante_rechercherRemplacer=0;
			}

			//fonction qui récupére l'élément à la position num, qui correspond aux critères de recherche
			function getElem_rechercherRemplacer(num,form){
				j=0;
				texteRecherche = document.getElementById('texte_rech_RechercherRemplacer').value;


			";

		if($this->listeChamps!=''){
			$i=0;
			foreach($this->listeChamps as $champs){
				$out.="
					if(form.".$champs.".value.indexOf( texteRecherche )>=0){	if(j==num) return form.".$champs.";	j++;}";
				$i++;
			}
		}
		else{
			$out.="
				for (i=0; i<form.elements.length; i++){
					if(form.elements[i].type.match(/^text(area)?/)){
						if(form.elements[i].value.indexOf( texteRecherche )>=0){
							if(j==num){
								return form.elements[i];
							}
							j++;
						}
					}
				}";
		}
		$out.="
				return '';
			}
			//fonction qui récupère la couleur de surlignage choisie
			function getColor_rechercherRemplacer(){
				var bgcolor = document.getElementById('bgcolor_RechercherRemplacer');
				return bgcolor.options[bgcolor.selectedIndex].value;
			}
			//]]>
			function validate(formname){
				var text = $.makeArray($('form[name=\"'+formname+'\"] :text, form[name=\"'+formname+'\"] textarea'));
				for(var i in text) {
					$(text[i]).val($(text[i]).val().replace(/\s+/g,' ').replace(/^\s+|\s+$/, ''));
					if($(text[i]).attr('id').match(/_Sg_/) && ($(text[i]).val().length > 0) && ($(text[i]).val() == $('#'+$(text[i]).attr('id').replace('Sg', 'Pl')).val())) {
						$(text[i]).focus();
						alert('Singular is similar to Plural for '+$(text[i]).attr('name'));
						return false;
					}
				}
				$('form[name=\"'+formname+'\"]').submit();
			}
		</script>
		";
		return $out;
	}
}

?>
