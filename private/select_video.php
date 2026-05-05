<?php
/**
 * interface de recherche/vérification des video
 */
//inclusions
include_once Application::getPathBeginning() . '/scripts/load_balancer.php';
include_once Application::getPathBeginning() . '/scripts/utils.fun.php';
include_once Application::getPathBeginning() . '/private/statutcom.inc.php';
include_once Application::getPathBeginning() . '/private/statutVideo.inc.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/restricted/traitementVideo.class.php';
include_once Application::getPathBeginning() . '/restricted/divChoixLangue.class.php';
include_once Application::getPathBeginning() . '/restricted/lecteurVideo.class.php';
include_once Application::getPathBeginning() . '/restricted/select_video.inc.php';
include_once Application::getPathBeginning() . '/restricted/waitSearch.class.php';
include_once Application::getPathBeginning() . '/restricted/simuleTitle.class.php';
include_once Application::getPathBeginning() . '/restricted/helpZone/helpZoneAffichage.class.php';
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

$aVideosToFlush = array();
//initialisations
$waitSearch = new waitSearch("Veuillez patienter");
$lecteur = new lecteurVideo('lecteurVideo');
$objSimuleTitle = new simuleTitle("dégradé", '1px solid ' . $SITE_FGCOLOR, 400);
$objSimuleTitle->transparance = 85;
$divChoixLangue = new divChoixLangue('/private/select_video_changeLangue.ajax.php');
$objUrlTMP = $__GLOB__->createObject("UrlTool", 'UrlTool', array(false));

//valeurs par défaut de la page
if (!isset($langues)) {
    $langues = array('Fr', 'En', 'De', 'Es', 'It');
}
if (!isset($statutVideo)) {
    $statutVideo = '0-1';
}
if (!isset($verifVideo)) {
    $verifVideo = '0';
}
if (!isset($todo)) {
    $todo = "Rechercher"; // (pour lancer la recherche lors du premier chargement)
}
if (!isset($sqlOrderListeVideo)) {
    $sqlOrderListeVideo = "creation";
}
if (!$nbParPage) {
    $nbParPage = 20;
}
if (!$page) {
    $page = 1;
}
/**
 * this part is used to grabbed the main url
 * first by grabbing the hostname and then merge it with domain name
 * for example :
 * current link : http://www.directindustry.com/private/xxx.php
 * $mainURL : www.directindustry.com/private/xxx.php
 * $domainName : www.directindustry.com
 */
$mainURL = $_SERVER["SERVER_NAME"];
$pattern = "." . mb_strtolower($__GLOB__->SITE_LABEL(), PROJECT_CHARSET);
$result = explode($pattern, $mainURL);
$domainName = $result[0] . "." . make_fin_url();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?= $l ?>" xml:lang="<?= $l ?>">
    <head>
        <title>VIDEO</title>
        <style>
            a{
                color:#FFFFFF;
                text-decoration:none;
            }
            a:hover{
                color:#FF3333;
            }
        </style>
        <script type="text/javascript" src="/scripts/json.js"></script>
        <script type="text/javascript" src="/restricted/ajax.js"></script>
        <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
        <script type="text/javascript">
            //<![CDATA[
            function valider_verif(){
                document.recherche.todo.value = 'valider_verif';
                document.recherche.submit();
            }

            function go_to_page(page){
                document.recherche.page.value = page;
                document.recherche.submit();
            }

            function passer_a_a_traiter(){
                if(confirm('Etes-vous sûr de vouloir passer à "à traiter" toutes les videos sélectionnées ?')){
                    document.recherche.todo.value = 'passer_a_a_traiter';
                    document.recherche.submit();
                }
            }

            function passer_a_non_valide(){
                if(confirm('Etes-vous sûr de vouloir passer à "non valide" toutes les videos sélectionnées ?')){
                    document.recherche.todo.value = 'passer_a_non_valide';
                    document.recherche.submit();
                }
            }

            function passer_a_online(){
                if(confirm('Etes-vous sûr de vouloir passer à "OK" toutes les videos sélectionnées ?')){
                    document.recherche.todo.value = 'passer_a_OK';
                    document.recherche.submit();
                }
            }
            function passer_a_supprimer(){
                if(confirm('Etes-vous sûr de vouloir supprimer toutes les videos sélectionnées ?')){
                    document.recherche.todo.value = 'passer_a_supprimer';
                    document.recherche.submit();
                }
            }
            function refaire_cache(){
                if(confirm('Etes-vous sûr de vouloir refaire le cache de toutes les videos sélectionnées ?')){
                    document.recherche.todo.value = 'refaire_cache';
                    document.recherche.submit();
                }
            }

            function check_all_video(state){
                tab_str = document.getElementById('vid_list').value;
                var tab_id = tab_str.split(",");
                for(var i = 0; i < tab_id.length; i++){
                    document.getElementById('vid_verif_'+tab_id[i]).checked = state;
                }
            }

            function cocheVerif(e, id){
                if(e.checked){
                    document.getElementById('labelVerif_'+id).innerHTML = '(déja vérifiée)';
                }
                else{
                    document.getElementById('labelVerif_'+id).innerHTML = '(pas encore vérifiée)';
                }
            }

            function remplaceFlvParVo(idVideo){
                showWaitSearch();
                var url = "http://<?= $domainName ?>/private/select_video_remplaceFlvParVo.ajax.php?idVideo="+idVideo;
                rep = sjaxIt(url);
                hideWaitSearch();
                go_to_page(1);
            }

            function mail_propose_aide(typeMail, idSociete, idProduit,typeVideo){
                envoi_mail = window.open('http://<?= make_url_site($l) ?>/private/envoi_mail_aide_video.php?typeMail='+typeMail+'&idSociete='+idSociete+'&idProduit='+idProduit+'&typeVideo='+typeVideo,'mailVideo','width=1000,height=800,resizable=1,scrollbars=1');
                envoi_mail.focus();
            }

            //debut fonction clique
            var eClic='null';
            var memCoul='';

            function clique(e){
                if (eClic!='null') {
                    eClic.style.backgroundColor = memCoul;
                }
                memCoul = e.style.backgroundColor;
                e.style.backgroundColor = '#000000';
                eClic=e;
            }
            //fin fonction clique
            //]]>
        </script>
        <?php
        echo $lecteur->getHEAD();
        $divChoixLangue->getHead();
        echo $waitSearch->getHtmlHead();
        echo $objSimuleTitle->getJavascript();
