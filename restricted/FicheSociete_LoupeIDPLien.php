<?php
/**
 * @addtotheme Interface IDP
 * Popup de visualisation/modification des liens IDP
 * En cas de modification, rafraichissement des frames dessous qui montrent le site + l'aspiration faite
 * on affiche les 5 langues avec un fond orange pour la langue en cours de visualisation
 *
 * Interface composée d'un bloc et de 2 frames :
 * 1. Bloc de modification des liens IDP (permet également l'édition des vidéos)
 * 2. Frame de visualisation de l'aspiration
 * 3. Frame de visualisation du site client
 *
 * @param $idprod : id du produit dont on veut modifier les liens IDP
 * @param $lg : langue de traitement (la langue du lien a modifier => langue de depart)
 * @param $droit : droit d'acces pour savoir sur quelle table on récupère les données
 * @param $s : id de la société
 * @param $w : mot de passe de la société
 */
ob_start();
include_once Application::getPathBeginning() . "/scripts/header_global.inc.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete_DroitDI.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete.const.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete_TabLangues.php";
include_once Application::getPathBeginning() . "/restricted/lecteurVideo.class.php";
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
if( !has_right($s,$w,9999) ) {
	header("Location: /");
	die("");
}

// On s'assure que les paramètres `idprod` et `s` provenant de l'url soient des entiers.
$idprod = (int)$idprod;
$s = (int)$s;

$cleanecho=ob_get_contents();
ob_end_clean();

/**
 * Fonction destinée a retourner un objet contenant tout IDPLien par langues,
 * pour eviter de faire appel aux méthodes de ElementProduit se servant d'ElementProduitLg
 * pour les méthodes GetChampLien() et LinkPicto().
 * Celà provoquait des lenteurs.
 * @param integer $id
 * @return object (mysql_fetch_object)
 */
function getLienIdpByProd($id){
    $sql ="".
        "SELECT Produit.IDPLienEn, Produit.IDPLienFr, Produit.IDPLienEs, Produit.IDPLienDe, Produit.IDPLienIt, "
        . "     Produit.IDPLienPt, Produit.IDPLienJa, Produit.IDPLienRu, Produit.IDPLienZh ".
        "FROM Produit ".
        "WHERE Produit.ID = '$id'";
    $res = mysql_load_balanced_query($sql);
    $obj = @mysql_fetch_object($res);
    return $obj;
}

/**
 * Retourne le code html du bouton vidéo
 * @param integer $idprod
 * @param string $langue
 * @param lecteurVideo $lecteurVideo
 * @return string
 */
function getBoutonVideo($idprod,$langue,$lecteurVideo){
    global $__GLOB__;
    $req = "SELECT id, statut, verif ".
           "FROM videoProduit ".
           "WHERE idProduit = '".$idprod."' AND langue = '".$langue."' AND TypeVideo = 'produit'";
    $res = mysql_load_balanced_query($req);
    $infoVideo = mysql_fetch_assoc($res);
    if($infoVideo === false){
        $videoNoOk = 'no';
        $messageVideo = $lecteurVideo->getLibelleAction($infoVideo['id']);
        $onclick = $lecteurVideo->getOnClickSimplement('-1',$idprod,$langue);
    }
    else{
        if($infoVideo['statut']=='1'){
            $videoNoOk = 'ok';
            $messageVideo = $lecteurVideo->getLibelleAction($infoVideo['id']);
            $onclick = $lecteurVideo->getOnClickSimplement($infoVideo['id'],$idprod,$langue);
        }
        elseif($infoVideo['statut']=='0'){
            $videoNoOk = 'no';
            $messageVideo = $lecteurVideo->getLibelleAction($infoVideo['id']);
            $onclick = $lecteurVideo->getOnClickSimplement($infoVideo['id'],$idprod,$langue,true);
        }
        else{
            $videoNoOk = 'tr';
            $messageVideo = $lecteurVideo->getLibelleAction($infoVideo['id']);
            $onclick = '';
        }
    }
    if($onclick !== ''){
        $onclick = 'onclick="'.$onclick.'return false;"';
    }
    $id = 'img_video_'.$idprod.'_'.$langue;
    $src = 'https://'.make_url_site($l,'img').'/images_'.$__GLOB__->SITE_ID().'/2ai/video-'.$videoNoOk.'.gif';
    $style = 'border:0px;display:inline;vertical-align:middle;cursor:pointer;';
    $boutonVideo = '<img src="'.$src.'" id="'.$id.'" style="'.$style.'" '.$onclick.' alt="'.$messageVideo.'"/>';
    return $boutonVideo;
}

