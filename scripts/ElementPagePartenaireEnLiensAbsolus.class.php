<?php
require_once(Application::getPathBeginning()."/scripts/CatSousCat.fun.php");
require_once(Application::getPathBeginning()."/scripts/ElementPagePartenaire.class.php");
require_once(Application::getPathBeginning()."/scripts/traitement_global/tabref.inc.php");
require_once(Application::getPathBeginning()."/scripts/KWRef.fun.php");

/**
 * Classe ElementPagePartenaireEnLiensAbsolus
 *
 * @param int $ID = id du partenaire
 * @param array $Title = l'intitule du partenariat
 * @param string $Langue = langue de la presentation
 * @param string $Description = Description du partenaire dans la langue de la presentation
 * @param string $DescriptionVE = Description propre a virtual expo dans la langue de la presentation
 * @param string $NomClasse = nom de la classe (utile pour la gestion du cache)
 *
 */
class ElementPagePartenaireEnLiensAbsolus extends ElementPagePartenaire {
                        // permet d'initialiser les pptes de l'objet depuis ce tableau plutot que depuis la base

    /**
     * @theme Constructeur de la classe ElementPagePartenaireEnLiensAbsolus
     *
     * @param int $id = id du partenaire
     * @param string $lg = langue de la presentation
     * @param string $ar_args = donnees avec lesquelles initialisee l'objet dans le cas d'un InitElementFromBDD
     *
     * @return ElementPagePartenaireEnLiensAbsolus
     */
    function ElementPagePartenaireEnLiensAbsolus($id,$lg,$ar_args=array()){
		$this->ElementPagePartenaire($id,$lg,$ar_args=array());
		switch(Application::getSiteId()){
			case 'di':
				$this->debutUrlImage = 'http://img.agriexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.directindustry\.(fr|com|de|es|it)/';
				break;
			case 'ne':
				$this->debutUrlImage = 'http://img.nauticvirtualexpo.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.nauticexpo\.(fr|com|de|es|it)/';
				break;
			case 'me':
				$this->debutUrlImage = 'http://img.medicalvirtualexpo.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.medicalexpo\.(fr|com|de|es|it)/';
				break;
			case 'ae':
				$this->debutUrlImage = 'http://img.aeroexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.archiexpo\.(fr|com|de|es|it)/';
				break;
			case 'ae':
				$this->debutUrlImage = 'http://img.aeroexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.agriexpo\.(fr|com|de|es|it)/';
				break;
			case 'ae':
				$this->debutUrlImage = 'http://img.aeroexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.aeroexpo\.(fr|com|de|es|it)/';
				break;
		}
        // ticket #3534 PBL on conserve l'ordre qui se trouve dans la liste  du champ KWRefId table PagePartenaire
    }


    /**
    *    Affichage de la liste des KWRef
    *
    *    @param Element Visuel
    *    @param numero de page
    *
    */
    function DisplayMainList($visuel,$page){
        $html = '
        <center>
            <br/>
            <!-- <strong>
                '.$this->Title.' : '.Translate(1412,$this->_language).'
            </strong> -->
            <table cellspacing="10" cellpadding="0" border="0">
                <tr>
                    <td style="text-align: left;vertical-align: middle;">
                        <table class="f2" cellpadding="2" width="100%">';

        $KWRefs = $this->ListKWRefAffich;
        $nbKWRef = count($KWRefs);

        //@popmodif PBL 23/03/2009 ticket #3534 Il faut reprendre l'ordre spécifié dans le champ KWRefID de la table PagePartenaire
        //pour cela on charge la liste des KWRefID
        $myQuery = "
        			SELECT
        					KWRefID
        			FROM
        					`LiensUtiles-".mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET)."-donnees`.PagePartenaire
        			WHERE
        					IdPart = '".$this->ID."' ;";
        $myRes = mysql_force_balanced_query($myQuery,"SQLSite",Application::getSiteId(),"SQLREAD");
        if( ($myRes !== false) && (1 == mysql_num_rows($myRes)) ) {
        	$myRow = mysql_fetch_assoc($myRes);

            if( !empty($myRow['KWRefID']) ) {
                //La liste n'est pas vide, alors on en fait un tableau
            	$listeKWRefPourOrdonnancement = explode(",",$myRow['KWRefID']);

                $nouveauTab = array();
                foreach($listeKWRefPourOrdonnancement as $kwrefid) {
                    //on copie le KWRef qui est dans la liste
                    if(isset($KWRefs[trim($kwrefid)])) {
                        $nouveauTab[trim($kwrefid)] = $KWRefs[trim($kwrefid)] ;
                        //on l'efface
                        unset($KWRefs[trim($kwrefid)]);
                    }
                }

                //il reste des KWRefs non traités??? on les copie après
                foreach($KWRefs as $kwref => $val) {
                    $nouveauTab[$kwref] = $KWRefs[$kwref];
                }

                //Pour finir on remplace le tableau par celui qui contient le nouvel ordre
                $KWRefs = $nouveauTab;
            }
        }


        if($nbKWRef>0){

            $i = 0;

            foreach( $KWRefs as $i=>$KWRef){
                if(!empty($KWRef['Sing'])){
                    $ar_prop = array('Pl'=>$KWRef['Pl'], 'Sing'=>$KWRef['Sing'],'IDCat'=>$KWRef['IDCat'], 'IDSousCat'=>$KWRef['IDSousCat'], 'Description'=>$KWRef['Description']);

                    $tabArgs = array($KWRef['IDKWRef'],$this->_language);
                    $listeArgs = array("NOM"=>"ElementKwRef", "ID" => $KWRef['IDKWRef'], "LG" => $this->_language, "nb" => $KWRef['nb'],"ARGS" => $tabArgs);

                    eval("\$objVisuel = new ".$visuel."(\$listeArgs);");
                    $kwref_traite=traitement_url(traitement_motcle($KWRef['Sing'],$this->_language,true,true,false,true));
                    $lien_kwref = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref',array('MotCle'=>$kwref_traite));
                    $htmlTmp = str_replace("#lien#", $lien_kwref, $objVisuel->innerHTML);
					$html .= preg_replace($this->oldDebutUrlImage, $this->debutUrlImage, $htmlTmp);
					//bon concernant le replace: oui j'ai un peu honte... mais ca evite de remonter dans les heritages pour tout modifier, quand le domaine suivant devra etre utilise pour les images du site, je ferai les modifs
                }
            }

        }
        else{
            $html .= "
                            <tr><td colspan=\"2\">&nbsp;</td></tr>\n";
        }
        $html .= "
                        </table>
                    </td>
                </tr>
            </table>
        </center>
                ";
        return $html;
    }