//Ajout du javascript pour afficher l'aide
        echo jsAide();
        ?>
    </head>
    <body style="background-color:<?= $SITE_BGCOLOR ?>;text-align:center;" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
        <?php
// affichage du bouton activer / désactiver l'aide
        echo '<div style="position:relative;float:left;margin-top:3px;margin-left:3px;width:40px;">';
        echo "<input type=\"image\" src=\"../images_" . $SITE_ID . "/2ai/picto_aide_open.gif\" value=\"afficher l'aide\" onclick=\"afficherBulles();\" alt=\"Activer l'aide\" title=\"Activer l'aide\"/>\n";
        echo "<input type=\"image\" src=\"../images_" . $SITE_ID . "/2ai/picto_aide_close.gif\" value=\"cacher l'aide\" onclick=\"cacherBulles()\" alt=\"Fermer l'aide\" title=\"Fermer l'aide\"/>";
        echo '</div>';
// déclaration des aides sur les cellules du bandeau haut de recherche
        $bFirstLine = true;
        $help00 = new helpZoneAffichage("selectvideo", "tabvideos", "1px solid red");
        $help0 = new helpZoneAffichage("selectvideo", "colave", "1px solid red");
        $help1 = new helpZoneAffichage("selectvideo", "colaverifier", "1px solid red");
        $help2 = new helpZoneAffichage("selectvideo", "colatraiterpdf", "1px solid red");
        $help3 = new helpZoneAffichage("selectvideo", "colencourspdf", "1px solid red");
        $help4 = new helpZoneAffichage("selectvideo", "colatraiter", "1px solid red");
        $help5 = new helpZoneAffichage("selectvideo", "colencours", "1px solid red");
        $help6 = new helpZoneAffichage("selectvideo", "colenerreur", "1px solid red");

        $help7 = new helpZoneAffichage("selectvideo", "colid", "1px solid red");
        $help8 = new helpZoneAffichage("selectvideo", "coltype", "1px solid red");
        $help9 = new helpZoneAffichage("selectvideo", "colproduit", "1px solid red");
        $help10 = new helpZoneAffichage("selectvideo", "colsociete", "1px solid red");
        $help11 = new helpZoneAffichage("selectvideo", "collangue", "1px solid red");
        $help12 = new helpZoneAffichage("selectvideo", "colstatut", "1px solid red");
        $help13 = new helpZoneAffichage("selectvideo", "colthumbnail", "1px solid red");
        $help14 = new helpZoneAffichage("selectvideo", "colverifiee", "1px solid red");
        $help15 = new helpZoneAffichage("selectvideo", "colmail1", "1px solid red");
        $help16 = new helpZoneAffichage("selectvideo", "colmail2", "1px solid red");

        $help_tab1 = array(0 => $help0, 1 => $help1, 2 => $help2, 3 => $help3, 4 => $help4, 5 => $help5, 6 => $help6);
        echo $lecteur->getLecteurVideoBody();
        $divChoixLangue->getBody();
        echo $waitSearch->getHtmlBody();
        echo $objSimuleTitle->getDiv();
        flush();
        ?>
        <br/>
        <font color='#FFFFFF' size="4" face="Arial,helvetica,sans-serif">VIDEOS</font>
        <br/>
        <?php
        $NoteDebug->Calque();
        $NoteDebug->Comment("\$_REQUEST = " . var_export($_REQUEST, true) . " \n");
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////    ACTIONS DU FORMULAIRE   ///////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//voir avec Delphine si on met "vérifiée" à toutes actions ou seulement quand c'est précisé
        if ($todo == "valider_verif") {
// Si on à cliqué sur un des quatre boutons (en debut et en fin de liste)
            if ($vid_list) {
                /* 	normalement on est pas censé remettre verif à 0 (vérifier c'est vérifier)
                  mais si on veut le faire, il faut décommenter les 2 lignes suivantes
                  $sql = "UPDATE videoProduit
                  SET verif = 0
                  WHERE ID IN (".$vid_list.") ";
                  $rep = mysql_load_balanced_query($sql);
                 */
                if ($vid_verif) {
                    $sql = "UPDATE videoProduit
					SET verif = 1,
						dateMAJ = now()
					WHERE ID IN (" . implode(', ',
                                                                                                      $vid_verif) . ") ";
                    $rep = mysql_load_balanced_query($sql);
                }
            }
        }
// Si on à cliqué sur le bouton "passer à 'à traiter'"
        if ($todo == "passer_a_a_traiter") {
            if ($vid_verif) {
                $sql = "UPDATE videoProduit
				SET statut = 3,
					dateMAJ = now()
				WHERE ID IN (" . implode(', ',
                                                                                                                  $vid_verif) . ") ";
                $rep = mysql_load_balanced_query($sql);
            }
        }

// Si on à cliqué sur le bouton "passer à 'non valide'"
        if ($todo == "passer_a_non_valide") {
            if ($vid_verif) {
                $sql = "UPDATE videoProduit
				SET statut = 0,
					dateMAJ = now()
				WHERE ID IN (" . implode(', ',
                                                                                                                  $vid_verif) . ") ";
                $rep = mysql_load_balanced_query($sql);
            }
        }
// Si on à cliqué sur le bouton "passer à 'supprimer'"
        if ($todo == "passer_a_supprimer") {
            if ($vid_verif) {
                foreach ($vid_verif as $idSupp) {
                    $vidSupp = new traitementVideo($idSupp);
                    $vidSupp->supprimer();
                    $aVideosToFlush[] = $idSupp;
                }
            }
        }