/**
 * Affichage du bloc de modification de l'idp dans la langue donnée
 * retourne le code HTML correspondant
 * @param integer $idprod
 * @param string $idplien
 * @param string $langue
 * @param lecteurVideo $lecteurVideo
 * @param boolean      $isLocked             Définit si l'IDPtext est vérouillé par le contenu.
 * @param boolean      $isIPDTextFieldLocked Définit si le champ de l'IDPtext doit être vérouillé.
 * @return string
 */
function getHTML_ModifLienIDP($idprod,$idplien,$langue,$lecteurVideo){
    global $__GLOB__, $droit, $l;
    $imgBaseUrl = 'https://'.make_url_site($l,'img').'/images_'.$__GLOB__->SITE_ID().'/2ai';
	if(droit_di($droit)){
		$fin_loupe = '';
	}
	else{
	    $fin_loupe = '_cl';
	}
    $input_id = 'ElementProduct[Modification]['.$langue.']['.$idprod.'][IDPLien'.$langue.']';
    $old_input_id = 'ElementProduct[Modification]['.$langue.']['.$idprod.'][oold_IDPLien'.$langue.']';
    ob_start();
    ?>
    <div id="<?=$idprod.'_'.$langue?>" style="text-align:center;">
        <div id="idp_<?=$langue.'_'.$idprod?>" style="height:30px;line-height:30px;vertical-align:middle;">
            <!--le logo "video"-->
            <?=getBoutonVideo($idprod,$langue,$lecteurVideo)?>
            <!--le drapeau de la langue du lien en cours de modification-->
            <img src="<?=$imgBaseUrl?>/flag-<?=$langue?>.gif" style="cursor:pointer;display:inline;border:0px;vertical-align:middle;" onclick="charge_newlien('<?=$langue?>');return false;" alt="Flag_Lang"/>
            <!--case contenant le champ texte avec le lien à modifier-->
            <input type="text" id="<?=$input_id?>" name="<?=$input_id?>" value="<?=$idplien?>" size="68" style="display:inline;vertical-align:middle;width:400px"/>
            <input type="hidden" id="<?=$old_input_id?>" name="<?=$old_input_id?>" value="<?=$idplien?>"/>
            <!--case contenant le picto "supprimer" pour vider le champ texte associé-->
            <img src="<?=$imgBaseUrl?>/contact/delcontact.png" style="cursor:pointer;display:inline;border:0px;vertical-align:middle;" onclick="document.getElementById('<?=$input_id?>').value='';return false;" alt="Supprimer"/>
            <!--loupe de prévisualisation dans la frame di ... du lien idp-->
            <img src="<?=$imgBaseUrl?>/contact/loupe.png" style="cursor:pointer;display:inline;border:0px;vertical-align:middle;" onclick="open_link('<?=$input_id?>');" alt="Prévisualiser"/>
        </div>
    </div>
	<?php
    return ob_get_clean();
}

//Lecteur Video "Global"
$lecteurVideo = new lecteurVideo('lecteurVideoVisuelModifLienIDP');
$lecteurVideo->nouvelleVideoAuthorise = true;
$lecteurVideo->menuAjouter = true;
$lecteurVideo->menuSupprimer = true;

