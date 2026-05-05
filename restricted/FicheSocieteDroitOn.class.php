<?php
include_once(Application::getPathBeginning(). '/restricted/AbstractFicheSociete.class.php');
include_once(Application::getPathBeginning(). '/const/input.const.php');
include_once(Application::getPathBeginning(). '/restricted/kw.inc.php');
include_once(Application::getPathBeginning(). '/restricted/DivClicDroit.class.php');
/**
 * Classe FicheSocieteDroitOn
 *
 * classe décrivant la fiche société coté client.
 * Notes:
 * 1
 * Toute méthode du type getHtml_Xxx() doit être déclarée (à vide ou non) dans la classe mère et rajoutée dans la méthode
 * getHtml() de la classe mère.
 * La méthode getHtml() peut être redéfinie ici si on désire utiliser un ordre d'appel différent que celui défini
 * dans la classe mère
 *
 */
class FicheSocieteDroitOn extends AbstractFicheSociete{

    /**
     *  Tableau des produits en doublon indexés par idProd
     */
    var $arDoublon;
    /**
     *
     */
    var $hasDoublon;

    function FicheSocieteDroitOn($s, $w, $accueil=false) {
        //super
        parent::AbstractFicheSociete($s, $w, $accueil);
        //Réinitialisation de la couleur de fond en fonction du StatutCom
        $this->bgcolor_ici = ($this->societe['StatutCom']<0) ? '#E5E4E4' : '#FFFFFF';
        $this->droit = 'on';
        $this->profil = 'ON';
        //est-ce-qu'on coche la case de MAJ de la date? (dans la barre mobile du bas en droit = on)
        //(condition: oui ssi la première modif est effectuée par le client=
        $ppm = $this->tools->getPremierProfil($s);
        $this->majDateBoxIsChecked = false;
        if (mb_strtoupper($ppm, PROJECT_CHARSET) == 'CLIENT') $this->majDateBoxIsChecked = true;
        //autres initialisations
        $this->separateur = '<br /><br /><div style="border-bottom:1px solid #AAAAAA;width:95%"></div><br />';
    }
    /**
     * retourne le code html spécifique à droit on de la partie HEAD du document html
     * (méthode appellée par getHtmlHead de la classe mère)
     */
    function getSpecificHtmlHead(){
        //le message appellé quand on clique sur la fiche alors qu'elle est bloquée
		$this->objGlob->getCSM()->registerCSSFile('/restricted/css/fenetre.tpl.css');
		$out = '
		function testClic(){
			alert("Il existe des modifications coté client.\nVous pouvez les valider (ou non) dans l\'interface suivante");
			document.location = "FicheSocieteComparaison/index.php?s='.$this->societe['ID'].'&w='.$this->w.'&droit=on";
		}';
		$this->objGlob->getCSM()->registerStartEval('testClic', $out);
		$out = '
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
				width: 30px;
				text-align: center;
				background-color: #F3F3F3;
				border-left: #C0C0C0 1px solid;
				border-right: #C0C0C0 1px solid;
			}
			#KWRefArray .kwrPos a {
				display: block;
				text-decoration: none;
			}
			#KWRefArray .kwrWord {
				width: 200px;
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

			$this->objGlob->getCSM()->registerStyle('FicheSocieteDroitOn.kwRef', $out);
    }

    function getHtml_Manufacturer(){
		if($this->FabriRevend=="Fabricant/Revendeur") { ?>
		<br />
        <table style="width:300px;background-color:#E20001">
			<tr><td style="padding:7px 5px">
			<p style="color:#FFFFFF;"><?=Translate(1756,$this->l)?></p>
			</td></tr>
		</table><?php
		}
    }

    /**
     * Retourne code html du cadre d'alerte affiché en cas de modification sur la fiche
     * @param [option=null] $helpzone Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_cadreAlerte($helpzone=null){
        //provenance rajouté pour ne pas afficher le pavé rouge quand on revient de l'interface de comparaison
        //demandé par Tino
        $provenance = $_GET['provenance'];
        ob_start();
        if($provenance != 'comparaison'){?>
            <br /><br />
        	<?if(isset($helpzone)) echo '<div '.$helpzone->InTheBalise().' style="position:auto;margin:1px;">';?>
        	<table id="etat_fiche_technique" style="border:1px dotted black;width:300px;height:300px">
                <tr><td>&nbsp;</td></tr>
			</table>
        	<?php
            if(isset($helpzone)) echo $helpzone->ferme();
        }
        return ob_get_clean();
    }

    /**
     * Retourne affichage du calc qui bloque les modifications sur cette fiche
     */
    function getHtml_cadreAlerte_divbloquant(){
        //provenance rajouté pour ne pas afficher le pavé rouge quand on revient de l'interface de comparaison
        //demandé par Tino
        $provenance = $_GET['provenance'];
        ob_start();
        if($provenance != 'comparaison'){?>
                <div id="divBloquante"
                     style="position:absolute;
                            background-image:url('../images_<?=$this->SITE_ID?>/2ai/vide.gif');
                            left:0;
                            top:0;
                            width:100%;
                            z-index:130;
                            height:<?=(($this->nb_prod_offline+$this->nb_prod_visible+5)*300+2000)?>px;
                            float:left;
                            display:none;"
                     onclick="testClic();">
                    &nbsp;
                </div>
        <?php
        }
        return ob_get_clean();
    }
    /**
     * Retourne code html representant le lien CAD associé au client
     * @param (option=null) Objet de la classe note.class.php permet d'ajouter une zone d'aide
     */
    function getHtml_LienCad( $helpzone=null ){
        $lienCAD = htmlentities(stripslashes($this->societe['LienCAD']), ENT_COMPAT, PROJECT_CHARSET);
        ?>
            <!-- getHtml_LienCad() -->
            <div class="titre">Liens CAD</div><br />
            <div <?if(isset($helpzone)) echo $helpzone->InTheBalise()?> style="width:700px;position:relative;">
                <img src="http://<?=$this->urlSiteImg?>/images_<?=$this->SITE_ID?>/2ai/lien-cad.gif">
                <input type="text" name="cad" id="cad" size="90" value="<?=$lienCAD?>" />
                <input type="hidden" value="<?=$lienCAD?>" id="SVG_cad" />
                <img src="http://<?=$this->urlSiteImg?>/images_<?=$this->SITE_ID?>/2ai/loupe.gif" style="cursor:pointer;" onClick="affiche_lien('cad');">
            </div>
            <!-- /getHtml_LienCad() -->
        <?php
        flush();
    }

    function getDescriptionNbProd(){
        $result="";
        $result.='<span style="color:#77FF6F;">'.$this->nb_prod_visible.' on </span>';
        if($this->nb_prod_offline > 0){
            $result.='<span style="color:#FF0000;">&nbsp;&nbsp;&nbsp;'.$this->nb_prod_offline.' off</span>';
        }
        return $result;
    }
    /**
     * Retourne code html présentant le logo de la société
     * @return string (code html)
     */
    function getHtml_Logo( $helpzone1=null, $helpzone2=null, $helpzone3=null ){
        $id_site = $this->SITE_ID;
        $soc = $this->societe['ID'];
        $type = ($this->modificationsSociete['ModifLogo']==1) ? ('Modification') : ('');
        $langue = $this->l;
        $droit = $this->droit;
        $StatutCom_societe = $this->societe['StatutCom'];
        $interface_di = ($this->w==$this->w2ai);
        $langue_mm = $this->societe['Langue'];
        $url_image = self::getUrlLogo($id_site, $soc, $type, $langue);
        $out = '
        <!-- getHtml_Logo() -->
        <table style="width:100%;">
            <tr>
            	<td style="width:300px">&nbsp;</td>
              	<td style="text-align:center; vertical-align:bottom;">
                	<table border="0" cellspacing="2" cellpadding="0" align="center">
                        <tr>
                        	<td>
                            	'.$helpzone1->Ouvre("auto").'
                            	<img alt="Changer le logo" src="'.$url_image.'?'.rand(0,100).'" name="img_L'.$soc.'" style="cursor:pointer;" onclick="change_produit(\'L'.$soc.'\',\'logo\');" />
                                '.$helpzone1->Ferme().'
                           	</td>
        					<td>
        						<div '.$helpzone2->InTheBalise().' style="position:auto;">
                                    <img src="../images_'.$id_site.'/2ai/flag-'.$langue_mm.'.gif" align="middle" style="margin:7px;">
                                </div>
        					</td>
                        </tr>
                	</table>
                </td>
    			<td style="width:300px;text-align:center;">'.$this->GetHtml_VideoCorporate($helpzone3).'</td>
    		</tr>
		</table>';
        $action='ajoute_image(\'L'.$soc.'\',\'logo\');';
        $out.= '
				<div style="font-size:10px;color:#0000FF;cursor:pointer;margin-bottom:20px;width:200px;" onclick="'.$action.'">
					['.Translate(668,$langue).']
				</div>
            <!-- /getHtml_Logo() -->';
        echo $out;
    }
    /**
     * @theme Ecrit le code html présentant les videos corporates de la société par langue
     */
    function GetHtml_VideoCorporate( $helpzone3=null){
        $out= '
                <!-- GetHtml_VideoCorporate() -->
                   <div '.$helpzone3->InTheBalise().' style="position:auto;width:200px">
                <table cellpadding="0" cellpacing="0" border="0" align="center" height="125px">';
        $index = 0;
        foreach(Application::getOrderedLanguages(TRUE) as $langue_cours){
            if(!isset($this->videoCorporate[$langue_cours])|| empty( $this->videoCorporate[$langue_cours]['id'])){
                $videoNoOk= 'no';
                $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                $onClick = $this->lecteurVideo->getOnClick('-1', $this->societe['ID'], $langue_cours, false, false, 'corporate');
            }
            else{
                if($this->videoCorporate[$langue_cours]['statut']=='1'){
                    $videoNoOk= 'ok';
                    $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                    $onClick = $this->lecteurVideo->getOnClick($this->videoCorporate[$langue_cours]['id'], $this->societe['ID'], $langue_cours, false, false, 'corporate');
                }
                elseif($this->videoCorporate[$langue_cours]['statut']=='0'){
                    $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                    $onClick = $this->lecteurVideo->getOnClick($this->videoCorporate[$langue_cours]['id'], $this->societe['ID'], $langue_cours, true, false, 'corporate');
                    $videoNoOk= 'no';
                }
                else{
                    $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                    $onClick = "";
                    $videoNoOk= 'tr';
                }
            }

            $out.= '
                    <tr>
                        <td align="center" valign="middle"><img src="../images_'.$this->SITE_ID.'/2ai/flag-'.$langue_cours.'.gif" /></td>
                        <td style="text-align:center;">
                            <img src="../images_'.$this->SITE_ID.'/2ai/video-'.$videoNoOk.'.gif"
                                 '.$onClick.'
                                 id="img_video_corporate_'.$langue_cours.'"
                                 alt="'.$messageVideo.'" />
                        </td>
                   </tr>';
            $index++;
        }
        $out.=' </table>
                </div>
                <!-- /GetHtml_VideoCorporate() -->';
        return $out;
    }

    function getHtml_Tri( $helpzone1=null, $helpzone2=null, $helpzone3=null ){
        $s = $this->societe['ID'];
        $droit = $this->droit;
        $SITE_ID = $this->SITE_ID;
        ?>
        <table border="0" cellspacing="5"  style="width:410px;">
            <tr>
            <td style="text-align:center;">
                <?if(isset($helpzone1)) echo '<div '.$helpzone1->InTheBalise().' style="position:relative;width:135px;">'?>
                <span style="font-style:italic;cursor:pointer;" onClick="check_produit(true);">Tous</span>
                &nbsp;/&nbsp;
                <span style="font-style:italic;cursor:pointer;" onClick="check_produit(false);">Aucun</span>
                <?if(isset($helpzone1)) echo $helpzone1->Ferme()?>
            </td>
            <td style="text-align:center;">
                <?if(isset($helpzone2)) echo '<div '.$helpzone2->InTheBalise().' style="position:relative;width:135px;">'?>
                <span style="color:#0000FF;cursor:pointer;" onClick="ordre('<?=$s?>','alpha','<?=$droit?>');">Tri Alphabétique</span>
                <?if(isset($helpzone2)) echo $helpzone2->Ferme()?>
            </td>
            <? if($SITE_ID == "ne"){?>
                <td style="text-align:center;">
                    <?if(isset($helpzone3)) echo '<div '.$helpzone3->InTheBalise().' style="position:relative;width:135px;">'?>
                    <span style="color:#0000FF;cursor:pointer;" onClick="ordre('<?=$s?>','longueur','<?=$droit?>');">Tri Longueurs</span>
                    <?if(isset($helpzone3)) echo $helpzone3->Ferme()?>
                </td>
            <? } ?>
            </tr>
        </table>
        <br /><br />
        <?php
    }

    function getHtml_ServiceImpossiblePDF() { return(""); }


}
?>
