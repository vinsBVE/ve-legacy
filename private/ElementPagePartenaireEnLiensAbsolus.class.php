<?php

// @deprecated PBL ce fichier semble ne pas être utilisé. A la place, il faut utiliser celui qui se trouve dans scripts.

include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/CatSousCat.fun.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/ElementPagePartenaire.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/traitement_global/tabref.inc.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/KWRef.fun.php");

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
		global $SITE_ID;
		$this->ElementPagePartenaire($id,$lg,$ar_args=array());
		switch($SITE_ID){
			case 'di':
				$this->debutUrlImage = 'http://img.directindustry.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.directindustry\.(fr|com|de|es|it)/';
				break;
			case 'ne':
				$this->debutUrlImage = 'http://img.nauticexpo.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.nauticexpo\.(fr|com|de|es|it)/';
				break;
			case 'ae':
				$this->debutUrlImage = 'http://img.archiexpo.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.archiexpo\.(fr|com|de|es|it)/';
				break;
			case 'me':
				$this->debutUrlImage = 'http://img.medicalexpo.com';
				$this->oldDebutUrlImage = '/http:\/\/img\.medicalexpo\.(fr|com|de|es|it)/';
				break;
			case 'ag':
				$this->debutUrlImage = 'http://img.agriexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.agriexpo\.(online|com.ru|cn.com)/';
				break;
			case 'ar':
				$this->debutUrlImage = 'http://img.aeroexpo.online';
				$this->oldDebutUrlImage = '/http:\/\/img\.aeroexpo\.(online|com.ru|cn.com)/';
				break;
		}
    }


    /**
    *    Affichage de la liste des KWRef
    *
    *    @param Element Visuel
    *    @param numero de page
    *
    */
    function DisplayMainList($visuel,$page){
        $html = "
        <center>
            <br/>
            <strong>
                ".$this->Title." : ".Translate(77,$this->Langue)."
                ".Translate(1168,$this->Langue)." ".$this->objGlobal->SITE_LABEL()."
            </strong>
            <table cellspacing=10 cellpadding=0 border=\"0\">
                <tr>
                    <td align='left' valign='middle'>
                        <table class='f2' cellpadding=2 width='100%'>
                ";

        $KWRefs = $this->ListKWRefAffich;
        $nbKWRef = count($KWRefs);

        if($nbKWRef>0){

            $i = 0;

            foreach( $KWRefs as $i=>$KWRef){
                if(!empty($KWRef['Sing'])){
                    $ar_prop = array('Pl'=>$KWRef['Pl'], 'Sing'=>$KWRef['Sing'],'IDCat'=>$KWRef['IDCat'], 'IDSousCat'=>$KWRef['IDSousCat'], 'Description'=>$KWRef['Description']);

                    $tabArgs = array($KWRef['IDKWRef'],$this->Langue);
                    $listeArgs = array("NOM"=>"ElementKWRef", "ID" => $KWRef['IDKWRef'], "LG" => $this->Langue, "nb" => $KWRef['nb'],"ARGS" => $tabArgs);

                    eval("\$objVisuel = new ".$visuel."(\$listeArgs);");
                    $kwref_traite=traitement_url(traitement_motcle($KWRef['Sing'],$this->Langue,true,true,false,true));
                    $objUrlTMP=$this->objGlobal->createObject("UrlTool",'UrlTool',array(false));
                    $args["MotCle"]=$kwref_traite;
                    $lien_kwref=$objUrlTMP->get("recherche_kwref",$args);
                    $htmlTmp = str_replace("'$lien$'", "'https://".make_url_site($this->Langue).$lien_kwref."'", $objVisuel->innerHTML);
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
    }// DisplayMainList

    /**
     * @theme renvoie le code affichant le titre de la page.
     * appel $this->FirstTitle(). Pour le titre dans la langue en cours.
     *
     * @return string
     */
    function DisplayTitle(){
        $html = "
        <center>
            <h1 style='color:#000000; font-size:2em;'>
                <strong>".$this->FirstTitle()."</strong>
            </h1>
            <strong>".$this->SousTitre."</strong>
        </center>
        ";
        return $html;
    }

    /**
     *
     *
     * @return string
     */
    function TheDescriptifPart(){
        $html="
        <div style='width:600px;' align='left'>
            ".$this->DescriptifPart."
        </div>
        ";
        return $html;
    }

    /**
     *
     *
     * @return string
     */
    function TheDescriptifVe(){
        $html="
        <div style='width:600px;' align='left'>
            <strong>".$this->objGlobal->SITE_LABEL()."</strong><br><br>
            ".$this->DescriptifVe."<br><br>
            <center>
                <a href='https://".make_url_site($this->Langue,"news")."'>
                    ".Translate(448,$this->Langue)." ".Translate(1168,$this->Langue)." ".$this->objGlobal->SITE_LABEL()."
                </a><br>
                <a href='https://".make_url_site($this->Langue,"pdf")."'>
                    ".Translate(1003,$this->Langue)." ".Translate(1168,$this->Langue)." ".$this->objGlobal->SITE_LABEL()."
                </a>
            </center>
        </div>
        ";
        return $html;
    }

    /**
     * @theme : affiche les images
     *
     * @return string
     */
    function ImagesEntete(){
        $html="
        <div style='width:600px;'>
            <a href='https://".make_url_site($this->Langue)."'>
                <img     alt='' style='vertical-align:middle;'
                        src=\"".$this->debutUrlImage."/images_".$this->objGlobal->SITE_ID()."/2ai/logo-200.gif\"
                        border='0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\n
            </a>
            ";
		if(file_exists("/images_".$this->objGlobal->SITE_ID()."/parution/parution-g/W".$this->ID.".gif")){
			$html.="
			<a href=\"".$this->Url."\">
				<img     alt='".$this->Url."'
						style='vertical-align:middle;'
						target='_blank'
						src=\"".$this->debutUrlImage."/images_".$this->objGlobal->SITE_ID()."/parution/parution-g/W".$this->ID.".gif\"
						border='0'>
			</a>";
		}
		$html.="
        </div>
        ";
        return $html;
    }


    /**
     * @theme : liste des sous categories a "voir aussi" affiche en bas de la page du partenaire
     *
     * @return string
     */
    function ListeSubCat(){
        $ssCatNameListe="";
        if(!empty($this->ListeIDSubCat) || !empty($this->ListeIDSubCatLinked)){
            $ListeSousCat=$this->ListeIDSubCat.",".$this->ListeIDSubCatLinked;
            $ssCatNameTitre = "
                                <strong>
                                        ".$this->Title." : ".Translate(260,$this->Langue)."
                                        ".Translate(1168,$this->Langue)." ".$this->objGlobal->SITE_LABEL()."
                                </strong><br><br>
                        ";
            $tabCat=explode(",",$ListeSousCat);
            $tabCat=array_slice(array_unique($tabCat),0,$this->NbSousCatMax);
			$ssCatNameListe = '';
            foreach($tabCat as $id){
                if(!empty($id)){
                    $tabArgs = array($id,$this->Langue);
                    $objSsCat = $this->objGlobal->createObject("ElementSousCategorie",$id,$tabArgs);
                    $ssCatNameListe .= "
                                <img         height=9
                                                width=9
                                                alt=''
                                                src='".$this->debutUrlImage."/images_".$this->objGlobal->SITE_ID()."/2ai/p-car.gif'>
                                &nbsp;
                                <a href='https://".make_url_site($this->Langue).$objSsCat->LinkDetail()."'>
                                        ".$objSsCat->FirstTitle()."
                                </a><br>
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

}//class
?>
