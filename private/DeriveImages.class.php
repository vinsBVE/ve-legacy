<?php
global $__GLOB__;
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/restricted_auth.fun.php");
// déclaration des aides sur les cellules du bandeau haut de recherche (samir)
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/helpZone/helpZoneAffichage.class.php");
class DeriveImages extends AbstractClass{

    var $ranges;
    var $societes;
    var $HTMLSimple;
    var $pourcentageRatio; //pourcentage d'erreur pour la vérification du ratio
	var $helpzone1;
	var $helpzone2;
	var $helpzone3;
	var $helpzone4;
	var $helpzone5;
	var $helpzone6;
	var $helpzone7;
	var $helpzone8;
	var $helpzone9;
	var $helpzone10;
	var $helpzone11;
	var $helpzone12;

    function DeriveImages($ranges,$ratio = 7) {
        global $SITE_NAME;
        $this->ranges = $ranges;
        $this->pourcentageRatio = $ratio/100;
        // déclaration des objets d'aides sur les cellules du bandeau haut de recherche (samir)
		$this->helpzone1=new helpZoneAffichage("drivesimages","logop","1px solid red");
		$this->helpzone2=new helpZoneAffichage("drivesimages","logopp","1px solid red");
		$this->helpzone6=new helpZoneAffichage("drivesimages","verifradio1","1px solid red");
        $this->helpzone7=new helpZoneAffichage("drivesimages","pressp","1px solid red");
		$this->helpzone8=new helpZoneAffichage("drivesimages","presspp","1px solid red");
		$this->helpzone9=new helpZoneAffichage("drivesimages","pressg","1px solid red");
		$this->helpzone10=new helpZoneAffichage("drivesimages","verifradio2","1px solid red");
        //Sauvegarde des paramètres d'entrées
        $fileSave = "/home/dirind/www/".$SITE_NAME."/private/DeriveImages.ranges.php";
        $f_ressource = fopen($fileSave, 'w+');
        fwrite($f_ressource, serialize($ranges));
        //Javascript preview
        echo $this->scriptJS();
		//Div conteneur preview
        echo $this->divPreview();
        $this->HTMLSimple  = '<table width="100%" border="1" cellspacing="0" cellpadding="3">';
		//Les dérives sur les surfaces
        $this->getDerivesSurface('logo');


        $this->HTMLSimple .= '</table>';

        echo $this->HTMLSimple;

    }

    public function InitElementFromBDD() {
    	parent::InitElementFromBDD();
    }

	/**
	 * Retourne le div conteneur des images en preview
	 */
    function divPreview(){
        $div = "
            <div id='preview'>
                <img id='preview_img' onclick=\"document.getElementById('preview').style.display='none';\" />
            </div>
        ";
        return $div;
    }

    /**
     * retourne les tailles mini / maxi selon le type $type (logo, photo, ...)
     *
     * @param string $type
     * @return unknown
     */
    function getRange($type){
        $range = array();
        $type = mb_substr($type, 0, 3, PROJECT_CHARSET);
    	foreach($this->ranges as $taille => $surfaces){
            if (mb_substr($taille, 0, 3, PROJECT_CHARSET) == $type){
            	$range[$taille]=$surfaces;
            }
    	}
        return $range;
    }

    /**
     * retourne le numéro de l'image correspondant au ratio supérieur au pourcentage d'erreur;
     * faux si le ratio est incorrect pour plusieurs images.
     *
     * @param float $ratio1
     * @param float $ratio2
     * @param float $ratio3
     * @return int l'id
     */
    function compareRatio($ratio1,$ratio2,$ratio3){

        $ratio12 = ((abs($ratio1-$ratio2))/$ratio1);
        $ratio13 = ((abs($ratio1-$ratio3))/$ratio1);

        $ratio21 = ((abs($ratio2-$ratio1))/$ratio2);
        $ratio23 = ((abs($ratio2-$ratio3))/$ratio2);

        $ratio31 = ((abs($ratio3-$ratio1))/$ratio3);
        $ratio32 = ((abs($ratio3-$ratio2))/$ratio3);

        $nbBadRatio = 0;
        if($ratio12 > $this->pourcentageRatio && $ratio13 > $this->pourcentageRatio){
            $badRatio = 0;
            $nbBadRatio++;
        }
        if($ratio21 > $this->pourcentageRatio && $ratio23 > $this->pourcentageRatio){
            $badRatio = 1;
            $nbBadRatio++;
        }
        if($ratio31 > $this->pourcentageRatio && $ratio32 > $this->pourcentageRatio){
            $badRatio = 2;
            $nbBadRatio++;
        }

        if($nbBadRatio>1){
            $result = -1;
        }
        else{
            $result = $badRatio;
        }
        return $result;
    }