$titre = 'Modification - Visualisation des liens IDP';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
	   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=strtolower($l)?>" lang="<?=strtolower($l)?>">
    <head>
        <title><?=$titre?></title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
        <meta http-equiv="Content-Language" content="<?=strtolower($l)?>"/>
        <link rel="stylesheet" type="text/css" href="/restricted/css/idptext-rewrite.tpl.css" >
        <script type="text/javascript" src="XmlHttpGen.js"></script>
        <script type="text/javascript" src="/restricted/FicheSociete.js"></script>
    	<script type="text/javascript" src="/scripts/win_utils.js"></script>
        <script type="text/javascript" src="/lib/jquery/jquery.js"></script>
        <script type="text/javascript" src="/scripts/links_utils.js"></script>
    	<script type="text/javascript" src="/restricted/FicheSociete_ViewIDP.js"></script>
    	<script type="text/javascript">
    	    //<![CDATA[
    	    var s = '<?=$s?>';
    	    var w = '<?=$w?>';
    	    var idprod = '<?=$idprod?>';
    	    var droit = '<?=$droit?>';
    	    var ext = 'Modification';
    	    var currentlg = '<?=$lg; ?>';
    	    var langues = Array('<?=$lg; ?>');
    		var longueurIDP = Array();
			var monIDP = Array();

    	    /**
    	     * Charge le lien et les frames
    	     */
    		function charge_lien(lg){
    			document.getElementById('idp_'+lg+'_'+idprod).style.backgroundColor = "<?=$SITE_FGCOLOR?>";
    			//on affiche le site dans la frame de droite = "visu_site"
    			var url_visu_site = document.getElementById('ElementProduct['+ext+']['+lg+']['+idprod+'][IDPLien'+lg+']').value;
    			if(url_visu_site != ''){
    			    document.getElementById('visu_site').setAttribute('src',url_visu_site);
    			}
    		}
            /**
             * Rafraichi la page
             */
    		function charge_newlien(lg){
    		    var url = 'http://<?=make_url_site($l)?>/restricted/FicheSociete_LoupeIDPLien.php?idprod='+idprod+'&lg='+lg+'&w=<?=$w?>&s='+s+'&droit='+droit+'&ext='+ext;
    			document.location.href = url;
    		}
			var img_url_base = 'http://<?=make_url_site($l,'img')?>/images_<?=$__GLOB__->SITE_ID()?>/2ai';
            /**
             * Enregistre l'idp
             * Si param vaut 1, on rafraichit la page parente
             */
    		function save_idp(param){
    			document.body.style.cursor = 'wait';
                document.getElementById('submitDiv').innerHTML = '<img src="/images_<?=$__GLOB__->SITE_ID()?>/2ai/wait.gif" alt="Loading..." /> Loading...please wait';

    			xmlhttp = xmlhttp_gen();
    			id = 'ElementProduct['+ext+']['+currentlg+']['+idprod+'][IDPTexte'+currentlg+']';
				if( w = window.opener ){
    				var change_src = img_url_base+'/txt-no.gif';
    				if(document.getElementById(id).value.replace(/\s*$/,"").length > 0){
    					change_src = img_url_base+'/txt-ok.gif';
    				}
    				w.$(".productText #img_txt_"+idprod+"_"+currentlg).attr('src',change_src);
				}
    			for(i=0; i<langues.length; i++){
    				lg = langues[i];
					if( w = window.opener ){
        				var link = document.getElementById('ElementProduct['+ext+']['+currentlg+']['+idprod+'][IDPLien'+currentlg+']').value.replace(/\s*$/,"");
						var change_src = img_url_base+'/www-no.gif';
	    				if( link.length > 0 ){
	    					change_src = img_url_base+'/www-ok.gif';
	    				}
	    				if( w.$("#img_www_"+idprod+"_"+lg) ){
		    				w.$("#img_www_"+idprod+"_"+lg).attr('src',change_src);
	    				}
						if( w.$("#idp_"+idprod+"_"+lg) ){
							w.$("#idp_"+idprod+"_"+lg).val(link);
							w.$("#idp_"+idprod+"_"+lg).attr('defaultValue', link);
						}
					}

    				monIDP[lg] =  document.getElementById(id).value.replace(/\s*$/,"");

    				document.getElementById(id).value = monIDP[lg];
    				longueurIDP[lg] = monIDP[lg].length;
                    if((longueurIDP[lg] < <?=IDP_MIN_LENGTH?> || longueurIDP[lg] > <?=IDP_MAX_LENGTH?>) && longueurIDP[lg] != 0){
        					alert("<?=remplaceIdpLength(Translate(183, $l))?>\n<?=Translate(733, $l)?> "+longueurIDP[lg]);
        					document.getElementById(id).focus();
        					return false;
        			}
    			}

	    			data = "";
	    			leForm = document.getElementById("FormModifIDP");
	    			nbElem = leForm.elements.length;
	    			for(var i=0;i<nbElem;i++){
	    				if(leForm.elements[i].type != "button")
	    				data += "&"+leForm.elements[i].name + "=" + encodeURIComponent(leForm.elements[i].value);
	    			}
	                data += "&type=lien";
	                data += "&origine=LoupeIDPLienAjax"; // @popmodif PBL 29/01/2009 traçage de bug
	    			data = data.replace(/\+/g, '%2B');
	                xmlhttp.open('POST','FicheSociete_SaveElement.php?s='+s+'&w=<?=$w?>&profil=<?=$profil?>&droit='+droit,false);
	    			xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	    			xmlhttp.send(data);
	                if(xmlhttp.status == 200){
	                    if(param == 1){
	    				    charge_newlien('<?=$lg?>');
	    				}
	    			}


    		}
            /**
             * Enregistre l'idp et ferme la page
             */
    		function save_close(){
    			if( save_idp(0) !== false ) {
    			window.close();
				}
    		}


            function resizeIframe(){
                if(document.documentElement.clientHeight > 0){
                    height = document.documentElement.clientHeight;
                } else {
                    height = 830;
                }

                height = height - 360;

                //document.getElementById('visu_aspiration').style.height =  height + "px";
                document.getElementById('visu_site').style.height =  height + "px";
            }

            plein_ecran();
    	    //]]>
    	</script>
    	<?=$lecteurVideo->getHEAD();?>
        <style type="text/css">
	    	#vignette_user_VE{
			 margin-top:-45px;
			}
		</style>
	</head>
	<body style="margin:0px; background-color:<?=$__GLOB__->SITE_BGCOLOR()?>;" onLoad="resizeIframe();">
    <?php
        include_once (Application::getPathBeginning().'/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php');
        $objProduct = new BClassProduct($idprod);
        try {
            $productImg = LibUrl::getUrlBackOfficeProductPicture($objProduct->getMainPicture('p'));
        } catch (Exception $e) {
            $productImg = $objProduct->getNoImage('p');
        }

        $textareaID= "ElementProduct[Modification][$lg][$idprod][IDPTexte$lg]";
        $textareaID_old= "ElementProduct[Modification][$lg][$idprod][oold_IDPTexte$lg]";

        // Intialisation du statut du champ de texte (modifiable ou pas).
        $isIPDTextFieldLocked = FALSE;

        // On récupère le statut champ 'is{Lg}VeContent'.
        $isLocked = $objProduct->isIDPTextLocked($lg);

        // Si c'est un outsourceur qui édite l'interface,
        // On bloque ou pas l'édition en fonction du champ `is{Lg}VeContent`.
        if (TRUE === isOutSourcer($w)) {
            $isIPDTextFieldLocked = $isLocked;
        }

        $additionnalWarning = '';
        if (TRUE === $isLocked) {
            $labelManager = Application::getIocComponent('LabelManager');
            $siteBean = WebContextManagerImpl::getSiteBean();

            // Message d'avertissement interne (RC,Commercial, Outsourceur).
            $messageKey = 'bo_idptext_alert_veContent';

            // Message d'info CLIENT.
            if (FALSE == isVeUser($w)) {
                $messageKey = 'bo_idptext_modify_rewrittenWarning';
            }

            $warning = $labelManager->translate($messageKey,
                                                WebContextManagerImpl::getLanguage(),
                                                $siteBean->getId());
            $additionnalWarning = '<div class="warning link-idp">' . $warning . '</div>';
        }

        $divH = '360px';
        if ('' !== $additionnalWarning) {
            $divH = '316px';
        }
    ?>
    <div style="margin:auto; text-align:center;width:1220px;height:<?=$divH?>;border-bottom:5px solid #808080;">
        <form action="productBackOffice.php" method="post" id="viewIDP" name="viewIDP" target="newwin">
             <input type=hidden name="currentIDP" value="" id="currentIDP">
             <input type=hidden name="idprod" value="<?=$idprod?>" >
             <input type=hidden name="s" value="<?=$s?>" >
             <input type=hidden name="ext" value="<?=$ext?>" >
             <input type=hidden name="w" value="<?=$w?>" >
             <input type=hidden name="droit" value="<?=$droit?>" >
             <input type=hidden name="l" value="<?=$l?>" >
             <input type=hidden name="popup" value="Product_Preview" >
             <input type=hidden name="lgDem" value="" id="lgDem">
         </form>
         <form action="/restricted/FicheSociete_SaveElement.php" method="post" id="FormModifIDP">
           <div style="width:635px; height:360px; float: left; margin-right:5px ">
                <div align="left" style="float:left; widht:10%;padding:5px 0px; height:35px">
                    <img src="<?=$productImg?>" style="width:42px;height:32px;font-size:10px;" alt="product picture"/>
                </div>
                <div align="left" style="float:right;width:90%;padding:3px 0px; height:35px; font-family:arial; font-size:14px; color:white;">
                  <?=$objProduct->getName($lg)?><br/>
                  <?=$objProduct->getSpecification()?>
                </div>
                <table cellspacing="0" style="width:100%">
                    <tr style="background-color:<?=Application::getSiteFgColor()?>;color:white;">
                        <td style="padding-top:5px;padding-bottom:5px;text-align:center;">
                          <div>
                           <!--Warning pour signifier que l'anglais est visible partout si il n'y a pas d'autre langue-->
                            <div align="left" style="float:left;width:90%;font-size:14px;font-weight:bold;padding-left:10px;">
                                <?=Translate(1240, $lg) ?>
                            </div>
                            <div align="right" style="width:5%; float:right;">
                                <img src="<?=LibUrl::getBaseUrl('img')?>/2ai/contact/loupe.png" onclick="visualiser('<?=$lg?>');return false;" style="cursor:pointer;"/>
                            </div>
                         </div>
                       </td>
                    </tr>

                    <tr style="background-color:#C0C0C0;">
                        <td align="left" style="padding-left:5px;padding-right:5px;">
                            <font style="color:white;" size="1"><?=Translate(181,$lg)?></font>&nbsp;
                            <font size="1"><?=remplaceIdpLength(Translate(183,$lg))?></font>
                        </td>
                    </tr>
                    <tr style="background-color:#C0C0C0;">
                        <td style="text-align:center;padding:2px;">
                            <?=$additionnalWarning?>
                            <?php if (TRUE === $isIPDTextFieldLocked) { ?>
                            <div class="locked-textarea">
                                <textarea disabled="disabled" cols="75" rows="7" name="<?=$textareaID?>" id="<?=$textareaID?>"><?=stripcslashes(quotemeta($objProduct->getText($lg)))?></textarea>
                                <div class="locked-textarea-overlay"></div>
                            </div>
                            <?php } else { ?>
                            <textarea cols="75" rows="7" name="<?=$textareaID?>" id="<?=$textareaID?>"><?=stripcslashes(quotemeta($objProduct->getText($lg)))?></textarea>
                            <textarea style="display:none;" cols="75" rows="7" name="<?=$textareaID_old?>" id="<?=$textareaID_old?>"><?=stripcslashes(quotemeta($objProduct->getText($lg)))?></textarea>
                            <?php } ?>
                        </td>
                    </tr>
                </table>
           </div>

           <div style="width:550px; height:360px; float: left;">
                <div style="height:35px; padding:5px 0px; font-weight:bold;color:#FFFFFF; text-align:center;"><?=$titre?></div>
               <div id="td_form_FormModifIDP" style="width:100%;margin-left:auto;margin-right:auto;">
                        <?php
                        //récupération des IDP, et on transmet à l'objet créé
                        $objProdIdp = getLienIdpByProd($idprod);
                        //Affichage du visuel de modification d'idp pour chaque langue
                        foreach(Application::getOrderedLanguages(TRUE) as $lg_cours){
                            $nomChamp = "IDPLien".$lg_cours;
                            $idp = $objProdIdp->$nomChamp;
                            echo getHTML_ModifLienIDP($idprod,$idp,$lg_cours,$lecteurVideo);
                        }
                        ?>
                    <!--deux boutons pour le formulaire : Enregistrer et Enregistrer + fermer-->
                    <div style="margin-top:10px" id="submitDiv">
                        <input type="button" value="Enregistrer" onClick="save_idp(1);return false;" style="display:inline;vertical-align:middle;"/>
                        <input type="button" value="Enr. + Fermer" onClick="save_close();return false;" style="display:inline;vertical-align:middle;"/>
                    </div>
        		</div>
        		<input type="hidden" name="s" value="<?=$s?>" />
				<input type="hidden" name="w" value="<?=$w?>" />
				<input type="hidden" name="droit" value="<?=$droit?>" />
        		<input type="hidden" name="origine" value="LoupeIDPLienFormulaire" />
           </div>
           </form>
          </div>
          <div>
	        <iframe id="visu_site" name="visu_site" style="height:323px;width:100%;margin:0px;border:0px;background-color:white;" scrolling="yes"></iframe>
	      </div>

        <?=$lecteurVideo->getLecteurVideoBody()?>
	    <script type="text/javascript">
    		//<![CDATA[
    	    cache();
    		charge_lien('<?=$lg?>');
            //]]>
    	</script>
	</body>
</html>
