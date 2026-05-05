<?php
/**
 * Quand on fait "nouvelle image" sur l'admin d'un stand une pop up s'ouvre :
 * /r/FicheSociete_NouvelleImage.php
 * le formulaire post vers ce script.
 */
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";

if (FALSE === hasOneRight($droit)) {
	if (FALSE === ($type_image == "salon" || $type_image == "part" || $type_image == 'annonces')) {
		if (FALSE === has_right($s, $w, 5)) {
			header("Location: /");
			die();
		}
	}
}

if ('photo' == $type_image) {
    // Désactivation de la fonctionnalité dans le cadre du multi-photo.
    die(Translate(2533));
}

if ($type_image != "press" && $type_image != "part" && $type_image != 'salon' && ($type_image != 'logoVisitor') && (!$s || !$prod)) {
    ?>
	<script type="text/javascript">
    	//<![CDATA[
    	window.close();
    	//]]>
	</script>
<?php
	die();
}

include_once Application::getPathBeginning() . "/const/upload.const.php";
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
include_once Application::getPathBeginning() . "/restricted/OutilsDeModification.class.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";

$waitSearch = new waitSearch(Translate(1218));
$tools = new OutilsDeModification();

//condition ou on n'utilise pas la version xxxModification mais l'image en ligne elle même
$modifSansComparaison = FALSE;
if (($type_image == 'logo' && droit_di($droit) && FALSE == $tools->isModified('Societe', $s,'ModifLogo')) || ($type_image == 'logo' && $actionDirecte == '1')) {
    $modifSansComparaison = TRUE;
}

if ($modifSansComparaison) {
	$ext_modif = '';
} elseif ($type_image == 'logoModif') {
	$ext_modif = 'Modification';
} else {
	$ext_modif = 'Modification';
}

//Si on vient
if (strstr($prod, "Modification") && $actionDirecte == '1') {
    $prodFSC = str_replace("Modification", "", $prod);
    $reloadImageInfo = "Modification";
} else {
    $reloadImageInfo = $ext_modif;
    $prodFSC = $prod;
}
?>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=strtolower($l)?>" lang="<?=strtolower($l)?>">
    <head>
        <title>Change image</title>
        <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
<?php
        //validate the maximum size of uploaded file
        if ($type_image == 'logo') {
            if( $_FILES['file_image'] && $_FILES['file_image'] != 'none' ){
                include_once(Application::getPathBeginning()."/const/upload.const.php");
                $maxFileSize = MAX_FILE_SIZE;
                if($_FILES["file_image"][size] > $maxFileSize){

                    $formUrl = '/restricted/FicheSociete_NouvelleImage.php';
                    $formUrlArg = 'type_image=' . $type_image . '&prod=' . $prod . '&language=' . $language . '&droit=' . $droit . '&profil=' . $profil . '&s=' . $s . '&w=' . $w . '&containerType=' . $containerType . '&l=' . $l;

                    $maxFileSizeMB = round($maxFileSize/(1024*1024),0);
                    $redirectUrl = $formUrl.'?'.$formUrlArg;
                    $alertMessage = str_replace('5', $maxFileSizeMB, Translate(447));
?>
                        </head>
                        <body>
                            <script type="text/javascript">
                                alert('<?=$alertMessage?>');
                                document.location = '<?=$redirectUrl?>';
                            </script>
                        </body>
                    </html>
<?php
                    die();
                }
            }
        }