    /**
     * @theme renvoie le code affichant le titre de la page.
     * appel $this->FirstTitle(). Pour le titre dans la langue en cours.
     *
     * @return string
     */
    function DisplayTitle(){
        $html = '
        <center>
            <h1 style="color:#000000; font-size: 18px;">
                <strong>'.$this->FirstTitle().'</strong>
            </h1>
            <strong>'.$this->SousTitre.'</strong>
        </center>';
        return $html;
    }

    /**
     *
     *
     * @return string
     */
    function TheDescriptifPart(){
		$html = '';
        if( trim($this->DescriptifPart) != '' ){
			$html = '
        <div style="width: 600px;" align="left">
            '.$this->DescriptifPart.'
        </div>';
		}
        return $html;
    }

    /**
     *
     *
     * @return string
     */
    function TheDescriptifVe(){
    	return '
    	<div style="width: 600px;" align="left">
    		'.$this->DescriptifVe.'
    	</div>';
    }

    /**
     * @theme : affiche les images
     *
     * @return string
     */
    function ImagesEntete($afficheImgPart){
        return '
        <div style="width:600px;">
            <a 	onclick="window.open(\'https://'.make_url_site($this->_language).'\');">
                <img    alt=""
						style="vertical-align:middle;"
                        src="'.$this->debutUrlImage.'/images_'.Application::getSiteId().'/2ai/logo-about-bl.gif"
                        border="0">
            </a>
			<a href="'.$this->Url.'" target="_blank">
				<span id="imgPart" style="display:'.($afficheImgPart ? '' : 'none').';">
					<img    alt="'.$this->Url.'"
							style="	vertical-align:middle;"
							target="_blank"
							src="'.$this->debutUrlImage.'/images_'.Application::getSiteId().'/parution/parution-g/W'.$this->ID.'.gif"
							border="0">
				</span>
			</a>
        </div>';
    }


    /**
     * @theme : liste des sous categories a "voir aussi" affiche en bas de la page du partenaire
     *
     * @return string
     */
    function ListeSubCat(){
        $ssCatNameListe = "";
        if(!empty($this->ListeIDSubCat) || !empty($this->ListeIDSubCatLinked)){
            $ListeSousCat=$this->ListeIDSubCat.",".$this->ListeIDSubCatLinked;
            $ssCatNameTitre = "
                                <strong>
                                        ".$this->Title." : ".Translate(260,$this->_language)."
                                        ".Translate(1168,$this->_language)." ".Application::getSiteLabel()."
                                </strong><br/><br/>
                        ";
            $tabCat=explode(",",$ListeSousCat);
            $tabCat=array_slice(array_unique($tabCat),0,$this->NbSousCatMax);
			$ssCatNameListe = '';
            foreach($tabCat as $id){
                if(!empty($id)){
                    $objSsCat = Application::createObject('ElementSousCategorie',array($id,$this->_language));
                    $ssCatNameListe .= "
                                <img         height=\"9\"
                                                width=\"9\"
                                                alt=''
                                                src='".$this->debutUrlImage."/images_".Application::getSiteId()."/2ai/p-car.gif'>
                                &nbsp;
                                <a href='https://".make_url_site($this->_language).$objSsCat->LinkDetail()."'  target=\"_blank\">
                                        ".$objSsCat->FirstTitle()."
                                </a><br/>
                                        ";
                }
            }
            if(!empty($ssCatNameListe)){
                $ssCatNameListe="
                                <center>
										".$ssCatNameTitre."
								</center>
								<div style=\"position:relative; width:500px; left:20%; text-align:left;\">
									".$ssCatNameListe."
								</div>
								<br/><br/>";
            }
        }
        return $ssCatNameListe;
    }

}
?>