// Si on à cliqué sur le bouton "passer à 'Online'"
        if ($todo == "passer_a_OK") {
            if ($vid_verif) {
                //pour chaque id video: enlève du tableau si le statut est à "à traiter"
                //(Une vidéo ne peut pas etre OK si elle n'a pas été traitée)
                foreach ($vid_verif as $idOK) {
                    $video = new traitementVideo($idOK);
                    if ($video->statut != '3') {
                        $idTraitees[] = "$idOK";
                        $aVideosToFlush[] = $idOK;
                    } else {
                        $idPasTraitees[] = "$idOK";
                    }
                }
                if (count($idTraitees) > 0) {
                    //MAJ BDD des vidéos OK
                    $sql = "UPDATE videoProduit
					SET statut = 1,
						dateMAJ = now()
					WHERE ID IN (" . implode(', ', $idTraitees) . ") ";
                    $rep = mysql_load_balanced_query($sql);
                }
            }
        }

// On recherche les IdSociete des videos mises à jour.
        $aVideosToFlush = array_unique($aVideosToFlush);
        if (is_array($aVideosToFlush))
                foreach ($aVideosToFlush as $key => $id) {
                $aVideosToFlush[$key] = mysql_real_escape_string($id);
            }
        $sql = 'SELECT
            	DISTINCT ( CASE
            	WHEN vp.typeVideo=\'corporate\' THEN vp.idProduit
				WHEN vp.typeVideo=\'produit\' AND RefSociete IS NOT NULL THEN RefSociete
				ELSE 0
				END) as societeId
		FROM
			' . $SITE_ID . '.videoProduit vp
			LEFT JOIN ' . $SITE_ID . '.Produit p ON (vp.idProduit = p.ID AND vp.typeVideo=\'produit\')
		WHERE
			p.id IN (\'' . implode('\',\'',
                                                                                                                                                                                                                                                                                                                                                                                                            $aVideosToFlush) . '\')';

        $res = mysql_query($sql);

        if ($res !== FALSE) {
            // Puis, on met le flag du forceFlush à 1.
            while ($row = mysql_fetch_assoc($res)) {
                // A la fin de l'update de chaque produit, on force les varnish.
                updateForceFlushFlag($row["societeId"], $SITE_ID);
            }
        }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////    RECHERCHE .. ////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        if ($idVideo != '') {
            $where = "WHERE vp.id = $idVideo";
        } else {
            //préparation des critère de selection
            $where = 'WHERE 1 ';
            if ($idSoc != '') {
                $where .= "AND s.ID = $idSoc ";
            }
            if ($nomSoc != '') {
                $where .= "AND s.Nom LIKE '$nomSoc' ";
            }
            // Si on filtre uniquement sur les vidéos produits
            if ($idProduit != '' && $sqlOrderListeVideo == "produit") {
                $where .= "AND p.ID = $idProduit ";
            }
            $where .= "AND (0 ";
            if (count($langues) > 0) {
                foreach ($langues as $lgVideo) {
                    $where .= "OR vp.langue = '$lgVideo' ";
                }
            }
            $where .= ") ";

            if ($statutVideo != '') {
                if ($statutVideo == '0-1') {
                    $where .= "AND (vp.statut = '0' OR vp.statut= '1')";
                } else {
                    $where .= "AND vp.statut = $statutVideo ";
                }
            }
            if ($verifVideo != '') {
                $where .= "AND vp.verif = $verifVideo ";
            }
        }

        /**
         * Valeurs possibles pour l'ordre de tri des résultats de la recherche de video :
         * creation : date de creation DESC
         * maj      : date de derneire mise a jour DESC
         * produit  : nom du produit associé ASC (on affiche pas les videos corporate dans ce cas)
         * societe  : nom de la societe ASC
         *
         *
         */
// Indique si on doit afficher les videos corporate ou non (true par defaut, on ne les affiches pas uniquement quand tri par produit)
        $joinCorporate = true;

        switch ($sqlOrderListeVideo) {
            case 'maj':
                $orderByString = 'dateMAJ desc';
                break;

            case 'societe':
                $orderByString = 'idSociete';
                break;

            case 'produit':
                $orderByString = 'vp.idProduit asc';
                $joinCorporate = false;
                break;

            case 'creation':
            default:
                $orderByString = 'dateCrea desc';
                break;
        }

        $sql = "
	SELECT
		vp.*,
        DefinitionLight.content AS KWFrSing,
		s.ID AS idSociete,
		s.Nom AS nomSociete,
		s.PWD,
		s.StatutCom,
        DefinitionLight.content AS motcle,
		p.Marque AS marque
    FROM
		videoProduit vp
        INNER JOIN Produit p ON p.ID=vp.idProduit
        LEFT JOIN DefinitionLight
            ON DefinitionLight.scenarioId = p.scenarioId
        INNER JOIN Societe s ON p.refSociete=s.ID
        $where
            AND vp.typeVideo='produit'
            AND DefinitionLight.language = 'Fr'
            AND DefinitionLight.numberType = 'S'";

        if ($joinCorporate) {
            $sql.= "
       UNION (
        SELECT
			vp.*,
			'corporate' as KWFrSing,
			s.ID AS idSociete,
			s.Nom AS nomSociete,
			s.PWD,
			s.StatutCom,
			'' AS motcle,
			'' AS marque
        FROM
			videoProduit vp
        	INNER JOIN Societe s ON vp.idProduit=s.ID
            $where AND vp.typeVideo='corporate'
        )";
        }

        $sql.= "
        ORDER BY " . $orderByString;
        $r = mysql_load_balanced_query($sql) or die(mysql_error());

        if ($r) {
            while ($r && $d = mysql_fetch_assoc($r)) {
                $all_vid[] = $d;
            }
            $total = count($all_vid);
        } else {
            $total = 0;
        }

        $totalPage = ceil($total / $nbParPage); //+ 1;
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////    ACHTEUMEULEU  /////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////
//1 FORMULAIRE DE RECHERCHE
        ?>
        <form name='recherche' method='post'>
            <center>
                <div<?php if (isset($help00)) echo ' ' . $help00->inTheBalise(); ?> style="width: 600px;">
                    <input type='hidden' name='idVideo_to_suppr' value=''/>
                    <input type='hidden' name='page' value='<?= $page ?>'/>
                    <input type='hidden' name='todo' value='Rechercher'/>
                    <table style="width:600px;background-color:#DDDDDD;margin-left:auto;margin-right:auto;" border='0'>

                        <?php ///////////////////////////////////////////// ID de la VIDEO: idVideo ////////////////////////////////////////////////////// ?>
                        <tr style="background-color:#EEEEEE;">
                            <td align='center'>
                                <font size='1' face='Arial,helvetica,sans-serif'>
                                    ID de la video: <input type='text' name='idVideo' value='<?= $idVideo ?>' style='font-size:10px' size='5'/><br/>
                                    <i>- ou -</i><br/>
                                    Choix avec critères de sélection
                                </font>
                            </td>
                        </tr>

                        <?php //////////////////////////////////////////// ID ou NOM de la SOCIETE: idSoc, nomSoc //////////////////////////////////////////  ?>
                        <tr style="background-color:#EEEEEE;">
                            <td align='center'>
                                <font size='1' face='Arial,helvetica,sans-serif'>
                                    ID société: <input type='text' name='idSoc' value='<?= $idSoc ?>' style='font-size:10px' size='5'/><br/>
                                    Nom société: <input type='text' name='nomSoc' value='<?= $nomSoc ?>' style='font-size:10px'/><br/>
                                </font>
                            </td>
                        </tr>

                        <?php ////////////////////////////////////////// PRODUIT: idProduit /////////////////////////////////////////////// ?>
                        <tr style="background-color:#EEEEEE;">
                            <td align='center'>
                                <font size='1' face='Arial,helvetica,sans-serif'>ID produit:</font>
                                <input type='text' name='idProduit' value='<?= $idProduit ?>' style='font-size:10px' size='5'/>
                            </td>
                        </tr>

                        <tr>
                            <td align='center' style="background-color:#EEEEEE;">
                                <font size='1' face='Arial,helvetica,sans-serif'>

                                    <?php ///////////////////////////////////////// langues ////////////////////////////////////////////////  ?>
                                    <input 	size='10' type='checkbox' name="langues[]" <?= ($langues && in_array("Fr",
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                $langues) ? "checked" : "")
                                    ?>
                                            value='Fr' style='font-size:10px'/>: Fr&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input 	size='10' type='checkbox' name="langues[]" <?= ($langues && in_array("En",
                                                                                                                                                                                                                                                                          $langues) ? "checked" : "")
                                    ?>
                                            value='En' style='font-size:10px'/>: En&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input 	size='10' type='checkbox' name="langues[]" <?= ($langues && in_array("Es",
                                                                                                                                                                                                                                                                          $langues) ? "checked" : "")
                                    ?>
                                            value='Es' style='font-size:10px'/>: Es&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input 	size='10' type='checkbox' name="langues[]" <?= ($langues && in_array("De",
                                                                                                                                                                                                                                                                          $langues) ? "checked" : "")
                                    ?>
                                            value='De' style='font-size:10px'/>: De&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input 	size='10' type='checkbox' name="langues[]" <?= ($langues && in_array("It",
                                                                                                                                                                                                                                                                          $langues) ? "checked" : "")
                                    ?>
                                            value='It' style='font-size:10px'/>: It<br/>
                                </font>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style="background-color:#EEEEEE;">
                                <font size='1' face='Arial,helvetica,sans-serif'>

<?php //////////////////////////////////////////// STATUT de la VIDEO $statutVideo //////////////////////////////////////////////   ?>
                                    Statut :
                                    <select name='statutVideo' style='font-size:10px'>
                                        <option value='' <?= (($statutVideo == "") ? ("selected") : ("")) ?>>-</option>
                                        <option value='0' <?= (($statutVideo == "0") ? ("selected") : ("")) ?>>video non valide</option>
                                        <option value='1' <?= (($statutVideo == "1") ? ("selected") : ("")) ?>>online</option>
                                        <option value='0-1' <?= (($statutVideo == "0-1") ? ("selected") : ("")) ?>>video non valide OU online</option>
                                        <option value='2' <?= (($statutVideo == "2") ? ("selected") : ("")) ?>>En cours de traitement</option>
                                        <option value='3' <?= (($statutVideo == "3") ? ("selected") : ("")) ?>>A Traiter</option>
                                    </select>
                                </font>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style="background-color:#EEEEEE;">
                                <font size='1' face='Arial,helvetica,sans-serif'>

<?php ////////////////////////////////////////// VERIFICATION VIDEO: $verifVideo ////////////////////////////////////////////////   ?>
                                    Vérif :
                                    <select name='verifVideo' style='font-size:10px'>
                                        <option value=''  <?= (($verifVideo == "") ? ("selected") : ("")) ?>>-</option>
                                        <option value='0' <?= (($verifVideo == "0") ? ("selected") : ("")) ?>>A vérifier</option>
                                        <option value='1' <?= (($verifVideo == "1") ? ("selected") : ("")) ?>>Vérifiée</option>
                                    </select>
                                </font>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style="background-color:#EEEEEE;">
                                <font size='1' face='Arial,helvetica,sans-serif'>

<?php //////////////////////////////////////////////// TRI ///////////////////////////////////////////////////////////////////////   ?>
                                    Trié par :
                                    <select name='sqlOrderListeVideo' style='font-size:10px'>
                                        <option value='creation' <?= (($sqlOrderListeVideo == "creation") ? ("selected") : ("")) ?>>Date de création</option>
                                        <option value='maj' <?= (($sqlOrderListeVideo == "maj") ? ("selected") : ("")) ?>>Dernière mise à jour</option>
                                        <option value='produit' <?= (($sqlOrderListeVideo == "produit") ? ("selected") : ("")) ?>>Produit associé</option>
                                        <option value='societe' <?= (($sqlOrderListeVideo == "societe") ? ("selected") : ("")) ?>>Société</option>
                                    </select>
                                </font>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' style="background-color:#EEEEEE;">

                        <?php ////////////////////////////////////////////////  validation du formulaire de recherche ////////////////////////   ?>
                                <input type='button' name='btn_recherche' value='Rechercher' style='font-size:10px' onclick='go_to_page(1);'/>&nbsp;
                                <input type='button' name='btn_vider' value='Vider' style='font-size:10px' onclick="document.location='/private/select_video.php';"/>
                        <?php ///////////////////////////////////////////////////////////////////////////////////////////////////////////////  ?>
                            </td>
                        </tr>
                                    <?php
                                    if ($total) {
                                        ?>
                            <tr style="background-color:#EEEEEE;">
                                <td colspan='2' align='center'>
                                    <font size='1' face='Arial,helvetica,sans-serif' color='#000000'>
                                        <?= $total ?> videos trouvé(s) soit <?= $totalPage ?> page(s)<br/>
                                        <?php
                                        for ($n = 0; $n < ($totalPage); $n++) {
                                            if ($page == ($n + 1)) {
                                                echo " <font size='2'><b>" . ($n + 1) . "</b></font> ";
                                            } else {
                                                echo " <a style='color:#000000' href='#' onclick='go_to_page(" . ($n + 1) . "); return false;'>" . ($n + 1) . "</a> ";
                                            }
                                            if ($n != ($totalPage - 1)) {
                                                echo "|";
                                            }
                                            if (($n + 1) % 20 == 0) {
                                                echo "<br/>";
                                            }
                                        }
                                        ?>
                                    </font>
                                </td>
                            </tr>
    <?php
} else {
    ?>
                            <tr style="background-color:#EEEEEE;">
                                <td colspan='2' align='center'>
                                    <font size='1' face='Arial,helvetica,sans-serif' color='#000000'>
                                        Pas de résultat<br/>
                                    </font>
                                </td>
                            </tr>
    <?php
}
?>
                    </table>
                </div>
            </center>
            <br/>

            <?php
//////////
//2 INDEXE
            if ($total > 0) {
                index();
            }
            ?>
            <br/>

                <?php
///////////////////////
//3 TABLEAU DE RESULTAT
                ?>

            <p style='color:#fab20a;margin: auto;position: relative;'>
                <span style='border: 2px solid #fab20a;position: relative;display: inline-block;padding: 5px;'>
                /!\ Les vidéos VO de + 2 ans sont automatiquement purgées tous les mois.<br>
                Si vous voulez les retraiter, il faudra les changer via droit=on
                </span>
            </p>

            <table align="center" cellspacing='0' cellpadding='5' border='0' style='font-size:13px;font-family:arial,helvetica,sans-serif;'>
<?php
if ($total > 0) {
    ligneDeBoutons($help_tab1);
}
?>
                <tr style="color:#000000;background-color:#EEEEEE;">
                    <td style="width:100px" align="center">ID</td>
                    <td style="width:60px"  align="center">Type</td>
                    <td style="width:150px" align="center">Produit</td>
                    <td style="width:150px" align="center">Societe</td>
                    <td style="width:20px"  align="center">Langue</td>
                    <td style="width:300px" align="center">Statut</td>
                    <td style="width:100px" align="center">Thumbnail</td>
                    <td style="width:100px" align="center">Vérifiée</td>
                    <td style="width:100px" align="center">Mail 1</td>
                    <td style="width:100px" align="center">Mail 2</td>
                </tr>
                <?php
//////////////////////////////////////           DEBUT DE BOUCLE <TR>    //////////////////////////////////////
                $memoireTri = '';
                if ($sqlOrderListeVideo == "produit") {
                    $variable = "idProduit";
                } elseif ($sqlOrderListeVideo == "societe") {
                    $variable = "idSociete";
                } else {
                    $variable = '';
                }

                for ($i = ($page - 1) * $nbParPage; $i < ($page) * $nbParPage; $i++) {

                    if (!$all_vid[$i]) {
                        continue;
                    }


                    ///////////////////////////////////////////////////////////////////////////////////
                    //INITIALISATION
                    $d = $all_vid[$i];
                    $vid[] = $d["id"];
                    $bgcolor = '';
                    if ($d["StatutCom"] < '0') {
                        $bgcolor = '#AAAAAA';
                    }
                    //gestion du tri (mettre une barre plus épaisse pour séparer les produits et société
                    //quand on trie respectivement par produit ou societe
                    $grosseLigne = "";
                    if ($variable != '') {
                        if ($memoireTri != $d[$variable]) {
                            $grosseLigne = "height='4px'";
                        }
                        $memoireTri = $d[$variable];
                    }
                    //info video vi
                    $taille = @filesize("/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/video-vo/" . $d["id"] . "." . $d["extVO"]);

                    $infosVideo = "";
                    if ($taille > 0) {
                        if (("flv" == $d["extVO"] || "mp4" == $d["extVO"] || "m4v" == $d["extVO"] || "mov" == $d["extVO"])  ) {
                                $infosVideo = "
                                    <span style='cursor:pointer;'
                                            onclick=\"lectureFlvOriginal('" . $d["id"] . "', '" . $d["idProduit"] . "', '" . $d["langue"] ."','".$d["extVO"] ."');\"
                                            title=\"voir la video original\">
                                        <b>Voir la VO</b>
                                    </span>";
                            }

                            $infosAvancees = "<b><u>Informations sur la video originale</u></b>
                            <b>Durée:</b> " . $d["dureeVO"] . "
                            <b>Débit:</b> " . $d["debitVO"] . " <i>Kb/s</i>
                            <b>Dimensions:</b> " . $d["widthVO"] . "x" . $d["heightVO"] . "
                            ";

                            $infosVideo .= "
                            <a target=\"_blank\" href=\"https://" . make_url_site($l, 'video') . "/video_" . $SITE_ID . "/video-vo/" . $d["id"] . "." . $d["extVO"] . "\"
                                " . $objSimuleTitle->getMouseFunctions($infosAvancees) . ">
                                (VO: " . humanReadableFileSize($taille) . ", " . $d["id"] . "." . $d["extVO"] . ")
                            </a>";
                    } else {
                        $infosVideo = "
                        <span style='color:green'>
                            <b>La VO n'existe plus !</b>
                        </span>
                        ";
                    }

                    //info video final
                    $tailleVr = 0;
                    $file = '';
                    $extVr = '';
                    // Format de la video final
                    $filename = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/videos/" . $d["id"] . ".mp4";

                    if (file_exists($filename)) {
                        $extVr = "mp4";
                        $tailleVr = filesize($filename);
                    } else {
                        $filename = "/home/dirind/www/" . $SITE_NAME . "/video_" . $SITE_ID . "/videos/" . $d["id"] . ".flv";
                        if (file_exists($filename)) {
                            $extVr = "flv";
                            $tailleVr = filesize($filename);
                        }
                    }

                    $infosVideoVr = '';
                    if ('' != $extVr) {
                       $infosVideoVr = "<b>Voir la VR</b></span>
                        <a  target=\"_blank\" href=\"https://" . make_url_site($l, 'video') . "/video_" . $SITE_ID . "/videos/" . $d["id"]."." . $extVr . "\">
                             (VR : " . humanReadableFileSize($tailleVr) . ", " . $d["id"]."."  . $extVr . ")
                        </a>";
                    }

                    // Si la VR existe et que la VO à une hauteur > 360 px, on vérifie s'il existe une vidéo 360.
                    $infosVideoVr360 = '';
                    if ($d['heightVO'] > 360) {
                        $onclick = '';
                        $productVideo360RelativePath = '/video_' . $SITE_ID . '/videos-360/' . $d['id'] . '.mp4';
                        $productVideo360Path = "/home/dirind/www/" . $SITE_NAME . $productVideo360RelativePath;
                        $infosVideoVr360 = '<p%s><b>Vidéo 360px</b>: ';
                        if (TRUE === file_exists($productVideo360Path)) {
                            $onclick = ' style="cursor: pointer;" onclick="playVideo360(\'' . $d["id"] . '\', \'' . $d["idProduit"] . '\', \'' . $d["langue"]  .'\',\'' . $extVr . '\');"';
                            $infosVideoVr360 .= '<img src="' . LibUrl::getUrlIconVideoCorporate(Application::getLanguage()) . '" />';
                        } else {
                            $infosVideoVr360 .= '<span style="color: #F00; font-weight: bold;">manquante</span>';
                        }

                        $infosVideoVr360 .= '</p>';
                        $infosVideoVr360 = sprintf($infosVideoVr360, $onclick);
                    }

                    //lien vers le stand avec le produit déplié (donc sans le diese)
                    $args["IDProduit"] = $d["idProduit"];
                   $args["MEA"]=true;

            $urlImg = '';
            $linkMore = '';

            if($d['typeVideo']=='produit'){
            $linkMore=$objUrlTMP->getFullUrl("standListOtherProduct",$args);
                    $objProduct = new BClassProduct($d["idProduit"]);
                    try {
                        $urlImg = LibUrl::getUrlBackOfficeProductPicture($objProduct->getMainPicture('pp'));
                    } catch (Exception $e) {
                        $urlImg = $objProduct->getNoImage('pp');
                    }
                    unset($objProduct);
            }

            //proposition
                    $remplaceVrParVo = '';
                    if ((mb_strtolower($d["extVO"], PROJECT_CHARSET) == 'flv' || mb_strtolower($d["extVO"], PROJECT_CHARSET) == 'mp4' ) && $d["statut"] == '0' && $taille > 0) {
                        $remplaceVrParVo = "
			<div id='proposition_" . $d["id"] . "' >
				<b>Proposition:</b>
				<a href='#' onclick='remplaceVrParVo(" . $d['id'] . "); return false;'>utiliser le video original ($taille)</a>
			</div>";
                    }
                    //alertes
                    $alertes = "";
                    if (($tailleVr < 1024 * 100 || $tailleVr > (1024 * 1024 * 100)) && $d["statut"] == '1') {
                        $alertes = "
			<div id='alert_" . $d["id"] . "' style=\"background-color:red;\">
				! Video en ligne avec une taille < à 100Ko ou > à 100Mo !
			</div>";
                    }

                    ///////////////////////////////////////////////////////////////////////////////////
                    //début du tableau
                    ?>
                    <tr <?= $grosseLigne ?>><td colspan='10' style="background-color:#FFFFFF;padding:1px;"></td></tr>
                    <tr style="background-color:<?= $bgcolor ?>; color:#FFFFFF;"
                        id='tr_<?= $d["id"] ?>'
                        onclick="clique(this);"
                        >

                                <? ///////////////////////   ID   /////////////////////////// ?>
                        <td align="center" <?php if (isset($help7) && $bFirstLine) echo $help7->inTheBalise(); ?>>
                                <?= $d["id"] ?>
                            <small>
                                <br/>Création:<br/>
    <?= $d["dateCrea"] ?><br/>
                        <?php
                        if ($d["dateCrea"] != $d["dateMAJ"])
                                echo "<b>MAJ:<br/>" . $d["dateMAJ"] . "</b><br/>";
                        ?>
                            </small>
                        </td>

                            <?php //////////////////////  TYPE DE VIDEO  /////////////////////// ?>
                        <td align="center" <?php if (isset($help8) && $bFirstLine) echo $help8->inTheBalise(); ?>>
                            <?php
                            if ($d['typeVideo'] == 'produit') {
                                echo ucfirst($d['typeVideo']);
                            } else {
                                // A voir si on doit arriver sur soc_pmea ou si fiche société suffit : commenter / decommenter les 2 lignes a la fin
                                // Video corporate : lien vers le stand société
                                // A voir : si popup (window.open) + appreciable qu'un target blank
                                global $__GLOB__;
                                $objUrl = $__GLOB__->createObject("UrlTool",
                                                                  'UrlTool',
                                                                  array(false));
                                $args = array('s' => $d["idSociete"]);
                                $full = $objUrl->getFullUrl('standListOtherProduct',
                                                            $args);
                                $linkUrl = $objUrl->get('standListOtherProduct',
                                                        $args);
                                ?>               <a href="<?= $linkUrl; ?>" target='_blank' style="font-weight:bold;">Corporate</a>
                                <?php
                            }
                            ?>
                        </td>

    <?php //////////////////////  PRODUIT  //////////////////////  ?>
                        <td align="center" <?php if (isset($help9) && $bFirstLine) echo $help9->inTheBalise(); ?>>
    <?php
    if ($d['typeVideo'] != 'corporate') {
        ?>
                                <a href="<?= $linkMore ?>" target='_blank'>
                                    <img border="0" src="<?= $urlImg ?>" alt="<?= $d["KWFrSing"] ?><?= ($d["Marque"] ? " - " . $d["Marque"] : "") ?>"/>
                                </a>
                                <br/>
                                <small>
        <?= $d["idProduit"] ?>
                                </small>
                            <?php
                        }
                        ?>
                        </td>


                                <?php //////////////////////  SOCIETE  ///////////////////////   ?>
                        <td align=center <?php if (isset($help10) && $bFirstLine) echo $help10->inTheBalise(); ?>>
                            <a href='http://<?= make_url_site($l) ?>/r/FicheSociete.php?s=<?= $d["idSociete"] ?>&w=<?= $d["PWD"] ?>&droit=on' target='_blank'>
                                <img border='0' src='http://<?= make_url_site($l) ?>/images_<?= $SITE_ID ?>/logo-pp/L<?= $d["idSociete"] ?>.gif' alt='<?= htmlentities($d["nomSociete"], ENT_COMPAT, PROJECT_CHARSET) ?>'/>
                            </a>
                            <br/>
                            <small>
                        <?= $StatutCom2Txt[$d["StatutCom"]] ?>
                                <br/>
                            <?= $d["idSociete"] ?>
                            </small>
                        </td>


    <?php //////////////////////  LANGUE  ///////////////////////   ?>
                        <td align="center" <?php if (isset($help11) && $bFirstLine) echo $help11->inTheBalise(); ?>>
                        <?php
                        $divChoixLangue->addEvent("<img src='https://" . make_url_site($l) . "/images_" . $SITE_ID . "/2ai/flag-" . $d["langue"] . ".gif' id='flag_" . $d["id"] . "'/>",
                                                                                      $d["id"]);
                        ?>
                        </td>

                                <?php //////////////////////  STATUT  ///////////////////////  ?>
                        <td align="center" <?php if (isset($help12) && $bFirstLine) echo $help12->inTheBalise(); ?>>
                            <div id='statutVideoToTxt_<?= $d["id"] ?>' <?= ( $d['statut'] == '0' ? 'style="background:#FFAA11"' : '' ) ?> >
                            <?php
                            echo $statutVideoToTxt["" . $d['statut']];
                            echo $remplaceFlvParVo;
                            echo $alertes
                            ?>
                            </div>
                            <div>
                                 <?= $infosVideo ?>
                            </div>

                            <input type='hidden' name='statutVideo_<?= $d["id"] ?>' value='<?= $d["statut"] ?>'/>
                            <br/>
                               <span <?=
                        $lecteur->getOnClick($d["id"], $d["idProduit"],
                                             $d["langue"], false, false,
                                             $d["typeVideo"], null , null , $extVr)
                        ?>>

                        <?= $infosVideoVr ?>
                        <?= $infosVideoVr360 ?>

                        </td>
                            <?php // THUMBNAIL ------------------------------------------------------- ?>
                        <td align="center" <?php if (isset($help13) && $bFirstLine) echo $help13->inTheBalise(); ?>>
                            <?php
                            /* --------------------------------------------------------------------
                             * Ticket : 2545
                             * Sujet  : Référencement des médias : Images et Vidéos
                             *
                             * Auteur : Camille ATTIA
                             * Date   : 02.09.2008
                             */
                            // Initialiser le lien.
                            $str_URLThumbnail = "https://" . make_url_site($l,
                                                                          "admin") . "/private/GestionThumbnailsVideo.php?action=voir&amp;identifiantThumbnail=" . $d["id"];
                            ?>
                            <div style="cursor:pointer;" onclick="window.open('<?= $str_URLThumbnail ?>', '', 'innerHeight=400, innerWidth=400, left=440, top=312');">
                                <img alt="Thumbnail <?= $d["id"] ?>" src="http://<?= make_url_site($l,
                                                                                                                                                                                                                                                                                                 "www")
                            ?>/video_<?= $SITE_ID ?>/video-thb/<?= $d["id"] ?>.jpg" style="width:80px;"/><br/>
                                <b>=> Voir le thumbnail</b>
                            </div>
                        </td>


    <?php //////////////////////  VERIF  ///////////////////////   ?>
                        <td align="center" <?php if (isset($help14) && $bFirstLine) echo $help14->inTheBalise(); ?>>
                            <input style='font-size:10px' type='checkbox' name='vid_verif[]' id='vid_verif_<?= $d["id"] ?>' value='<?= $d["id"] ?>' onclick="cocheVerif(this, <?= $d["id"] ?>);"/>
                            <div id='labelVerif_<?= $d["id"] ?>'>
                                <?= (($d["verif"] == '1') ? '(déja vérifiée)' : '(pas encore vérifiée)') ?>
                            </div>
                        </td>


                                <?php //////////////////////  MAIL INVALIDE  ///////////////////////  ?>
                        <td align="center" <?php if (isset($help15) && $bFirstLine) echo $help15->inTheBalise(); ?>>
                            <br>
                                <?php if ($d["statut"] == '0') { ?>
                                    <a href='#' onclick='mail_propose_aide("videoInvalide", "<?= $d["idSociete"] ?>", "<?= $d["idProduit"] ?>","<?= $d["typeVideo"] ?>"); return false;'>
                                        prévenir<br/>video<br/>invalide
                                    </a><br/><?php
                        }
                        if ($d["profilCrea"] != '') {
                            echo "
					<b>
					<font style='font-family:arial,helvetica,sans-serif;font-size:13px;color:red;text-align:justify;'>
						Fait par " . mb_strtoupper($SITE_ID, PROJECT_CHARSET) . "<br/> (droit " . $d["profilCrea"] . ")
					</font>
					</b>";
                        }
                                ?>
                        </td>


                                <?php //////////////////////  MAIL AIDE  /////////////////////// ?>
                        <td align="center" <?php if (isset($help16) && $bFirstLine) echo $help16->inTheBalise(); ?>>
                            <br>
                                <?php if ($d["statut"] == '0') { ?>
                                    <a href='#' onclick='mail_propose_aide("proposerAide", "<?= $d["idSociete"] ?>","<?= $d["idProduit"] ?>","<?= $d["typeVideo"] ?>"); return false;'>
                                        proposer<br/>de l'aide
                                    </a><br/><?php
                        }
                        if ($d["profilCrea"] != '') {
                            echo "
					<b>
					<font style='font-family:arial,helvetica,sans-serif;font-size:13px;color:red;text-align:justify;'>
						Fait par " . mb_strtoupper($SITE_ID, PROJECT_CHARSET) . "<br/> (droit " . $d["profilCrea"] . ")
					</font>
					</b>";
                        }
                                ?>
                        </td>

                    </tr>

                           <?php
                           $bFirstLine = false;
                       }
                       if ($total > 0) {
                           ligneDeBoutons();
                       }
                       ?>
                <input type='hidden' name='vid_list' id='vid_list' value='<?= ((count($vid) > 0) ? join(",",
                                                                                                                                  $vid) : '')
                       ?>'/>
            </table>
            <br/>
            <!-- fin de la liste des video -->