?>
        <script type="text/javascript">
            //<![CDATA[
            var externalImageSave_border = false;

            function ferme_page()
            {
                adresse = window.opener.document.location.href;
                // quand on vient de l'INTERFACE DE COMPARAISON
                if (adresse.indexOf("FicheSocieteComparaison") >= 0) {
                    window.opener.focus();
                    // the color for Changer la photo link
                    color = "#0000FF";
                    if (externalImageSave_border)
                        color = "#FF0000";

                    window.opener.reload_image("<?=$prodFSC?>", "<?=$type_image?>", "<?=$reloadImageInfo?>", color);
                    window.close();
                } else if (window.opener.saved) {
                    window.opener.focus();
                    window.opener.saved("<?=$prodFSC?>",'manualcrop');
                    window.close();
                } else if (window.opener.externalImageSave) {
                    //reload images in new interface
                    window.opener.focus();
                    if (<?=(($type_image == 'logo') ? 'true' : 'false')?>) {
                        if (typeof window.opener.reload_logo == 'function') {
                            window.opener.reload_logo("<?=$prod?>","<?=$ext_modif?>");
                        }
                    } else {
                        window.opener.externalImageSave("<?=$prodFSC?>", externalImageSave_border,"<?=$reloadImageInfo?>");
                    }

                    window.close();
                } else if (window.opener.window.opener) {
                    try {
                        window.opener.window.opener.saved;
                        window.opener.window.opener.focus();
                        window.opener.window.opener.saved("<?=$prodFSC?>", 'manualcrop');
                    } catch(e) {}

                    window.opener.document.location.reload();
                    window.close();
                } else {
                    interfaceModif = ( adresse.indexOf("FicheSociete_ModifImageProduit.php") >= 0 );
                    ficheSociete   = ( adresse.indexOf("FicheSociete.php") >= 0 );
                    // quand on vient de l'INTERFACE DE MODIF DES PHOTOS ou de la FICHE SOCIETE
                    if (interfaceModif  || ficheSociete) {
<?php
                        if ($from) {
?>
                            window.opener.focus(); //debug IE7
                            window.opener.document.location.reload();
                            focus(); //debug IE7
                            window.opener.window.opener.focus(); //debug IE7
                            adresseGrandParent = window.opener.window.opener.document.location.href;
                            if(adresseGrandParent.indexOf("FicheSocieteComparaison") >= 0 ) {
<?php
                                //quand on vient de l'interface de comparaison apres avoir cliqué sur une image en ligne : droit = ''
                                //(ie. quand il n'y a pas 2 produits sur la ligne de comparaison)
                                //si on clique sur ces images, on doit recharger l'interface de comparaison pour faire aparaitre
                                //la différence
                                //(ie. quand la ligne a les 2 produits 'avant' et 'apres')
                                if ($droit == '') {
?>
                                    window.opener.window.opener.reload_image("<?=$prod?>","<?=$type_image?>","<?=$ext_modif?>");
<?php
                                } else {
?>
                                    window.opener.window.opener.document.location.reload();
<?php
                                }
?>
                            }

                            if (adresseGrandParent.indexOf("FicheSociete") >= 0) {
                                if (<?=(($type_image=='logo') ? 'true' : 'false')?>)
                                    window.opener.reload_logo("<?=$prod?>", "<?=$ext_modif?>");
                                else
                                    window.opener.window.opener.reload_image("<?=$prod?>","<?=$type_image?>");
                            }

                            focus(); //debug IE7
<?php
                        } else {
?>
                            window.opener.focus(); //debug IE7
                            if (interfaceModif)
                                window.opener.reload_image("<?=$prod?>");

                            if (ficheSociete) {
                                if (<?=( ($type_image=='logo') ? 'true' : 'false' )?>)
                                    window.opener.reload_logo("<?=$prod?>","<?=$ext_modif?>");
                                else
                                    window.opener.reload_image("<?=$prod?>","<?=$type_image?>");
                            }

                            focus(); //debug IE7
<?php
                        }
?>
                    } else {
<?php
                        if($type_image == "part" || $type_image == 'salon' || $type_image=="press") {
?>
                            window.opener.focus(); //debug IE7
                            if (typeof window.opener.reload_image == 'function') {
                                window.opener.reload_image("<?=$prod?>", "<?=$type_image?>");
                            }

                            focus(); //debug IE7
<?php
                        }
?>
                    }

                    window.opener.focus(); //pas debug IE7, c'est pour revenir à l'interface de retouche d'image avant de fermer la fenetre
                    window.close();
                }
            }

            //]]>
        </script>
        <?=$waitSearch->getHtmlHead()?>
    </head>
    <body class="bodyPopup" style="background-color:<?=$SITE_BGCOLOR?>;" >
