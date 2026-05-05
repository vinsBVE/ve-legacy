<?php
// manque image drapeau
// Manque bouton enregistré dans les 4 langues
/**
 * Modification d'une description Univers...
 * dans cette popup on ne presente qu'une langue (la langue sélectionnée)
 * et on ne peut modifier que la description
 *
 * @param idUnivers = id de l'univers à modifier
 * @param $lg = langue de l'univers a modifier
 *
 */
include_once Application::getPathBeginning() . "/scripts/header_global.inc.php";
include_once Application::getPathBeginning() . "/scripts/FormCreate.class.php";
include_once Application::getPathBeginning() . "/restricted/restricted_auth.fun.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete.const.php";
include_once Application::getPathBeginning() . "/restricted/OutilsDeModification.class.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
require_once Application::getPathBeginning() . "/restricted/string.inc.php";
include_once Application::getPathBeginning() . "/restricted/FicheSociete_TabLangues.php";

Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
$waitSearch = new waitSearch(Translate(1004, $lg));

if (!$l) {
    $l = "En";
}

//les bouttons
$imgBaseUrl  = 'https://' . make_url_site($l, 'img') . '/images_' . $__GLOB__->SITE_ID() . '/2ai';
$formMethode = 'post';

$nb = 0;
$countLang = count($tab_langues_full);
foreach ($tab_langues_full as $lang) {
    $groupe .= "Groupe" . $lang;
    $desc   .= "Desc" . $lang;
    $nb++;
    if ($countLang > $nb) {
        $groupe .= ", ";
        $desc   .= ", ";
    }
}