<?php
//////////
//4 INDEXE
if ($total > 0) {
    index();
}
?>


        </form>

<?php
echo Translate(376, $l);
$NoteDebug->Affiche();
echo $waitSearch->cacher();
//Fermeture du script de la zone d'aide
echo initAide(false);
?>
    </body>
</html>


<?php

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////    FONCTIONS INTERNES ////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function ligneDeBoutons($help_tab = array())
{
    ?>
    <tr>
        <td colspan=8 align=right>
            <table>
                <tr>
                    <td>
                    </td>
                    <td  <?php if (isset($help_tab[1]) && count($help_tab) == 7) echo $help_tab[1]->inTheBalise(); ?>>
                        <input type='button' style='font-size:10px' value='Passer à "Online"' onclick='passer_a_online()'/>
                    </td>
                    <td <?php if (isset($help_tab[2]) && count($help_tab) == 7) echo $help_tab[2]->inTheBalise(); ?>>
                        <input type='button' style='font-size:10px' value='Passer à "A traiter"' onclick='passer_a_a_traiter()'/>
                    </td>
                    <td <?php if (isset($help_tab[3]) && count($help_tab) == 7) echo $help_tab[3]->inTheBalise(); ?>>
                        <input type='button' style='font-size:10px' value='Passer à "Video non valide"' onclick='passer_a_non_valide()'/>
                    </td>
                    <td <?php if (isset($help_tab[4]) && count($help_tab) == 7) echo $help_tab[4]->inTheBalise(); ?>>
                        <input type='button' style='font-size:10px' value='Supprimer définitivement' onclick='passer_a_supprimer()'/>
                    </td>
                    <td <?php if (isset($help_tab[5]) && count($help_tab) == 7) echo $help_tab[5]->inTheBalise(); ?>>
                        <input type='button' style='font-size:10px;color:white;background-color:red;' value='Mettre à jour les vérifs' onclick='valider_verif()'/>
                    </td>
                    <td colspan="2" nowrap="nowrap" align="right">
                        <small>
                            <a href="#" onclick="check_all_video(1); return false;">[ cocher tous ]</a><br/>
                            <a href="#" onclick="check_all_video(0); return false;">[ décocher tous ]</a>
                        </small>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <?php
}

