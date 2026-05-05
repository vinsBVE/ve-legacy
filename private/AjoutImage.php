<?php
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";
include_once Application::getPathBeginning() . "/restricted/nifty/divArrondie.class.php";
include_once Application::getPathBeginning() . "/restricted/lib/PHPExec.class.php";
require_once VE_COMMONS_CONFIG_PATH . "enums/TldEnum.class.php";

/**
 * get_status_code recoie l'en-tête de la page $url
 * traite la réponse et retourne le status code de la réponse
 *
 * @param String $url
 * @return Integer HTTP StatusCode
 */
function get_status_code($url) {
    $code = get_headers($url);
    $code = explode(' ', $code[0]);
    $code = $code[1];
    return $code;
}

/**
 * Si les données sont envoyé par requête ajax
 * c'est pour tester l'existance des fichiers
 * à uploader
 */
if (TRUE === isset($_REQUEST['ajax']) && 'test' === $_REQUEST['ajax']) {

    /**
     * send_header envoie une entête avec un contenu plain text
     * et stoppe l'affichage avec exit()
     *
     * @param String|Array $test corp de la page
     * @param Integer $statusCode Status Code
     * @param String $statusText Satus Text
     */
    function send_header($text, $statusCode, $statusText) {
        header('Content-type: text/plain; charset=' . PROJECT_CHARSET, TRUE);
		header('Status: '.$statusCode.' '.$statusText, TRUE, 400);
		header('HTTP/1.1 '.$statusCode.' '.$statusText);
        if (is_array($text)) {
            $text = implode("\n", $text);
        }
        exit($text);
    }

	$image      = isset($_REQUEST['file'])      ? $_REQUEST['file'] : FALSE;
	$serveur    = isset($_REQUEST['serveurs'])  ? $_REQUEST['serveurs'] : FALSE;
	$mail       = isset($_REQUEST['mail'])      ? ($_REQUEST['mail'] == 'true') : NULL;

    /**
     * Si une des données n'est pas présente dans l'envoi
     * on retourne un status HTTP 400
     */
	if(!$image || !$serveur || is_null($mail)) {
        send_header('Il manque des arguments', 400, 'Bad request');
    }

	$message    = array();
	$urlTpl     = 'https://img.%s.%s/images_%s/2ai/' . ($mail ? 'mail/' : '') . $image;
	$urlVeTpl     = 'https://img.%s.%s/images_%s/mail/sign/' . $image;


    /**
     * Pour toutes les images et tous les serveurs
     * on vérifie la présence ou non de l'image
     */
	$servTab = array('di' => 'directindustry', 'ae' => 'archiexpo', 'ne' => 'nauticexpo', 'me' => 'medicalexpo', 'ag' => 'agriexpo', 'ar' => 'aeroexpo', 've' => 'virtualexpo');
    foreach ($serveur as $s) {
        // Dans le cas des images pour virtual-expo on fait un traitement spécifique pour éviter les logs d'erreurs : 
        // 1. on force sur di car le sous-domaine img.virtualexpo n'existe pas
        // 2. on force le tld à .com
        // 3. on utilise l'url du template spécifique vers le répertoire /mail/sign
        if ($s === 've') {
            $s = "di";
            $tld = "com";
            $baseUrlTpl = $urlVeTpl;            
        } else {
            $tld = TldEnum::getDefaultTld($s);
            $baseUrlTpl = $urlTpl;
        }
        $url = sprintf($baseUrlTpl, $servTab[$s], $tld, $s);
        if (get_status_code($url) == '200') {
            $message[]= 'Le fichier ' . $image . ' existe déjà sur ' . $s . ' : ' . $url;
        }
    }

    /**
     * si aucun image est présente on retourne une
     * status HTTP de succès soit 200
     * Sinon un status de conflit 409
     */
    if (!count($message)) {
        send_header('OK', 200, 'OK');
    } else {
        send_header(array_merge($message, array("\n" . 'Voulez-vous remplacer les images déjà présentes ?')), 409, 'Conflict');
    }

    // Normalement jamais exécuté mais on sait jamais
    send_header('Une erreur s\'est produite', 400, 'Bad request');
}