$res = mysql_load_balanced_query("
	SELECT
		$groupe,
		$desc
	FROM GroupeCat
	WHERE ID = '" . $idUnivers . "'
") or die(mysql_error());

$objInfo = mysql_fetch_assoc($res);
$titre = array();
$desc  = array();
foreach ($tab_langues_full as $lang) {
    $titre{$lang} = $objInfo['Groupe' . $lang];
    $desc{$lang} = $objInfo['Desc' . $lang];
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
        <link rel="stylesheet" type="text/css" href="/restricted/FicheSociete_Style.css">
        <style type="text/css">
            body {
                margin-left: 0px;
                margin-top: 0px;
                margin-right: 0px;
                margin-bottom: 0px;
                background-color: <?=$compar ? $__GLOB__->GetVar("SITE_BGCOLOR") : "#808080"?>
            }
        </style>
        <script type="text/javascript" src="/restricted/FicheSociete.js"></script>
        <script type="text/javascript" src="/scripts/win_utils.js"></script>
        <script type="text/javascript" src="/restricted/FicheSociete_ViewIDP.js"></script>
        <script type="text/javascript">
            //<![CDATA[
            var idunivers = '<?=$idUnivers?>';
            var currentlg = '<?=$lg; ?>';
            var langues = Array(<?= "'".join("', '",$tab_langues_full)."'" ?>);
            var longueurDesc = Array();
            var maDesc = Array();
            var lang = false;
            var lg_dem = langues[0];
            var img_url_base = 'https://<?=make_url_site($l,'img')?>/images_<?=$__GLOB__->SITE_ID()?>/2ai';

            function nl2br(string){
                retour = string.replace(/\n/g,'<br />');
                return retour;
            }

            /**
             * Pour les texte pouvant comporter des caractères et/ou encodages foireux...
             * on envoi le texte à une script ajax qui nous le retourne tel qu'il l'a recu.
             * S'il y a une différence entre le texte d'origine et le texte retourné,
             * on affiche le texte retourné en avertissant l'utilisateur qu'il peut y avoir
             * des problèmes on demande sa confirmation.
             */
            function checkTextAndWarn(id) {
                var descWidget = document.getElementById(id);
                var originalText = descWidget.value;
                var postData = 'textToCheck='+escape(originalText).replace(new RegExp('\\+', 'g'), '%2B');
                var ajaxeur = create_xmlhttp();
                var textIsStillGarbled;
                var returnedText;
                var warningMsg;
                var isGarbeledRegexp = new RegExp('%u[A-Z0-9]{4}');
                ajaxeur.open('post', '/restricted/FicheSociete_CleanPostedText.php', false);
                ajaxeur.setRequestHeader('Content-Type','application/x-www-form-urlencoded');

                ajaxeur.send(postData);
                if(ajaxeur.readyState == 4){
                    returnedText = ajaxeur.responseText;
                }
                descWidget.value = returnedText;
                if (descWidget.value.search(isGarbeledRegexp) == -1) {
                    return true;
                }
                else {
                    warningMsg = 'Le texte que vous avez collé contient des caractères spéciaux que je n\'ai pas su remplacer par leur équivalent. Cliquez sur OK pour vérifier le texte tel qu\'il a été modifié dans le champ de saisie. Si vous désirez tout de même enregistrer le texte sans vérification cliquez sur annuler.';
                    return !confirm(warningMsg);
                }
            }

            function save_form() {
            }

            // On passe lang pour savoir quelle form poster.
            function soumettre() {
                var longueurDESC = new Array();
                <?=$waitSearch->afficher(false)?>

            <?php foreach ($tab_langues_full as $langue) { ?>
                    var lang = "<?=$langue?>";
                    maDesc[lang] =  document.getElementById("DescText"+lang).value.replace(/\s*$/,"");
                    maDesc[lang] = unescape(encodeURIComponent(maDesc[lang]);
                    document.getElementById("DescText"+lang).value = maDesc[lang];
                    longueurDESC[lang] = document.getElementById("DescText"+lang).value.replace(/<[^>]*>/g, "").length;
                    if((longueurDESC[lang] < <?php echo DESC_UNIV_MIN_LENGTH; ?> || longueurDESC[lang] > <?php echo DESC_UNIV_MAX_LENGTH; ?>) && longueurDESC[lang] != 0){
                        if (document.getElementById('waitsearch')) hideWaitSearch();
                        alert("<? echo remplaceDescUnivLength(Translate(183, $l));?>\n<?php echo Translate(733, $l);?> "+longueurDESC[lang]);
                        document.getElementById("DescText"+lang).focus();
                        return false;
                    }
                <?php
                // Primo on a besoin de l'id du champ qui contient la description. On affiche aussi le waitSearch.
                ?>
                    id = 'DescText'+lang;
                <?php
                // Ensuite on transforme et on vérifie les caractères spéciaux
                // Note: l'utilisateur (tecos ou comm) peut bypasser la vérificaiton même s'il y a des
                // problèmes en cliquant sur "annuler" dans le popup.
                ?>
                    if (checkTextAndWarn(id)) {
                        data = document.getElementById(id).name+'='+escape(document.getElementById(id).value).replace(new RegExp('\\+'), '%2B');
                        data+= '&'+document.getElementById(id.replace('Desc', 'oold_Desc')).name+'='+escape(document.getElementById(id.replace('Desc', 'oold_Desc')).value).replace(new RegExp('\\+'), '%2B');

                        var url = document.getElementById('FormID'+lang).getAttribute('action');
                        xmlhttp = create_xmlhttp();
                        xmlhttp.open("post",url,true);
                        xmlhttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');

                        xmlhttp.send(data);
                    }
            <?php }	?>
                window.close();
            }
            //]]>
        </script>

        <?=$waitSearch->getHtmlHead()?>
        <title>Description d'un univers</title>
    </head>

    <body style="text-align: center;">
        <?=$waitSearch->getHtmlBody()?>

<?php
        $lang_default = 'En';
        foreach ($tab_langues_full as $lang) {
            $formAction        = 'https://' . make_url_site($l) . '/restricted/FicheSociete_SaveUnivers.php?idUnivers=' . $idUnivers . '&lg=' . $lang;
            $boutonEnregistrer = '<img src="' . $imgBaseUrl . '/save-' . $lang . '.gif" onclick="soumettre();return false;" style="cursor:pointer;" alt="Enregistrer"/>';
            $idForm            = "FormID" . $lang;
?>
            <form action="<?=$formAction?>" method="post" id="<?=$idForm?>">
                <table style="border: 0px; width: 90%;">
                    <tr>
                        <td style="vertical-align: top;" id="td_form_FormID">
                            <table cellspacing="0" cellpadding="0" style="text-align: center;">
                                <tr>
                                    <td>
                                        <table cellspacing="0" style="width: 600px">
                                            <tr style="background-color: <?=Application::getSiteFgColor()?>; color: white;">
                                                <td style="padding-top: 5px; padding-bottom: 5px; text-align: center;">
                                                    <b><font size="2"><?=Translate(179,$lang)?></font>
                                                </b>&nbsp; <img src="https://<?=make_url_site($lang_default, "img")?>/images_<?=Application::getSiteId()?>/2ai/flag-<?=$lang?>.gif" alt="flag-<?=$lang?>" />
                                                <!--Warning pour signifier que l'anglais est visible partout si il n'y a pas d'autre langue-->
                                                    <div style="width: 80%; font-size: 14px; margin: 5px auto; padding: 3px; font-weight: bold; border: solid 1px;">
                                                        Ex. de lien : <?php echo htmlentities('<a href="https://www.directindustry.com">LIEN</a>', ENT_COMPAT, PROJECT_CHARSET)?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="background-color: white;">
                                                <td style="text-align: center;">
                                                    <table>
                                                        <tr>
                                                            <td colspan="2"><?=$titre{$lang}?></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr style="background-color: #C0C0C0;">
                                                <td style="padding-left: 5px; padding-right: 5px;">
                                                    <font style="color: white;" size="1" color="#FFFFFF">
                                                         <?=Translate(181,$lang)?>
                                                    </font>&nbsp; <font size="1"><?=remplaceDescUnivLength(Translate(183, $lang))?></font>
                                                </td>
                                            </tr>
                                            <tr style="background-color: #C0C0C0;">
                                                <td
                                                    style="text-align: center; padding-left: 5px; padding-right: 5px;">
                                                    <textarea cols="80" rows="17" name="DescText<?=$lang?>" id="DescText<?=$lang?>"><?=stripcslashes(quotemeta($desc{$lang}))?></textarea>
                                                    <textarea style="display:none;" name="oold_DescText<?=$lang?>" id="oold_DescText<?=$lang?>"><?=stripcslashes(quotemeta($desc{$lang}))?></textarea>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr style="width: 100%; text-align: center; background-color: white;">
                                    <td>
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="text-align: center;" colspan="2">
                                                <?=$boutonEnregistrer?>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </form>
<?php
        }
?>
        <script type="text/javascript">
            if (document.getElementById('waitsearch')) hideWaitSearch();
            document.getElementById("DescText<?=$lg?>").focus();
        </script>
        <?=$waitSearch->cacher()?>
    </body>
</html>