function index()
{
    global $page, $SITE_ID, $totalPage;
    ?>
    <!-- DEBUT BOUTON PRECEDENT ET SUIVANT -->
    <table align='center' style="background-color:#FFFFFF;width:468;">
        <tr>
            <td align='center' style="width:33%;">
                <?php
                if ($page > 1) {
                    ?>
                    <a href="#" onclick="go_to_page('<?= ($page - 1) ?>'); return false;">
                        <img src='http://<?= make_url_site($l) ?>/images_<?= $SITE_ID ?>/2ai/fd-p.gif' border='0' alt='Page <?= ($page - 1) ?>'/>
                    </a>
        <?php
    } else {
        echo "&nbsp;";
    }
    ?>
            </td>
            <td align='center' style="width:33%;">
                <font face='arial,helvetica,sans-serif' size='1' color='#000000'>
                    Page <?= ($page . " / " . $totalPage) ?>
                </font>
            </td>
            <td align='center' style="width:33%;">
                <?php
                if ($page < $totalPage) {
                    ?>
                    <a href="#" onclick="go_to_page('<?= ($page + 1) ?>'); return false;">
                        <img src='http://<?= make_url_site($l) ?>/images_<?= $SITE_ID ?>/2ai/fd-s.gif' border='0' alt='Page <?= ($page + 1) ?>'/>
                    </a>
        <?php
    } else {
        echo "&nbsp;";
    }
    ?>
            </td>
        </tr>
    </table>
    <!-- FIN BOUTON PRECEDENT ET SUIVANT -->
    <?php
}
?>