/**
 * Cas où le formulaire est envoyé normalement.
 * En principe après vérification ajax et si nécessaire
 * acceptation de l'envoyeur pour l'écrasement des images
 * déjà présentes
 */
if (count($_FILES) > 0 && TRUE === is_uploaded_file($_FILES['file']['tmp_name'])) {

    include_once '/home/dirind/www/' . $SITE_NAME . '/restricted/FicheSociete_GestionImages.php';

    // On vérifie qu'il y a pas eu d'erreur lors de l'envoie.
    // $message contient les erreurs ou les succès du chargement.

    $message = array();
    switch($_FILES['file']['error']) {
        case UPLOAD_ERR_INI_SIZE    : $message[] = 'Le fichiers envoyé dépasse la taille limite'; break;
        case UPLOAD_ERR_FORM_SIZE   : $message[] = 'Le fichiers envoyé dépasse la taille limite'; break;
        case UPLOAD_ERR_PARTIAL     : $message[] = 'Erreur lors du téléchargement : fichier incomplé'; break;
        case UPLOAD_ERR_NO_FILE     : $message[] = 'Aucun fichier n\'a été téléchargé'; break;
        case UPLOAD_ERR_NO_TMP_DIR  : $message[] = 'Erreur lors du téléchargement : dossier temporaire manquant'; break;
        case UPLOAD_ERR_CANT_WRITE  : $message[] = 'Ecriture impossible'; break;
        case UPLOAD_ERR_EXTENSION   : $message[] = 'Erreur lors du téléchargement : arrêté par l\'extension'; break;
    }

    if (0 === count($_REQUEST['serveur'])) {
        $message[] = 'Aucun serveur sélectionné';
    }

    // Si le message d'erreur est vide on peut copier l'image.
    if (0 === count($message)) {
        // Vérification de la pré-requête ajax sur l'existance des images.
        $isAjax = isset($_POST['ajax']);
		$file   = $_FILES['file']['name'];
        $name   = explode('.', $file);
        $ext    = array_pop($name);
        $name   = implode('.', $name);
        $backup = $name . '-' . date('YmdHi') . '-' . rand(0, 99) . '.' . $ext;
        $imgRefPath = NULL;
        $imgRefUrl  = NULL;

        // $backupMessage contient les messages a mailer lors de le sauvegarde d'images déjà existantes.
        $backupMessage = array();

        $servTab = array('di' => 'directindustry', 'ae' => 'archiexpo', 'ne' => 'nauticexpo', 'me' => 'medicalexpo', 'ag' => 'agriexpo', 'ar' => 'aeroexpo', 've' => 'virtual-expo');
        $mail = ($_REQUEST['mail'] == 'true');

        // Teste de l'existence des images.
        foreach ($_REQUEST['serveur'] as $serveur) {
            // messages de debug
            $debug = array();
            // path pour le flush de l'image (si le portail est VE le path change)
            if ($serveur === "ve") {
                $path = '/home/dirind/www/' . $SITE_NAME . '/images_' . $serveur . '/mail/sign/';
                $url = 'https://img.' . $servTab['di'] . '.com/images_' . $serveur . '/mail/sign/';
            } else {
                $path = '/home/dirind/www/' . $SITE_NAME . '/images_' . $serveur . '/2ai/' . ($mail ? 'mail/' : '');
                $url = 'https://img.' . $servTab[$serveur] . '.' . TldEnum::getDefaultTld($serveur) . '/images_' . $serveur . '/2ai/' . ($mail ? 'mail/' : '');
            }

            $debug[] = $path;

            // TRUE si l'image existe false sinon
            $imageExiste = (get_status_code($url . $file) == '200');
            if (TRUE === $imageExiste) {
                $debug[] = 'l\'image existe déjà';
            } else {
                $debug[] = 'l\'image n\'existe pas';
            }

            // Si l'image existe et que la verif ajax a été faite on renomme l'image par son nom de backup,
            // et on prepare le contenu du mail pour le techos.
            if (TRUE === $imageExiste && TRUE === $isAjax) {
                $debug[] = $file . ' -> ' . $backup;
                if (TRUE === rename($path . $file, $path . $backup)) {
                    $debug[] = 'rename réussi';
                } else {
                    $debug[] = 'rename échoué';
                }

                $backupMessage[] =  '<p>' . strftime('%a %e %b %Y %T') . '<br/>' .
                    'Ajout de l&#039;image <a href="' . $url . $file . '"><strong style="color: #000;">' . $file . '</strong></a> dans le dossier <em>' . $serveur . '</em> dans <em>images_' . $serveur . '/2ai/' . ($mail ? 'mail/' : '') . '</em><br/>' .
                    'Une copie de sauvegarde à été créée sous le nom <a href="' . $url . $backup . '"><strong style="color: #000;">' . $backup . '</strong></a> dans le même dossier</p>';
            }

            // Si l'image n'existe pas ou que la verif ajax a été faite, on transfere l'image.
            if(!$imageExiste || $isAjax) {
                // Si le téléversement de l'image n'a pas encore été fait, on copie l'image temporairement téléversé vers sa première destination finale.
                // Sinon, on copie la première image vers les autres répertoires.
                if (NULL === $imgRefPath ) {
                    $imgRefPath = $path . $file;
                    
                    if (TRUE === move_uploaded_file($_FILES['file']['tmp_name'], $path . $file)) {
                        $message[] = 'Succès du chargement de <strong>' . $file . '</strong> sur <a href="' . $url . $file . '" target="_blank"><em>' . $url . $file . '</em></a>';
                    } else {
                        $message[] = 'Erreur du chargement de <strong>' . $file . '</strong> sur <em>' . $serveur . '</em>';
                    }
                } else {                      
                    // On construit l'url de l'image pour le site courant.
                    $imgRefUrl  = $url . $file;
                    
                    if (TRUE === copy($imgRefPath, $path . $file)) {
                        $message[] = 'Succès lors de la copie de <strong>' . $imgRefUrl . '</strong> à <a href="' . $imgRefUrl . '" target="_blank"><em>' . $imgRefUrl . '</em></a>';
                    } else {
                        $message[] = 'Erreur lors de la copie de <strong>' . $imgRefUrl . '</strong> sur <em>' . $serveur . '</em>';
                    }
                }
            } else {
                // $message[] = 'Sans la validation javascript vous ne pouvez pas remplacer une image existante : <strong>' . $file . '</strong> sur <em>' . $serveur . '</em>';
                $message[]= 'Le fichier ' . $file . ' existe déjà sur ' . $s . ' : ' . $url;
            }

            if ($DEBUG) {
                $message = array_merge($message, $debug);
            }
        }

        // traitement du mail pour l'avertissement du remplacement d'un image
        // en context de dev on n'envoie pas le mail
        if (count($backupMessage) && ($CONTEXT != 'DEV')) {
            require_once '/home/dirind/www/www/scripts/mail_multipart.fun.php';
                        $to          = _SUPPORT_MAIL_;
                        $subject     = 'Modif image VE : ' . $name . '.' . $ext;
                        $text        = NULL;
                        $html        = implode("\n", $backupMessage);
                        $moreheader  = "From: Image Uploader <noreply@virtualexpo.com>\r\n";
                        $moreheader .= 'X-Mailer: PHP/'.phpversion()."\r\n";
            $format      = 'HTML';
            mail_htmltxt($to, $subject, $html , $text, $moreheader, $format);
        }
    }

    $message = urlencode(implode('<br/>', $message));
    header('Status: 301 Moved Permanently');
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: '.$SCRIPT_URL.'?message='.$message);
    exit();
}