	/**
 	 * On recherche toutes les images qui n'ont pas un ratio similaire entre leur différents formats (p, pp, g)
 	 * selon le type $type (photo ou press)
 	 *
 	 * SQLS:
     *
     *     photos=>FROM
     *                 ImageInfos
     *                 INNER JOIN Produit ON Produit.ID = ImageInfos.RefElement
     *                 INNER JOIN Societe ON Societe.ID = Produit.RefSociete
 	 *
 	 * @param string $type
 	 */
    function getDerivesRatio($type){
    	// Application des zones d'aides dans tous les TD verif radio (samir)
        $this->HTMLSimple.='<tr><td style="padding-left:20px;width:130px;">';
        if (isset($this->helpzone10) && $type == 'press') $this->HTMLSimple.= '<div '.$this->helpzone10->InTheBalise().'>';
        $this->HTMLSimple.= '<strong>Vérif. Ratio</strong> ('.($this->pourcentageRatio*100).'%)';
        $this->HTMLSimple.= '</td><td>';
        //On récupère les images dans la base selon le coefficient de variation (ecart-type relatif) du ratio largeur/hauteur
		$query_from = '';
		$query_where = '';
        $sql = "
				SELECT DISTINCT
  					reverse(substring(reverse(ImageInfos.filename),5)) as name,
  					STD(ImageInfos.W/ImageInfos.H)/AVG(ImageInfos.W/ImageInfos.H) as ratio
				FROM
  					ImageInfos
					$query_from
				WHERE
                	(ImageInfos.type = '$type-g'
                	OR ImageInfos.type = '$type-p'
                	OR ImageInfos.type = '$type-pp')
					$query_where
                GROUP BY
                	reverse(substring(reverse(ImageInfos.filename),5))
                HAVING
                	ratio >= $this->pourcentageRatio
                ORDER BY
                	ratio;
               	";
        //echo $sql."<br>";
        $res = mysql_load_balanced_query($sql);
		$query_from = '';
		$query_where = '';
        $tabResult = array();

        while($row = mysql_fetch_assoc($res)){
            $imgName = $row["name"];
            $sql = "
            	SELECT
                	ImageInfos.type,
                    ImageInfos.langue,
                    ImageInfos.filename,
                    ImageInfos.extension,
                    ImageInfos.W,
                    ImageInfos.H,
                    ImageInfos.W/ImageInfos.H as ratioWH,
                    ImageInfos.RefElement,
                    (ImageInfos.w*ImageInfos.h) AS Surface,
                    Societe.ID AS IDSoc,
                    Societe.Nom,
                    Societe.PWD
                FROM
					$query_from
                WHERE
					Societe.StatutCom > 0
					" . $query_where . "
					AND
                	reverse(substring(reverse(filename),5)) = '$imgName'
				";
            //echo $sql."<br/>";
            $result = mysql_load_balanced_query($sql);
            $tabElement = array();
            $tabRatio = array();
            while($rows = mysql_fetch_assoc($result)){
                $tabElement[] = $rows;
            }
            $idBadRatio = $this->compareRatio($tabElement[0]['ratioWH'],$tabElement[1]['ratioWH'],$tabElement[2]['ratioWH']);
            if($idBadRatio>=0){
                $tabElement[$idBadRatio]['infos']='Photo différente';
            }
            else{
                $tabElement[$idBadRatio]['RefElement']=$tabElement[0]['RefElement'];
                $tabElement[$idBadRatio]['IDSoc']=$tabElement[0]['IDSoc'];
                $tabElement[$idBadRatio]['PWD']=$tabElement[0]['PWD'];
                $tabElement[$idBadRatio]['Nom']=$tabElement[0]['Nom'];
                $tabElement[$idBadRatio]['infos']='Incohérence photos';
            }
            if($tabElement[$idBadRatio]['RefElement'] && $tabElement[$idBadRatio]['RefElement']!=''){
            	$tabResult[] = $tabElement[$idBadRatio];
            }
        }

        //Si il y a des résultats, on peut ouvrir les résultats détaillés
        $total = count($tabResult);
        if($total>0)    $this->HTMLSimple.='<input style="float:right;" type="button" onclick=\'toggle("'.$type.'_ratio");\' value="+ / -" />';
        $this->HTMLSimple.='<div id="'.$type.'_ratio_simple">'.$total.' images</div>';
        $this->HTMLSimple.='<div id="'.$type.'_ratio_details" style="display:none;">';
        if($total>0){
            $this->HTMLSimple.='<table width="80%" border="1" cellspacing="0">
            					<tr style="background-color:black;color:white;">
								   <td style="width:175px;">Visualisation</td>
            	                   <td style="width:75px;">IDSociété</td>
                                   <td>Fiche</td>
                                   <td style="width:85px;">Type</td>
                                   <td style="width:110px;">Fichier</td>
                                   <td style="width:85px;">Ref</td>
                                   <td style="width:50px;">W</td>
                                   <td style="width:50px;">H</td>
                                   <td style="width:75px;">Surface</td>
                                   <td style="width:175px;">Infos</td>
                                </tr>';
            foreach($tabResult as $tabRes){
				if($tabRes['RefElement'] && $tabRes['RefElement']!=''){
					$passmagique=makeW2aiSoc($tabRes['PWD']);

					//Liens sur la fiche société
					if (mb_strtolower(mb_substr($tabRes['type'], 0, 5, PROJECT_CHARSET), PROJECT_CHARSET)=='press'){
						$lien_fiche_soc=str_replace('devj.admin', 'devj', "https://".make_url_site($this->Langue,'admin')."/r/admin_press.php?s=".$tabRes['IDSoc']."&amp;w=".$passmagique);
					}else{
						$lien_fiche_soc=str_replace('devj.admin', 'devj', "https://".make_url_site($this->Langue,'admin')."/restricted/FicheSociete.php?s=".$tabRes['IDSoc']."&amp;w=".$passmagique."&amp;droit=on");
					}

					$src_img = $this->makeImgSrc($tabRes);

					$this->HTMLSimple.='<tr>
											<td>'.$tabRes['IDSoc'].'</td>
											<td><a target="_blank" href="'.$lien_fiche_soc.'" >'.$tabRes['Nom'].'</a></td>
											<td>'.$tabRes['type'].'</td>
											<td><a href="javascript:void(null);" onclick=\'showImg("'.$src_img.'", "'.$tabRes['H'].'", "'.$tabRes['W'].'");\' >'.$tabRes['filename'].'</a></td>
											<td>'.$tabRes['RefElement'].'</td>
											<td>'.$tabRes['W'].'</td>
											<td>'.$tabRes['H'].'</td>
											<td>'.$tabRes['Surface'].'</td>
											<td>'.$tabRes['infos'].'</td>
										 </tr>';
					$result[$taille][]=$tabRes;
				}
            }
            $this->HTMLSimple.='</table>';
        }
        $this->HTMLSimple.='</div></td></tr>';
    }

