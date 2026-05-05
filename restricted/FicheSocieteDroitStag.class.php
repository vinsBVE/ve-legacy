<?php
include_once(Application::getPathBeginning(). '/restricted/AbstractFicheSociete.class.php');
include_once(Application::getPathBeginning(). '/restricted/simuleTitle.class.php');
include_once(Application::getPathBeginning(). '/const/input.const.php');
/**
 * Classe AbstractFicheSociete
 *
 * classe mère décrivant les fiche société stagiaires et commerciales. \n
 * Notes: <br/>
 * 1
 * Toute méthode du type getHtml_Xxx() doit être déclarée (à vide ou non) dans la classe mère et rajoutée dans la méthode
 * getHtml().
 * La méthode getHtml() peut être redéfinie ici si on désire utiliser un ordre d'appel différent que celui défini
 * dans la classe mère
 *
 */
class FicheSocieteDroitStag extends AbstractFicheSociete{
	var $largeurPage = "1200";
	function FicheSocieteDroitStag($s, $w, $page_id=false){
		parent::AbstractFicheSociete($s, $w, $page_id);
        $this->objSimuleTitle = new simuleTitle("dégradé", '1px solid '.$this->SITE_FGCOLOR, 400);
	}
	/**
	 * retourne le code html spécifique à droit stagiaire de la partie HEAD du document html
	 * (méthode appellée par getHtmlHead de la classe mère)
	 */
	function getSpecificHtmlHead(){
		//gestion des arrondis des div
		$divArr = new divArrondie(array('divProduits',
										'divGestionKwRef',
										'divAnnonceurDegrade'));
		$divArr->getHtmlHead();
		//les titles flottant
		$this->objSimuleTitle->getJavascript();
		//le message appellé quand on clique sur la fiche alors qu'elle est bloquée
		$out = '
		//<![CDATA[
		function testClic(){
			alert("Des modifications ont été entamées. Veuillez faire valider ces modifications pour débloquer la fiche");
		}
		//]]>';
		$this->objGlob->getCSM()->registerStartEval('FicheSocieteDroitStag.getSpecifiqueHead', $out);
		$out = '
		    .ContactBox{
		        left:200px;
		    }

			#KWRefArray, #KWRefArray table {
				border-spacing: 0px;
				border-collapse: collapse;
				background-color: #FFFFFF;
				border: #C0C0C0 1px solid;
			}
			#KWRefArray th {
				font-size: 8pt;
				text-align: center;
				background-color: #F3F3F3;
				border: #C0C0C0 1px solid;
			}
			#KWRefArray td {
				vertical-align: middle;
				line-height: 150%;
			}
			#KWRefArray .kwrPos {
				width: 50px;
				text-align: center;
				background-color: #F3F3F3;
				border-left: #C0C0C0 1px solid;
				border-right: #C0C0C0 1px solid;
			}
			#KWRefArray .kwrPos a {
				text-decoration: none;
			}
			#KWRefArray .kwrWord {
				width: 180px;
				border-right: #C0C0C0 1px solid;
			}
			#KWRefArray td.kwrWord {
				text-align: left;
			}
			#KWRefArray .excelent, #KWRefArray .excelent a {
				color: #FF0000;
				font-weight: bold;
			}
			#KWRefArray .good, #KWRefArray .good a {
				color: #000000;
				font-weight: bold;
			}
			#KWRefArray .bad, #KWRefArray .bad a {
				color: #000000;
				font-weight: normal;
			}
			#KWRefArray .veryBad, #KWRefArray .veryBad a {
				color: #000000;
				font-weight: normal;
			}
			#KWRefArray .none .kwrPos, #KWRefArray .none .kwrWord {
				color: #000000;
				font-weight: normal;
				font-weight: normal;
				border: #C0C0C0 1px solid;
				line-height: 100%;
			}
			#KWRefArray .none .kwrWord {
				background-color: #FF9D9A;
			}';
		$this->objGlob->getCSM()->registerStyle('FicheSocieteDroitStag.getSpecifiqueHead', $out);
	}

    function getHtml_Manufacturer(){
		if($this->FabriRevend=="Fabricant/Revendeur") {
			return '
		<div style="width:880px;background-color:#E20001;padding:7px 5px;">
        	<p style="text-align:center;color:#FFFFFF;font-weight: bold;">' . Translate(1756,$this->l) . '
			</p>
		</div>';
		}
		else{
			return '';
		}
    }
    /**
     * Retourne code html du cadre d'alerte affiché en cas de modification sur la fiche
     */
    function getHtml_cadreAlerte(){
        $out = '<br/><br/>
            <table id="etat_fiche_technique" style="width:60%;">
				<tr><td>&nbsp;</td></tr>
			</table>';
        return $out;
    }

    function getHtml_BarreTitre(){
        $tab_langues = $this->tab_langues;
		ob_start();
?>
        <tr>
            <td>
                <table cellspacing="0" cellpadding="0" border="0" style="width:100%;border-top:1px solid #C0C0C0;border-left:1px solid #C0C0C0;border-bottom:1px solid #C0C0C0;">
                    <tr>
                        <td style="width:47px;background-color:#F8F8F8;border-right:1px solid #C0C0C0;" class="barreTitre"><?=limite(Translate(1069,$tab_langues[0]),8)?></td>
                        <td style="width:190px;border-right:1px solid #C0C0C0;" class="barreTitre"><?=Translate(406,$tab_langues[0])?></td>
                        <td style="width:400px;border-right:1px solid #C0C0C0;" class="barreTitre"><?=Translate(566,$tab_langues[0])?></td>
                        <td style="width:450px;border-right:1px solid #C0C0C0;" class="barreTitre"><?=Translate(1070,$tab_langues[0])?> & <?=Translate(27,$tab_langues[0])?></td>
                        <td style="background-color:#F8F8F8;border-right:1px solid #C0C0C0;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
<?php
        return ob_get_clean();
    }

	/**
	 * Retourne code html présentant le logo de la société
	 * @return string (code html)
	 */
	function getHtml_Logo( $helpzone1=null, $helpzone2=null ){
		$id_site = $this->SITE_ID;
		$soc = $this->societe['ID'];
		$type = ($this->modificationsSociete['ModifLogo']==1) ? ('Modification') : ('');
		$langue = $this->l;
		$droit = $this->droit;
		$StatutCom_societe = $this->societe['StatutCom'];
		$interface_di = isVeUser($this->w);
		$langue_mm="";
		//initialisation de l'action du clic
		$action = "ajoute_image('L$soc','logo');";
		?>
		<!-- getHtml_Logo() -->
		<div style="margin-bottom:25px;">
            <table cellpadding="0" cellspacing="0">
                <tr>
                	<td style="width:200px;">&nbsp;</td>
                    <td style="text-align:center;vertical-align:bottom;">
    					<div <?=$helpzone1->InTheBalise()?> style="position:relative;width:200px;">
    					 	<img alt="Changer le logo"
    							src="<?=self::getUrlLogo($id_site, $soc, $type, $langue).'?'.rand(0,100)?>"
    							name="img_L<?=$soc?>"
    							style="cursor:pointer;"
    							onclick="change_produit('L<?=$soc?>','logo');"/>
    						<div style="font-size:10px;color:#0000FF;cursor:pointer;" onClick="<?=$action?>">
    							[<?=Translate(668,$langue)?>]
    						</div>
    					</div>
    				</td>
    				<td style="width:200px; text-align:right;">
		                <?=$this->GetHtml_VideoCorporate($helpzone2)?>
                    </td>
			    </tr>
		    </table>
        </div>
		<!-- /getHtml_Logo() -->
		<?php
	}
	/**
	 * Affiche un message d'alerte indiquant au stagiaire que l:e client à entamé des modifs sur sa fiche
	 * Redéfinie par DroitStag
	 */
	function getHtml_cadreAlerteClient(){
        ?>
		<div id="divBloquante" style=" position:absolute;width:100%;height:<?=(($this->nb_prod_offline+$this->nb_prod_visible+5)*300+1000)?>px;top:0px;left:0px;background-image:url('../images_<?=$this->SITE_ID?>/2ai/vide.gif');z-index:1;display:none;"onclick="testClic();"></div>
		<br/><br/>
		<?php
	}

    /**
     * code html de Services impossibles PDF dans l'interface PDF (PDFList.php)
     * @popmodif PBL 26/02/2009 ticket #3447: ALTER TABLE `Annonceurs` ADD `ServiceImpossibleNews` DATETIME NULL AFTER `ServiceImpossibleSalon` ;
     */
    function getHtml_ServiceImpossiblePDF($helpCatalogue=null) {
    	//On ne l'affiche que pour les outsourceurs
        if($this->profil != 'STAG') {
            return("");
        }
        $html = "";
        list($ServiceImpossiblePDF)=$this->getDateServiceImpossible("ServiceImpossiblePDF");
        $tmp = explode(' ', $ServiceImpossiblePDF);
        $tmp = explode('-', $tmp[0]);
        if(count($tmp)==3 && checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
        	$ServiceImpossiblePDF = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
        }
        else{
        	$ServiceImpossiblePDF = '';
        }
        $html .= '
        <script type="text/javascript">
            //<![CDATA[
            function getDayDate(){
                var now = new Date();
                var day = now.getDate();
                if(day < 10) day = \'0\' + day;
                var monthnumber = now.getMonth()+ 1;
                if(monthnumber < 10) monthnumber = \'0\' + monthnumber;
                var year = now.getFullYear();
                var dateString = day+\' / \'+monthnumber +\' / \'+year;
                return dateString;
            }
            //]]>
        </script>
        <div '.((isset($helpCatalogue))?$helpCatalogue->InTheBalise():'').' style="width:760px;background-color:#FFFFFF;padding-top:2px;padding-bottom: 2px">
		<table>
			<tr>
				<td style="text-align: center;">
					<span style="color: #000000">Service impossible PDF:</span>
					<input  type="text" id="dt_pdf" size="15" name="dt_pdf" value="'.$ServiceImpossiblePDF.'" ondblclick="this.value=getDayDate();"/>
					<button type="button" onclick="enregistreOneServiceImpossible('.$this->societe['ID'].',\'dt_pdf\');" title="Enregistrer une nouvelle date">Save </button>
				</td>
			</tr>
			<tr>
				<td style="text-align: center;"><span style="color: #000000;font-size: 9px;" >Enregistrez une date si pas d\'accès aux PDF sur le site de l\'annonceur</span></td>
			</tr>
		</table>
		</div><br/>';
    	return($html);
    }

    public function getQueryForGoogleRankKWRefList() {
    	$sqlKWRefSgList = array();
		foreach(Application::getAllLanguage() as $lang) {
			$sqlKWRefSgList[] = 'KWRef.'.$lang.'Sing AS '.$lang;
		}
    	$query = '
			SELECT *
			FROM (
		    	SELECT DISTINCT
					KWRef.ID,
			    	'.implode(', ', $sqlKWRefSgList).',
			    	KwrefPosition.kwref AS Word,
			      	KwrefPosition.kwrefPositionOnGoogle AS pos,
			      	KwrefPosition.kwrefLanguage AS Langue,
			      	KwrefPosition.numberOfGoogleResult
		  	  	FROM KWRef
                INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
			  	LEFT JOIN common.KwrefPosition
					ON common.KwrefPosition.kwrefId = KWRef.ID
				INNER JOIN common.Site cs
					ON common.KwrefPosition.siteId = cs.id
				WHERE
					Produit.RefSociete = '.$this->societe['ID'].'
					AND Produit.VisibleEnLigne != 0
    				AND DefinitionLight.id != 0
					AND cs.name = \''. Application::getSiteId().'\'
		  		UNION ALL
	  			SELECT
					KWRef.ID,
		  			'.implode(', ', $sqlKWRefSgList).',
                    KwrefPosition.kwref AS Word,
                    KwrefPosition.kwrefPositionOnGoogle AS pos,
                    KwrefPosition.kwrefLanguage AS Langue,
                    KwrefPosition.numberOfGoogleResult
				FROM KWRef
                INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN ModifProduitStand
                    ON ModifProduitStand.scenarioId = ScenarioKwRef.scenarioId
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
                LEFT JOIN common.KwrefPosition
                    ON common.KwrefPosition.kwrefId = KWRef.ID
                INNER JOIN common.Site cs
                	ON common.KwrefPosition.siteId = cs.id
				WHERE
					ModifProduitStand.RefSociete = '.$this->societe['ID'].'
					AND DefinitionLight.id != 0
					AND cs.name = \''. Application::getSiteId().'\'
					ORDER BY pos

		  	) as tmp2
		  	WHERE
				numberOfGoogleResult = (
					SELECT MAX(numberOfGoogleResult)
					FROM (
						SELECT DISTINCT
							KWRef.ID,
							'.implode(', ', $sqlKWRefSgList).',
		                    KwrefPosition.kwref AS Word,
		                    KwrefPosition.kwrefPositionOnGoogle AS pos,
		                    KwrefPosition.kwrefLanguage AS Langue,
		                    KwrefPosition.numberOfGoogleResult
						FROM KWRef
                        INNER JOIN ScenarioKwRef
                            ON ScenarioKwRef.kwRefId = KWRef.ID
                        INNER JOIN
                            DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                        INNER JOIN
                            Produit ON Produit.scenarioId = DefinitionLight.scenarioId
						LEFT JOIN common.KwrefPosition
                            ON common.KwrefPosition.kwrefId = KWRef.ID
                        INNER JOIN common.Site cs
                        	ON common.KwrefPosition.siteId = cs.id
					   	WHERE Produit.RefSociete = '.$this->societe['ID'].'
						   AND Produit.VisibleEnLigne != 0
						   AND DefinitionLight.id != 0
						   AND cs.name = \''. Application::getSiteId().'\'
				    	UNION ALL
						SELECT
							KWRef.ID,
							'.implode(', ', $sqlKWRefSgList).',
		                    KwrefPosition.kwref AS Word,
		                    KwrefPosition.kwrefPositionOnGoogle AS pos,
		                    KwrefPosition.kwrefLanguage AS Langue,
		                    KwrefPosition.numberOfGoogleResult
				      	FROM KWRef
                        INNER JOIN ScenarioKwRef
                            ON ScenarioKwRef.kwRefId = KWRef.ID
                        INNER JOIN ModifProduitStand
                            ON ModifProduitStand.scenarioId = ScenarioKwRef.scenarioId
                        INNER JOIN
                            DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                        INNER JOIN
                            Produit ON Produit.scenarioId = DefinitionLight.scenarioId
						LEFT JOIN common.KwrefPosition
                            ON common.KwrefPosition.kwrefId = KWRef.ID
                        INNER JOIN common.Site cs
                        	ON common.KwrefPosition.siteId = cs.id
						WHERE
							ModifProduitStand.RefSociete = '.$this->societe['ID'].'
							AND DefinitionLight.id != 0
							AND cs.name = \''. Application::getSiteId().'\'
							ORDER BY pos
					) as tmp
					WHERE
						tmp.ID = tmp2.ID
						AND tmp.Langue = tmp2.Langue
					)
				OR numberOfGoogleResult IS NULL;';

		return $query;
    }
}
?>