//outil pour arrondir la div
$divArr = new divArrondie(array('DivArrondie1', 'DivArrondie2'));
$divArr->setDegrade('DivArrondie1', TRUE);
$divArr->setDegrade('DivArrondie2', TRUE);

//outil de barre d'attente
$waitSearch = new waitSearch('Vérification de la présence des images ... Veuillez patienter');

// on définit les sites sur lesquels on souhaite uploader l'image.
$tab_site = array('di' => 'DirectIndustry', 'ae' => 'ArchiExpo', 'ne' => 'NauticExpo', 'me' => 'MedicalExpo', 'ag' => 'AgriExpo', 'ar' => 'AeroExpo', 've' => 'VirtualExpo');
unset($tab_site[$SITE_ID]);
$tab_site = array_merge(array($SITE_ID => $SITE_LABEL), $tab_site);

/**
 * Affiche le block html de la liste des checkboxes des sites
 *
 * @param array $tab_site
 */
function renderCheckboxes($tab_site, $hidden = TRUE){
    global $SITE_ID, $SITE_LABEL;
    $checkboxesServer = '';
    $checkboxesServer = <<<EOF
<tr>
    <td style="text-align: right; width: 50%; vertical-align: top;">Sélectionner les serveurs<br/>sur lesquels charger l'image</td>
    <td style="text-align: left;">
EOF;
    if (FALSE === $hidden) {
        foreach ($tab_site as $id => $label) {
            $checked = 'checked="checked"';
            $checkboxesServer .= <<<EOF
            <input type="checkbox" name="serveur[$id]" value="$id" $checked />$label<br/>
EOF;
        }
    } else {
        $checkboxesServer .= <<<EOF
            <input type="checkbox" name="serveur[$SITE_ID]" value="$SITE_ID" checked="checked" />$SITE_LABEL<br />
EOF;
    }
    $checkboxesServer .= <<<EOF
    </td>
</tr>
EOF;
    echo $checkboxesServer;
}
?>
<html>
    <head>
        <title><?php echo $SITE_LABEL ?> - Uploader d'Image</title>
        <?php
        echo $waitSearch->getHtmlHead();
        echo $divArr->getHtmlHead();
        ?>
        <link rel="stylesheet" href="/restricted/FicheSociete_Style.css" type="text/css"/>
        <script type="text/javascript" src="/lib/jquery/jquery.js"></script>
        <script type="text/javascript">
            //<![CDATA[
            function basename(path, suffix) {
                var b = path.replace(/^.*[\/\\]/g, '');
			    if (typeof(suffix) == 'string' && b.substr(b.length-suffix.length) == suffix) {
			        b = b.substr(0, b.length-suffix.length);
                }
                return b;
            }

             function allChecked(){
                 var inputs = document.getElementById('formWithMail');
                    for(i = 0; i < inputs.length; i++) {
                        if (inputs[i].type === 'checkbox') {
                            inputs[i].checked = false;
                        }
                    }
              }

            // on initialise le script jquery lors de la fin du chargement de la page
			$(document).ready(function(){

                // on écoute le changement des champs de type "file".
	    	    $('input:file').change(function(e){
					// on récupère le nom de l'image à télécharger
					var img = $(this).val();

                    // on récupère le formulaire pour lequel l'image va être téléchargée.
                    var formParent = $(this).parent().parent().parent().parent().parent();

                    // on récupère l'ID du formulaire
                    var formParentId = formParent.attr('id');

                    // on récupère la valeur du champ caché 'mail'
                    var isMail = formParentId == 'formWithMail';

                    // on définit l'url GET de vérification à appeler en ajax
					var url = '<?php echo $SCRIPT_URL ?>?ajax=test' + '&' + 'file=' + basename(img) + '&'+'mail=' + isMail;

                    // on ajoute la valeur des serveurs cochés à l'url
                    $("#" + formParentId + ' table tr td input:checked').each(function(){
                        var server  = $(this).val();
                        url += '&serveurs[' + server + ']=' + server;
                    });

					// on lance la requete ajax
					$.ajax({
						type: "GET",
						url: url,
						error: function(response){
							// si la réponse indique un conflit (image déjà présente)
							if(response.status == '409'){
								// on ouvre une boite de confirmation d'écrasement
    							var result = confirm(response.responseText);

    						    // si l'utilisateur accepte d'écraser l'image existante
    							if(true == result){
        							// on ajoute un champ dans le formulaire pour le test.
    								var element = document.createElement("input");
    								element.type = 'hidden';
    								element.name = 'ajax';
    								element.value = 'true';
    								formParent.append(element);
                                }
							} else if( response.status != '200' ){
								alert(response.responseText);
                            }
						}
                    });
                });
			});
            //]]>
        </script>
        <style type="text/css">
            body {
                text-align: center;
                background-color: <?php echo $SITE_BGCOLOR ?>;
                color: #ffffff;
            }
            a { color: <?php echo $SITE_LNKCOLOR ?>; }
            #conteneur  {
                width: 800px;
                margin: 0 auto;
                text-align: left;
            }
            fieldset { border: none; }
            .uploadTable {
                width: 800px;
                border: 0;
                text-align: center;
            }
            .uploadTable td {
                padding-bottom: 20px;
            }
            .divArrondie {
                overflow: auto;
                margin-bottom: 30px;
            }

            .divArrondie * {
                color: #000000;
            }

            .message {
                border: 2px solid #c0c0c0;
                color: #808080;
                background-color: #ffffff;
                width: 700px;
                margin: 10px 50px 20px;
                padding: 10px 0;
                text-align: center;
                font-family: Verdana;
                line-height: 150%;
            }
        </style>
		<?=$__GLOB__->getCSM()->renderHeaderFileUploadProgressBar()?>
    </head>
    <body>
	    <?=$__GLOB__->getCSM()->renderBodyJSFileUploadProgressBar()?>
        <div id="Wait" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: #000000; opacity: 0.5;"></div>
        <div id="conteneur">
            <?php echo isset($_GET['message']) ? '<div class="message">' . stripslashes(urldecode($_GET['message'])) . '</div>' : '' ?>
            <div id="DivArrondie1" class="divArrondie "hidden="FALSE">
                <form id="formWithoutMail" action="<?php echo $SCRIPT_URL ?>" method="post" enctype="multipart/form-data" onsubmit="return verifImage('formWithoutMail')">
                    <table class="uploadTable">
                        <tr><th colspan="2">Ajouter une image dans /2ai/</th></tr>
                        <tr>
                            <td colspan="2">
                                <p><small>Joindre la photo ( Taille maximale 5 Mo )</small></p>
                                <label for="file">Chemin :</label>
                                <input type="file" name="file" size="50" maxlength="100000" accept="image/gif,image/jpeg" />
                            </td>
                        </tr>
                        <tr><td colspan="2"><small>Images à fournir au format JPG, JPEG ou GIF</small></td></tr>
                        <?php renderCheckboxes($tab_site, FALSE); ?>
                        <tr><td colspan="2">
                                <input type="hidden" name="mail" value="false"/>
                                <input type="submit" value="Envoyer" />
                            </td></tr>
                    </table>
                </form>
            </div>
            <div id="DivArrondie2" class="divArrondie">
                <form id="formWithMail" action="<?php echo $SCRIPT_URL ?>" method="post" enctype="multipart/form-data" onsubmit="return verifImage('formWithMail')">
                    <table class="uploadTable">
                        <tr><th colspan="2">Ajouter une image dans /2ai/mail/  (mail/sign pour VE)</th></tr>
                        <tr><td colspan="2">
                                <p><small>Joindre la photo ( Taille maximale 5 Mo )</small></p>
                                <label for="file">Chemin :</label>
                                <input type="file" name="file" size="50" maxlength="100000" accept="image/gif,image/jpeg"/>
                            </td></tr>
                        <tr><td colspan="2"><small>Images à fournir au format JPG, JPEG ou GIF</small></td></tr>
                        <tr><td colspan="2"><input type="button" name="btnAllSelect" value="Tout décocher" onclick="allChecked()"/><br/></td></tr>
                        <?php renderCheckboxes($tab_site, FALSE); ?>
                        <tr><td colspan="2">
                                <input type="hidden" name="mail" value="true"/>
                                <input type="submit" value="Envoyer" />
                            </td></tr>
                    </table>
                </form>
            </div>
        </div>
        <?php echo $waitSearch->getHtmlBody() . "\n" . $waitSearch->cacher();?>
    </body>
</html>