    /**
     * On recherche toutes les images qui n'ont pas la bonne surface
     *
     * SQLS:
     *     logo => FROM
     *                 ImageInfos
     *                 INNER JOIN Societe ON Societe.ID = ImageInfos.RefElement
     *
     *     photos=>FROM
     *                 ImageInfos
     *                 INNER JOIN Produit ON Produit.ID = ImageInfos.RefElement
     *                 INNER JOIN Societe ON Societe.ID = Produit.RefSociete
     */
    function getDerivesSurface($type){

        //On génère la requête
        $ranges = $this->getRange($type);
        $this->HTMLSimple.='<tr><td style="font:small-caps 14pt Helvetica;background-color:#DDD;" colspan="2"><strong>'.$type.'</strong></td></tr>';

        //Filtre sur les extensions possible selon le type d'image
        $extensionByTaille=array(
                "logo-p"    => "(ImageInfos.extension='gif')",
                "logo-pp"   => "(ImageInfos.extension='gif')",
                "logo-g"    => "(ImageInfos.extension='gif')"

            );

        //Jointure sur les tables qui vont bien en fonction du type d'image'
        $result = array();
        foreach($ranges as $taille => $surface){
            $result[$taille]=array();
            $this->HTMLSimple.='<tr><td style="padding-left:20px;width:130px;">';
            // Application des zones d'aides dans les TD autre que verif radio (samir)
            	if (isset($this->helpzone1) && $taille == 'logo-p') $this->HTMLSimple.= '<div '.$this->helpzone1->InTheBalise().'>';
            	else  if (isset($this->helpzone1) && $taille == 'logo-pp') $this->HTMLSimple.='<div '. $this->helpzone2->InTheBalise().'>';
            	else if (isset($this->helpzone7) && $taille == 'press-p') $this->HTMLSimple.='<div '. $this->helpzone7->InTheBalise().'>';
            	else if (isset($this->helpzone8) && $taille == 'press-pp') $this->HTMLSimple.='<div '. $this->helpzone8->InTheBalise().'>';
            	else if (isset($this->helpzone9) && $taille == 'press-g') $this->HTMLSimple.='<div '. $this->helpzone9->InTheBalise().'>';
            $this->HTMLSimple.=' <strong>'.$taille.'</strong><br/>S. Mini: '.$surface['min'].'<br/>'.' S. Maxi: '.$surface['max'];
            	if ($taille == 'logo-p' || $taille == 'logo-pp' || $taille == 'press-p' || $taille == 'press-pp' || $taille == 'press-g' ) $this->HTMLSimple.='</div>';
            $this->HTMLSimple.='</td><td>';
			$filtreNegatif = '';
            switch (mb_strtolower(mb_substr($taille, 0, 3, PROJECT_CHARSET), PROJECT_CHARSET)) {
                case 'log':
                    $join = " INNER JOIN Societe ON Societe.ID = ImageInfos.RefElement ";
                break;

            }

            $extension = isset($extensionByTaille[$taille])?' AND '.$extensionByTaille[$taille]:' ';
            $sql = "
                SELECT
                    ImageInfos.type,
                    ImageInfos.langue,
                    ImageInfos.filename,
                    ImageInfos.extension,
                    ImageInfos.W,
                    ImageInfos.H,
                    ImageInfos.RefElement,
                    (ImageInfos.w*ImageInfos.h) AS Surface,
                    Societe.ID AS IDSoc,
                    Societe.Nom,
                    Societe.PWD
                FROM
                    ImageInfos
                    ".$join."
                WHERE
					Societe.StatutCom > 0
					AND
                    type='".$taille."'
					".$filtreNegatif."
                    ".$extension."
                    AND
                    (
                        (
                            ((w*h)<".$surface['min'].")
                            OR
                            ((w*h)>".$surface['max'].")
                            OR
                            filename=''
                        )
                        OR
                        (
                            (
                                w<".$surface['dmi']."
                                OR
                                h<".$surface['dmi']."
                            )
                            AND
                            (
                                w>".$surface['dma']."
                                OR
                                h>".$surface['dma']."
                            )
                        )
                    )

                ORDER BY
                    Surface ASC
                ";
            //echo '<!-- Derive Surface ('.$taille.'): '.$sql.' -->';

            $res = mysql_load_balanced_query($sql);
            $total = mysql_num_rows($res);
            //Si il y a des résultats, on peut ouvrir les résultats détaillés
            if($total>0)    $this->HTMLSimple.='<input style="float:right;" type="button" onclick=\'toggle("'.$taille.'");\' value="+ / -" />';
            $this->HTMLSimple.='<div id="'.$taille.'_simple">'.$total.' images</div>';
            $this->HTMLSimple.='<div id="'.$taille.'_details" style="display:none;">';

            if($total>0){
                $this->HTMLSimple.='<table width="80%" border="1" cellspacing="0">';
                $this->HTMLSimple.='<tr style="background-color:black;color:white;">
                                        <td style="width:75px;">IDSociété</td>
                                        <td>Fiche</td>
                                        <td style="width:85px;">Type</td>
                                        <td style="width:110px;">Fichier</td>
                                        <td style="width:85px;">Ref</td>
                                        <td style="width:50px;">W</td>
                                        <td style="width:50px;">H</td>
                                        <td style="width:75px;">Surface</td>
                                        <td style="width:175px;">Infos</td>
                                    </tr>
                                    ';

                while($res and $row = mysql_fetch_assoc($res)){
                    if(empty($row['filename'])){
                        $infos = "Pas d'image";
                    }elseif($row['Surface']<$surface['min']){
                        $infos = "Trop petite";
                    }elseif($row['Surface']>$surface['max']){
                        $infos = "Trop grande";
                    }
                    $passmagique=makeW2aiSoc($row['PWD']);

                    //Liens sur la fiche société
                    $lien_fiche_soc=str_replace('devj.admin', 'devj', "https://".make_url_site($this->Langue,'admin')."/restricted/FicheSociete.php?s=".$row['IDSoc']."&amp;w=".$passmagique."&amp;droit=on");

                    $src_img = $this->makeImgSrc($row);

                    $this->HTMLSimple.='<tr>
                                            <td>'.$row['IDSoc'].'</td>
                                            <td><a target="_blank" href="'.$lien_fiche_soc.'" >'.$row['Nom'].'</a></td>
                                            <td>'.$row['type'].'</td>
                                            <td><a href="javascript:void(null);" onclick=\'showImg("'.$src_img.'", "'.$row['H'].'", "'.$row['W'].'");\' >'.$row['filename'].'</a></td>
                                            <td>'.$row['RefElement'].'</td>
                                            <td>'.$row['W'].'</td>
                                            <td>'.$row['H'].'</td>
                                            <td>'.$row['Surface'].'</td>
                                            <td>'.$infos.'</td>
                                        </tr>';
                    $result[$taille][]=$row;
               }
                $this->HTMLSimple.='</table>';
            }
            $this->HTMLSimple.='</div></td></tr>';

        }
        //Vérification du ratio entre les 3 images produits et communiqués de presse
        if($type == 'press'){
            $this->getDerivesRatio($type);
        }
        return $result;
    }

