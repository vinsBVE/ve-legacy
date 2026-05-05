<?php

/*
 * This is the controler/frontier class which is used by the "Outsourceurs: récupération des contacts" interface
 * A frontier class is the interface between system and user. It handles display and input.
 *
 * Note: bien qu'en PHP il soit généralement admis qu'il n'y a pas de classes frontières, ce rôle étant habituellement réservé
 * au script PHP en lui-même, on peut vouloir en créer pour des raisons de lisibilité (ce qui est le cas ici) ou de factorisation
 * de code (lorsqu'un visuel est utilisé à plusieurs endroits)
 */
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Country.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/CatCollection.class.php");

class outsourceursRecupContact {


	/*
	 * Retourne les largeurs des colonnes
	 * @return string HTML code
	 */

	 public function getHtml_ColGroup() {
	 	$html="";

	 	$html.='
    <colgroup>
            <col width="120px"/>        <!-- Societe -->
            <col width="60px"/>        <!-- Civilite -->
            <col width="80px"/>        <!-- Prenom -->
            <col width="80px"/>        <!-- Nom -->
            <col width="190px"/>        <!-- Fonction -->
            <col width="80px"/>        <!-- Date confirm -->
            <col width="140px"/>        <!-- Email perso -->
            <col width="80px"/>        <!-- Pays -->
            <col width="20px"/>        <!-- TZ -->
            <col width="70px" />        <!-- Indicatif -->
            <col width="110px"/>        <!-- Tel resp -->
            <col width="110px"/>        <!-- Portable resp -->
            <col width="110px"/>        <!-- Tel general -->
            <col width="110px"/>        <!-- Fax general -->
            <col width="140px"/>        <!-- Email societe -->
            <col width="100px"/>        <!-- CP -->
            <col width="20px"/>         <!-- Lg -->
            <col width="60px"/>        <!-- Commercial -->
            <col width="150px"/>        <!-- Cat Prod -->
            <col width="150px"/>		<!-- dossier -->
            <col width="300px"/>        <!-- Statuts d\'appel -->
            <col width="150px"/>        <!-- Remarque -->
            <col width="50px"/>        <!-- action -->
    </colgroup>
        ';
        return($html);
	 }