<?php
            echo $waitSearch->getHtmlBody();
            flush();
            if ($type_image == "part") {
                $rep_image = "parution/parution";
            } else if ($type_image == 'salon') {
                $rep_image= 'salon/salon';
            } else {
                $rep_image = $type_image;
            }

            include_once Application::getPathBeginning() . "/restricted/FicheSociete_GestionImages.php";
            include_once Application::getPathBeginning() . "/restricted/FicheSociete_Requete.php";
            include_once Application::getPathBeginning() . "/private/DiPoPImageNe.class.php";

            if (!$apercu && !$compil) {
                if ($url_img){
                    $decoupe = preg_split("/\./", $url_img);
                } else {
                    $decoupe = preg_split("/\./", $_FILES['file_image']['name']);
                }

                $nb_mots = count($decoupe);
                $extension = $decoupe[$nb_mots-1];
                if ($type_image == "part" || $type_image == 'salon' || $type_image == "press") {
                    if ($type_image == "part" && isset($restaure) && TRUE == $restaure) {
                      $vo = $url_img;
                    } else {
                          $vo = charge_image_vo("/home/dirind/www/" . $SITE_NAME . "/images_" . $SITE_ID . "/" . $rep_image . "-vo",
                                                $prod,
                                                $_FILES['file_image'],
                                                $extension,
                                                $url_img);
                    }
                } else {
                    $urlRedirectImgTropPetite = '';
                    $phpExecPath = Application::getPathBeginning() . "/images_" . $SITE_ID . "/";
                    $vo = charge_image_vo($phpExecPath . $rep_image . "-vo",
                                          $prod . $ext_modif,
                                          $_FILES['file_image'],
                                          $extension,
                                          $url_img,
                                          '',
                                          $urlRedirectImgTropPetite);

                    if (PHPExec::isValidAbsolutePath($phpExecPath)) {
                        $chemin = $phpExecPath . $rep_image."-vo/";
                        $imgObj = new DiPopImageNe($chemin);

                        $extArray = array("jpg", "jpeg", "gif", "png", "tif", "bmp",
                                            "JPG", "JPEG", "GIF", "PNG", "TIF", "BMP");
                        $fileExists = FALSE;
                        //on copie l'image aussi en version fo
                        foreach ($extArray AS $currentExtension) {
                            $imgPath = $phpExecPath . $rep_image . "-fo/" . $prod . $ext_modif . "." . $currentExtension;
                            if (file_exists($imgPath)) {
                                $fileExists = TRUE;
                                break;
                            }
                        }

                        if (FALSE === $fileExists) {
                            $imgObj->copy_image($phpExecPath . $rep_image . "-vo/" . $prod . $ext_modif . "." . $extension,
                                                $phpExecPath . $rep_image . "-fo/" . $prod . $ext_modif . "." . $extension);
                        }
                    } else {
                        PHPExec::notifyValidationError();
                    }
                }

                if ($vo) {
                    echo "<!--le chargement s'est bien passé-->";
                } else {
                    echo $waitSearch->cacher();
?>
                    <div style="color:red;font-size:16px;margin:20px;text-align:center;font-weight:bold;">
                        <u><?=Translate(1534)?></u>
                    </div>
                    <div style="margin:20px;text-align:center;">
                        <?=Translate(1535)?>
                    </div>
<?php
                    if ($_FILES["file_image"]["error"] == 4 && isset($_FILES['file_image'])) {
?>
                        <div style="color:red;font-size:16px;margin:20px;text-align:center;font-weight:bold;">
                            <u><?=Translate(1536)?></u>
                        </div>
<?php
                    } else if ($_FILES["file_image"]["error"] != 4 && isset($_FILES['file_image'])) {
                        require_once '/home/dirind/www/www/scripts/mail_multipart.fun.php';
                        $to         = _SUPPORT_ . make_fin_url();
                        $subject    = 'Espace disque insuffisant pour transfert d\'images';
                        $html       = null;
                        $text       = 'Il y a eu un probleme lors du transfert d\'images pour l\'image: (societe : ' . $s . ') produit : ' . $prod . $ext_modif.' => ' . $_FILES['file_image'] . ' !! ' . "\n" . 'FILES :' . "\n" . implode("\n",$_FILES['file_image']) . 'Surement un probleme d\'espace disque sur ' . exec('hostname') . "\n";
                        $moreheader = null;
                        $format     = 'TXT';
                        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
                    }
                    die();
                }
            } else {
                if ("press" == $type_image) {
                    $taille_rep = "vo";
                } else {
                    //si on est pas en compilation ou en apperçu (exemple si on est en recadrage)
                    $taille_rep = "fo";
                }

                if ($type_image=="press" || $type_image == "part" || $type_image == 'salon') {
                    $vo = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-" . $taille_rep . "/" . $prod . "." . $ext;
                } else {
                    $vo = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-" . $taille_rep . "/" . $prod . $ext_modif . "." . $ext;
                }
            }

            if (!file_exists($vo)) {
                $phpExecPath = Application::getPathBeginning() . "/images_" . $SITE_ID . "/";
                if ($type_image=="press" || $type_image == "part" || $type_image == 'salon') {
                    $urlVo = $phpExecPath . $rep_image . "-fo/" . $prod . "." . $ext;
                } elseif ($type_image == 'logoVisitor') {
                    $urlVo = $phpExecPath . $rep_image . "-g/" . $prod . "." . $ext;
                } else {
                    $urlVo = $phpExecPath . $rep_image . "-vo/" . $prod . $ext_modif . "." . $ext;
                }

                if (PHPExec::isValidAbsolutePath($phpExecPath)) {
                    $imgObj = new DiPopImageNe($urlVo);
                    $imgObj->copy_image($urlVo, $vo);
                } else {
                    PHPExec::notifyValidationError();
                }

                if (!file_exists($vo)) {
                    echo $waitSearch->cacher();
?>
                    <div style="color:red;font-size:16px;margin:20px;text-align:center;font-weight:bold;">
                        <u><?=Translate(1534)?></u>
                    </div>
                    <div style="color:white;margin:20px;text-align:center;">
                        <?=Translate(1535)?>
                    </div>
<?php
die();
                }
            }

            if ($fromVO == '1') {
                $urlVo = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-vo/" . $prod . $ext_modif . "." . $ext;
                $img = new DiPoPImageNe($urlVo);

                if ($type_image == "logo") {
                    $img->save_image_fo_societe($prod, $ext_modif);
                } else {
                    $img->save_image_fo_produit($prod, $ext_modif);
                }
            }
            //////////////////////////////////////////////////////////////////////////////////////////
            //									LOGO
            //////////////////////////////////////////////////////////////////////////////////////////
            if ($type_image == "logo") {
                $log_profil = ($profil == 'CLIENT' ? 'CLIENT' : 'INTERNE');
                $_type_modif = (imageExist('logo', $s) ? 'MODIFICATION' : 'AJOUT');
                logAction($s, $log_profil, 'LOGO_SOC', $s, $_type_modif, ucfirst(mb_strtolower($_type_modif, PROJECT_CHARSET)) . ' du logo de la societe ' . $s);
                //création de l'image
                $src_dep = $vo;
                $img = new DiPoPImageNe($src_dep);
                //s'il y a des parametres de recadrage
                if ($crop) {
                    //réglage du recadrage
                    $img->recadrer($crop_x, $crop_y, $crop_w, $crop_h);
                    if (!$apercu) {
                        //recadrage (les p, pp et g sont sauvées ci-apres)
                        $img->save_image_fo_societe($prod, $ext_modif);
                        if ($ext != "jpg") {
                            $result = unlink($src_dep);
                        }
                        //on re-crée l'image en partant de la fo recadrée (pour recadrages succéssifs)
                        $img = new DiPoPImageNe(Application::getPathBeginning() . "/images_" . $SITE_ID . "/logo-fo/" . $prod . $ext_modif . ".jpg");
                    }
                }

                //si on doit compiler les images
                if (!$apercu) {
                    //enregistrement
                    $img->save_images_societe_g($prod, $ext_modif);
                    $img->save_images_societe_p($prod, $ext_modif);
                    $img->save_images_societe_pp($prod, $ext_modif);
                    $ferme_page = true;
                } else {
                    //si on fait juste un apperçu
                    $dest_g = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-g/tmp/"  .$prod . $ext_modif . ".gif";
                    $dest_p = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-p/tmp/" . $prod . $ext_modif . ".gif";
                    $dest_pp = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-pp/tmp/" . $prod . $ext_modif . ".gif";

                    if ($crop) {
                        $tmp_g = "/home/dirind/tmp_ressources/" . $prod . $ext_modif . ".gif";
                        $img->save($tmp_g);
                        $img = new DiPoPImageNe($tmp_g);
                    }

                    $img->retailler_surface(28000);
                    $img->save($dest_g);
                    $img->retailler_ratio(0.5);
                    $img->save($dest_p);
                    $img->retailler_ratio(1/2.4);
                    $img->save($dest_pp);
                    if ($crop) {
                        if (PHPExec::isValidAbsolutePath($tmp_g)) {
                            $img->remove_image($tmp_g);
                        } else {
                            PHPExec::notifyValidationError();
                        }
                    }
?>
                    <img src="<?=str_replace(Application::getPathBeginning(),"",$dest_g)."?rnd=".mt_rand(0,10000)?>"/><br/>
                    <img src="<?=str_replace(Application::getPathBeginning(),"",$dest_p)."?rnd=".mt_rand(0,10000)?>"/><br/>
                    <img src="<?=str_replace(Application::getPathBeginning(),"",$dest_pp)."?rnd=".mt_rand(0,10000)?>"/><br/>
<?php
                }

                if (!$modifSansComparaison) {
                    $champs = array('ModifLogo' => '1');
                    echo $tools->majModifSocieteStand($s, $champs, $profil);
                }
            }

            //////////////////////////////////////////////////////////////////////////////////////////
            //									PARTENAIRES / SALONS
            //////////////////////////////////////////////////////////////////////////////////////////
            elseif ($type_image=="part" || $type_image == 'salon' ) {
                //creation des images partenaire
                $src_dep = $vo;
                $img = new DiPoPImageNe($src_dep);

                if ($crop) {
                    $img->recadrer($crop_x, $crop_y, $crop_w, $crop_h);
                }

                if (!$apercu) {
                    if ($crop) {
                        $tmp_g = "/tmp/" . $prod . ".gif";
                        $img->save($tmp_g);
                        $img = new DiPoPImageNe($tmp_g);
                    }

                    if ($type_image == 'salon') {
                        $img->save_images_salon($prod);
                    } else {
                        $img->save_images_part($prod);
                    }

                    if ($crop) {
                        if(PHPExec::isValidAbsolutePath($tmp_g)){
                            $img->remove_image($tmp_g);
                        }
                        else{
                            PHPExec::notifyValidationError();
                        }
                    }

                    $ferme_page = true;
                } else {
                    $dest_g = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-g/" . $prod . ".apercu.gif";
                    $dest_p = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-p/" . $prod . ".apercu.gif";
                    $dest_pp = Application::getPathBeginning() . "/images_" . $SITE_ID . "/" . $rep_image . "-pp/" . $prod . ".apercu.gif";
                    if ($crop) {
                        $tmp_g = "/home/dirind/tmp_ressources/" . $prod . ".apercu.gif";
                        $img->save($tmp_g);
                        $img = new DiPoPImageNe($tmp_g);
                    }

                    $img->retailler_surface(28000);
                    $img->save($dest_g);
                    $img->retailler_ratio(0.5);
                    $img->save($dest_p);
                    $img->retailler_ratio(1 / 2.4);
                    $img->save($dest_pp);
?>
                    <img src="<?=str_replace(Application::getPathBeginning(), "", $dest_g) . "?rnd=" . mt_rand(0, 10000)?>"/><br/>
                    <img src="<?=str_replace(Application::getPathBeginning(), "", $dest_p) . "?rnd=" . mt_rand(0, 10000)?>"/><br/>
                    <img src="<?=str_replace(Application::getPathBeginning(), "", $dest_pp) . "?rnd=" . mt_rand(0, 10000)?>"/><br/>
<?php
                }

                if (TRUE == $restaure && isset($id)) {
                    $ferme_page = TRUE;
                    $query = 'DELETE FROM ImagePartBrokenLinks WHERE ID=' . $id;
                    mysql_load_balanced_query($query);
                }
            }

            //////////////////////////////////////////////////////////////////////////////////////////
            //									VISITOR LOGO
            //////////////////////////////////////////////////////////////////////////////////////////
            elseif ($type_image == 'logoVisitor') {
                $src_dep = $vo;
                $img = new DiPoPImageNe($src_dep);
                if ($crop) {
                    //à voir si met le même principe de recadrage succéssifs (ils n'ont pas demander, si oui cf. produits)
                    $img->recadrer($crop_x, $crop_y, $crop_w, $crop_h);
                }

                //si on doit compiler
                if(!$apercu){
                    $img->save_images_visiteurPro($prod);
                    $ferme_page = TRUE;
                }
            }

            if ($ferme_page) {
?>
                <script type="text/javascript">
                    //<![CDATA[
                    ferme_page();
                    //]]>
                </script>
<?php
            } else {
                echo $waitSearch->cacher();
            }
?>
    </body>
</html>