	/**
	 * Retourne l'url de l'image en fonction du type
	 * $rowBDD 		Le tule de la BDD
	 * $make_url	true=> http://.....   false=>/home/dirind....
	 */
    function makeImgSrc($rowBDD, $make_url=true){
        global $SITE_ID, $SITE_NAME;
        if($make_url){
	        $url = 'https://'.make_url_site($this->Langue, 'img').'/images_'.$SITE_ID.'/';
        }else{
            $url = '/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/';
        }
        switch (mb_substr($rowBDD['type'], 0, 3, PROJECT_CHARSET)) {
            case 'log':
                $url.=$rowBDD['type'];
            break;
            case 'pre':
                $url.= $rowBDD['type'];
            break;
        }
        $url.= '/'.$rowBDD['filename'];
        return $url;
    }

	/**
	 * Fonction de preview quand on clique sur le lien de l'image
	 */
    function scriptJS(){
    	$script  = "<script type=\"text/javascript\">\n";
    	$script .= "//<![CDATA[\n";
        $script .= '    function toggle(type){
                            document.getElementById("preview").style.display="none";
                            var _simple = document.getElementById(type+"_simple");
                            var _detail = document.getElementById(type+"_details");
                            if(_detail.style.display=="block"){
                            	_detail.style.display="none";
                                _simple.style.display="block";
                            }
                            else{
                            	_detail.style.display="block";
                                _simple.style.display="none";
                            }
                        }

                        function showImg(src, _h, _w){
                            $.facebox("<center><img src=\""+src+"\" title=\"image\" /></center>");

                            /*var _img = document.getElementById("preview_img");
                            var _div = document.getElementById("preview");

                            _div.style.display = "none";
                            _img.src = src;

                            // Positionnement
                            var _left = (_width/2) - (_w/2);
                            _left = _left - 5;
                            _div.style.left = _left+"px";

                            var _top = (_height/2) - (_h/2);
                            _top = _top - 5 + document.body.scrollTop;
                            _div.style.top = _top+"px";

                            _div.style.display = "block";*/

                        }
                    ';
        $script .= "//]]>\n";
        $script .= "</script>\n";
        return $script;
    }

}
?>