    /*
     * Retourne l'entête du tableau
     * @return  string HTML code
     */
	public function getHtml_TableHead($countNotEmptyDataTab) {
		global $SITE_ID;

		$imgUp = '/images_'.$SITE_ID.'/2ai/bullet_arrow_up.png';
		$imgDown = '/images_'.$SITE_ID.'/2ai/bullet_arrow_down.png';

		$totalFiches = $countNotEmptyDataTab['RefFiche'];

		$html='
    <tr id="ligne_entete">
        <td class="tdEntete">
        Societe<br/><span style="color: #00A000">'.$totalFiches.'</span><br/><img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=nom_societe_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=nom_societe_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Civilité<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['MrMme4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['MrMme4'].'</span>
        </td>
        <td class="tdEntete">
        Prénom<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Prenom4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Prenom4'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=prenom_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=prenom_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Nom<br/>
         <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Nom4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Nom4'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=nom_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=nom_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Fonction<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Fontion4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Fontion4'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=fonction_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=fonction_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Date confirm.<br/><img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=date_confirm_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=date_confirm_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Email perso<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Email']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Email'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=email_perso_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=email_perso_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Pays<br/><img   src="'.$imgUp.'"
                        title="Ordre DECROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=pays_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
                <img    src="'.$imgDown.'"
                        title="Ordre CROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=pays_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        TZ<br/><img     src="'.$imgUp.'"
                        title="Ordre DECROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tz_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
                <img    src="'.$imgDown.'"
                        title="Ordre CROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tz_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Indicatif
        </td>
        <td class="tdEntete">
        Téléphone resp<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Telephone4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Telephone4'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tel_resp_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tel_resp_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Tel portable resp<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['TelPortable']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['TelPortable'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=portable_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=portable_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Tel général<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['TelephoneStandard']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['TelephoneStandard'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tel_gen_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=tel_gen_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Fax général<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['Fax4']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['Fax4'].'</span><br/>
                <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=fax_gen_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=fax_gen_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Email société<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['EmailGeneral']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['EmailGeneral'].'</span><br/>
        <img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=email_soc_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=email_soc_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        CP
        </td>
        <td class="tdEntete">
        Lg<br/><img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=lg_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=lg_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Commercial<br/><img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=commercial_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=commercial_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Cat Prod<br/><img 	src="'.$imgUp.'"
						title="Ordre DECROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=cat_prod_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
				<img 	src="'.$imgDown.'"
						title="Ordre CROISSANT"
						onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=cat_prod_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        dossier<br />
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['dossier']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['dossier'].'</span><br/>
        	<img src ="'.$imgUp.'"
        		title="Ordre DECROISSANT"
        		onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=dossier_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        	<img src ="'.$imgDown.'"
        		title="Ordre CROISSANT"
        		onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=dossier_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Statuts&nbsp;d\'appel<br/>
        <span style="color: #D00000">'.($totalFiches-$countNotEmptyDataTab['StatutsDappel']).'</span>&nbsp;<span style="color: #00A000">'.$countNotEmptyDataTab['StatutsDappel'].'</span><br/>
                <img  src="'.$imgUp.'"
                        title="Ordre DECROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=statutsdappel_desc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
                <img    src="'.$imgDown.'"
                        title="Ordre CROISSANT"
                        onclick="document.location.href=\'/restricted/outsourceursRecupContact.php?orderBy=statutsdappel_asc&amp;scrollLeft=\'+document.documentElement.scrollLeft;" />
        </td>
        <td class="tdEntete">
        Remarque
        </td>
        <td class="tdEntete">
        action
        </td>
        </tr>
		';

		return($html);

	}

	/*
	 * Returns a string containing one line of the table (<tr> ...... </tr>)
	 * @param $myAnnoncer
	 * @return string HTML code
	 */
	public function getHtml_TableLine($myAnn,$otherDataRow) {

		static $listeCategories = NULL;

		if( $listeCategories == NULL ) {
			$listeCategories = new CatCollection();
			$listeCategories->loadAllCategories();
		}


		$html='';

		$ID = $myAnn->getAnnouncerID();

		// ------- PRECALCUL: Societe
		$mySociete = str_replace("&","&amp;",$myAnn->getCompanyName());

        // ------- PRECALCUL: Civilité
        $myCivilite = "";
        $actuMrMme = $myAnn->getMainContactGender();
		$CiviliteArray = array("----","M.","Mme","Mr","Ms","Herr","Frau","Sr.","Sra.","Sig.","Sig.ra");
        if($actuMrMme!=null && $actuMrMme!="" && !in_array($actuMrMme,$CiviliteArray) ) {
            $myCivilite .= $actuMrMme."<br/>";
        }

		$myCivilite = '<select id="Civilite_'.$ID.'" autocomplete="off">';
		foreach($CiviliteArray as $civ) {
			$myCivilite .= '<option value="'.($civ == '----' ? '' : $civ).'"';
			if($actuMrMme==$civ) {
				$myCivilite .= ' selected="selected" ';
			}
			$myCivilite .= '>'.$civ.'</option>';
		}
		$myCivilite .= '</select>';

        // ------- PRECALCUL: Fonction
		$FonctionArray = array("----","Responsable communication","Assistante communication","Direction","Directeur commercial","Responsable export");

		$myFonction = "";
		$actuFonction = $myAnn->getMainContactPosition();
		/*if($actuFonction!=null && $actuFonction!="" && !in_array($actuFonction,$FonctionArray) ) {
			$myFonction .= str_replace("&","&amp;",$actuFonction)."<br/>";
		}*/
        $myFonction .= '<input type="text" size="32" id="Fonction_'.$ID.'" value="'.str_replace("&","&amp;",$actuFonction).'">';
		$myFonction .= '<select onchange="if(this.selectedIndex > 0) { document.getElementById(\'Fonction_'.$ID.'\').value = this.value; }">';
		foreach($FonctionArray as $fonction) {
            $myFonction .= '<option value="'.$fonction.'"';
            if($actuFonction==$fonction) {
                $myFonction .= ' selected="selected" ';
            }
            $myFonction .= '>'.$fonction.'</option>';
		}
        $myFonction .= '</select>';

        // ------- PRECALCUL: Date confirmation
        $myDateConfirmation = mb_substr($myAnn->getConfirmationDate(), 0, 10, PROJECT_CHARSET);
        $tsDateConfirmation = strtotime($myAnn->getConfirmationDate());
        if($tsDateConfirmation > strtotime("-180 Day")) {
            $myHidDateConfirmation = '1';
        } else {
        	$myHidDateConfirmation = '0';
        }


        // ------- PRECALCUL: Cat Prod
        // traduction de CatDef en français
        $myCat = $listeCategories->findCatAccordingToName($myAnn->getCategoryName(),$myAnn->getLanguage());
        if($myCat !== NULL) {
            $myCatProd = $myCat->getCatFr();
        } else {
        	$myCatProd = $myAnn->getCategoryName();
        }

        // ------- PRECALCUL: Statuts d'appel
        // ALTER TABLE `Annonceurs` ADD `StatutsDappel` ENUM( 'BARRAGE_SECRETAIRE', 'CAS_PARTICULIER', 'DIALOGUE_IMPOSSIBLE', 'DOUBLON', 'FAUX_NUMERO', 'HORS_CIBLE', 'OK_QUALIFICATION', 'RAPPEL', 'REBUT', 'REFUS_QUALIFICATION', 'REPONDEUR', 'VERIF_CONTACT' ) NULL DEFAULT NULL ;
		if( $otherDataRow['needsVerifContact']=='1' ){
			$tr_class = 'verifTr';
	        $StatutsArray = array(
				0 => "----",
				'VERIF_CONTACT' => 'VerifContact',
				'OK_QUALIFICATION' => 'Ok qualification',
				'REFUS_QUALIF1' => 'Refus Qualif1',
				'REFUS_QUALIF2' => 'Refus Qualif2',
				'CAS_PARTICULIER' => 'Cas particulier',
				'BARRAGE_SECRETAIRE' => 'Barrage secrétaire',
				'HORS_CIBLE' => 'Hors Cible',
				'DIALOGUE_IMPOSSIBLE' => 'Dialogue impossible',
				'REBUT' => 'Rebut (liquidation judiciaire/cessation d activité)',
				'RAPPEL' => 'Rappel',
				'REPONDEUR' => 'Repondeur',
				'EN_ATTENTE' => 'En Attente'
			);
		}
		else{
			$tr_class = 'normalTr';
	        $StatutsArray = array(
				0 => "----",
				'OK_QUALIFICATION' => 'Ok qualification',
				'REFUS_QUALIF1' => 'Refus Qualif1',
				'REFUS_QUALIF2' => 'Refus Qualif2',
				'CAS_PARTICULIER' => 'Cas particulier',
				'BARRAGE_SECRETAIRE' => 'Barrage secrétaire',
				'HORS_CIBLE' => 'Hors Cible',
				'DIALOGUE_IMPOSSIBLE' => 'Dialogue impossible',
				'REBUT' => 'Rebut (liquidation judiciaire/cessation d activité)',
				'RAPPEL' => 'Rappel',
				'REPONDEUR' => 'Repondeur',
				'EN_ATTENTE' => 'En Attente'
			);
		}

        $myStatutsDappel = "";
        $myStatutsDappel .= '<select id="StatutsDappel_'.$ID.'" autocomplete="off">';
        foreach($StatutsArray as $enumKey => $statutTxt) {
        	$myStatutsDappel .= '<option value="'.$enumKey.'"';
            if($myAnn->getStatus()==$enumKey) {
            	$myStatutsDappel .= ' selected="selected" ';
            }
            $myStatutsDappel .= '>'.$statutTxt.'</option>';
        }
        $myStatutsDappel .= '</select>';

        $myDossier = "";
        if( !is_null($myAnn->getFolder()) ) {
        	$myDossier .= $myAnn->getFolder();
        }
		else {
			$myDossier .= "";
		}
		$html .= '
		 	 <tr class="'.$tr_class.'" id="row_tr_'.$ID.'">
		      <td> './*-------Societe-------*/'
		          <a target="_blank" style="color:#0030A0" href="http://'.$myAnn->getWebSite().'">'.$mySociete.'</a><div align="center">('.$ID.')</div>
		      </td>
              <td> './*-------CIVILITE-------*/'
                  '.$myCivilite.'
              </td>
              <td> './*-------PRENOM-------*/'
                  <input type="text" size="11" id="Prenom_'.$ID.'" value="'.$myAnn->getMainContactFirstName().'" autocomplete="off" />
              </td>
              <td> './*-------NOM-------*/'
                  <input type="text" size="11" id="Nom_'.$ID.'" value="'.$myAnn->getMainContactLastName().'" autocomplete="off"/>
              </td>
              <td> './*-------FONCTION-------*/'
                  <input type="text" size="32" id="Fonction_'.$ID.'" value="'.str_replace('&', '&amp;', $myAnn->getMainContactPosition()).'" onfocus="document.getElementById(\'ProposedFunctions_'.$ID.'\').style.display = \'block\';" onblur="setTimeout(function() { document.getElementById(\'ProposedFunctions_'.$ID.'\').style.display = \'none\'; }, 500)" onkeyup="if(this.value.length > 0) { document.getElementById(\'ProposedFunctions_'.$ID.'\').style.display = \'none\'; } else { document.getElementById(\'ProposedFunctions_'.$ID.'\').style.display = \'block\'; }" autocomplete="off" /><br/>
                  <div id="ProposedFunctions_'.$ID.'" class="proposedFunctions">
                  	<a href="#" onclick="document.getElementById(\'Fonction_'.$ID.'\').value = this.innerHTML; document.getElementById(\'Fonction_'.$ID.'\').focus(); this.parentNode.style.display = \'none\'; return false;">Responsable communication</a>
                  	<a href="#" onclick="document.getElementById(\'Fonction_'.$ID.'\').value = this.innerHTML; document.getElementById(\'Fonction_'.$ID.'\').focus(); this.parentNode.style.display = \'none\'; return false;">Assistante communication</a>
                  	<a href="#" onclick="document.getElementById(\'Fonction_'.$ID.'\').value = this.innerHTML; document.getElementById(\'Fonction_'.$ID.'\').focus(); this.parentNode.style.display = \'none\'; return false;">Direction</a>
                  	<a href="#" onclick="document.getElementById(\'Fonction_'.$ID.'\').value = this.innerHTML; document.getElementById(\'Fonction_'.$ID.'\').focus(); this.parentNode.style.display = \'none\'; return false;">Directeur commercial</a>
                  	<a href="#" onclick="document.getElementById(\'Fonction_'.$ID.'\').value = this.innerHTML; document.getElementById(\'Fonction_'.$ID.'\').focus(); this.parentNode.style.display = \'none\'; return false;">Responsable export</a>
                  </div>
              </td>
              <td style="text-align: center"> './*-------Date confirmation-------*/'
                  <span id="DateConfirm_'.$ID.'">'.$myDateConfirmation.'</span>
              </td>
              <td> './*-------EMAIL PERSO-------*/'
                  <input type="text" size="24" id="Email_'.$ID.'" value="'.$myAnn->getMainContactEmail().'" autocomplete="off"/>
              </td>
              <td style="text-align: center"> './*-------Pays-------*/'
                  '.getFullCountryName((int)($myAnn->getCountryID()),"Fr").'
              </td>
              <td style="text-align: center"> './*-------TZ-------*/'
                  '.$myAnn->getTimeZone().'
              </td>
              <td style="text-align: center"> './*-------Indicatif-------*/'
                  '.$otherDataRow['IndicatifTel'].'
              </td>
              <td> './*-------TELEPHONE RESP-------*/'
                  <input type="text" size="17" id="TelResp_'.$ID.'" value="'.$myAnn->getMainContactPhone().'" autocomplete="off" />
              </td>
              <td> './*-------TEL PORTABLE RESP-------*/'
                  <input type="text" size="17" id="TelPortable_'.$ID.'" value="'.$myAnn->getMainContactMobilePhone().'" autocomplete="off" />
              </td>
              <td> './*-------TEL GENERAL-------*/'
                  <input type="text" size="17" id="TelGeneral_'.$ID.'" value="'.$myAnn->getPhone().'" autocomplete="off" />
              </td>
              <td> './*-------FAX GENERAL-------*/'
                  <input type="text" size="17" id="Fax_'.$ID.'" value="'.$myAnn->getMainContactFax().'" autocomplete="off" />
              </td>
              <td> './*-------EMAIL SOCIETE-------*/'
                  <input type="text" size="24" id="EmailGen_'.$ID.'" value="'.$myAnn->getEmail().'" autocomplete="off" />
              </td>
              <td> './*-------Cp-------*/'
                  '.$myAnn->getPostalCode().'
              </td>
              <td> './*-------Langue-------*/'
                  '.$myAnn->getLanguage().'
              </td>
              <td style="text-align: center"> './*-------Commercial-------*/'
                  '.$myAnn->getCommercial().'
              </td>
              <td> './*-------Cat Prod-------*/'
                  '.$myCatProd.'
              </td>
              <td> './*------dossier-----*/'
              		<input type="text" size="24" id="dossier_'.$ID.'" value="'.$myDossier.'" autocomplete="off"/>
              </td>
              <td> './*-------Statuts d appel*/'
                  '.$myStatutsDappel.'
              </td>
              <td>'./*----Remarque----*/'
                    <input type="text" size="24" id="Remarque_'.$ID.'" value="'.$myAnn->getContactRetrievalNote().'" autocomplete="off" />
              </td>
              <td>
					<input type="hidden" id="AssoComFr_'.$ID.'" value="'.$myAnn->getCommercial().'" />
					<input type="hidden" id="StatuTech_'.$ID.'" value="'.$myAnn->getStatuTech().'" />
                    <button type="button" id="button_'.$ID.'" onclick="saveRecupContactLine('.$ID.');return false;">SAVE</button>
              </td>

          </tr>
		';

		return($html);
	}


}

?>
