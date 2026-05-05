<?php
include_once(Application::getPathBeginning() . '/scripts/load_balancer.php');
include_once(Application::getPathBeginning() . '/scripts/traitement_global/logActionAnnonceurs.inc.php');
include_once(Application::getPathBeginning() . '/scripts/cookies.fun.php');
include_once(Application::getPathBeginning() . '/restricted/FicheSociete_DroitDI.php');
include_once(Application::getPathBeginning() . '/scripts/Url.class.php');
include_once(Application::getPathBeginning() . '/restricted/lib/LibCookies.class.php');

if (!function_exists('has_right')) {
    $w2ai = "";

    /**
     * Fonction pour vérifier si l'accès est autorisé sur une page restricted
     *
     * OCL 2.08.2007 Cette fonction ne retourne apparament pas le résultat
     * attendu si on ne passe pas un $pageid supérieur à 0.
     *
     * @todo Voir si la partie pour $pageid non supérieur à 0 qui utilise la fonction
     * stow() fonctionne correctement... Pas assez de connaissance de l'antériorité des
     * mot de passe access pour pouvoir me lancer la dedans...
     *
     * @param int $s Identifiant de la société
     * @param string $w Mot de passe
     * @param int $pageid ???? Index de la page sur l'interface client ???? on met un pageid si la page peut-etre accédée par les annonceurs
     * avec leur mot de passe "normal"
     *
     * @return boolean
     */
    function has_right($s, $w, $pageid = 0)
    {
        // Mot de passe Joker.
        global $w2ai, $hasRight;

        if ($hasRight != null) {
            return $hasRight;
        }

        // S'il manque un des paramètres, on n'autorise pas l'accès
        if (!$s || !$w) {
            $hasRight = false;
            return false;
        }

        // Je recupere le mot de passe de la societe et le concatene avec la base commune
        $wSociete = "";
        $q = "SELECT PWD FROM Societe WHERE ID = " . (int)$s;
        $r = mysql_load_balanced_query($q);
        if ($r)
            list($wSociete) = mysql_fetch_row($r);
        if (preg_match('/\w{6}([^0-9A-Za-záàâäãåçéèêëíìîïñóòôöõúùûüýÿæœÁÀÂÄÃÅÇÉÈÊËÍÌİÎÏÑÓÒÔÖÕÚÙÛÜÝŸÆŒ]+)/', $wSociete, $ws)) {
            $wSociete = str_replace($ws [1], '_', $wSociete);
        }
        $w2ai = makeW2aiSoc($wSociete);

        $w = stripslashes($w);
        // Le fs est rajouté pour permettre aux outsourceurs d'avoir accées aux interface BO idpText, vidéos etc...
        if (preg_match('/\w{6}([^0-9A-Za-záàâäãåçéèêëíìîïñóòôöõúùûüýÿæœÁÀÂÄÃÅÇÉÈÊËÍÌİÎÏÑÓÒÔÖÕÚÙÛÜÝŸÆŒ]+)fs/', $w, $pw)) {
            $w = str_replace($pw [1], '_', $w);
        }

        // Si on a le mot de passe joker, on autorise l'accès par défaut
        // on autorise aussi l'acces avec mot de passe "outsourcing" en droit stag
        if ($w === $w2ai ||
                ($w == $wSociete . Application::getWOutSourcing() && (
                !is_null(Application::isSetRequestParameter('droit')) || droit_stag(Application::getRequestParameterValue('droit'))
                )
                )) {
            if (isVeUser($w)) {
                // Suite au ticket #18859, on ouvre l'interface de comparaison aux outsourceurs et en interne depuis l'extérieur.
                // Si on vient de l'interface de comparaison et que l'on est authentifié ve_user.
                if (9999 === $pageid && Application::isSetRequestParameter('action')) {
                    return TRUE;
                }

                // Si on vient de l'interface de comparaison et que l'on n'est pas authentifié ve_user.
                if (9999 === $pageid) {
                    authenticate_ve_user();
                    $hasRight = TRUE;
                    return TRUE;
                }

                // Pour toutes les autres interfaces
                if (!isOutSourcer($w) && Url::ipExterne()) {
                    header('Location: /');
                    die("");
                }
                if (!Application::isSetRequestParameter('action')) {
                    authenticate_ve_user();
                }
            }
            $hasRight = true;
            return true;
        }

        // Traitement si on a un pageid supérieur à 0
        // OCL 02.08.2007 ??? A quoi correspond ce pageid exactement ???
        /// ??? index du menu de la page de l'interface client ???
        if ($pageid > 0) {

            if ($r && $wSociete) {
                if (// s'il y a un mot de passe société dans la table Societe et que soit :
                        ((mb_strlen($w, PROJECT_CHARSET) == 7 || mb_strlen($w, PROJECT_CHARSET) == 8) && $w == $wSociete) // le mot de passe tapé est le meme que celui de la base
                        ||
                        ((mb_strlen($w, PROJECT_CHARSET) == 8 || mb_strlen($w, PROJECT_CHARSET) == 9) && $w == $wSociete . "L" ) // le mot de passe tapé est égal au mot de passe de la base suivi de la lettre L ...
                ) {
                    $hasRight = true;
                    return true; // alors c'est ok
                } else {
                    $hasRight = false;
                    return false; // pas contre, si le mot de passe societe n'est pas correct, on ne regarde pas le mot de passe avec la stow() method, car la societe est en ligne... stow() c'est que pour les societes pas en ligne.
                }
            }

            /**
             * On genere le password comme sous access en mode test
             */
            if (preg_match("/^(.......)(L)?$/", $w, $tok)) {
                $wTest = $tok[1];
                $limit = $tok[2];

                if ((stow($s) == $wTest) && ( ($limit == "") || ($limit == "L") ))
                    return true;
            }
        }
        $hasRight = false;
        return false;
    }

    /**
     * Force la présence du cookie VE_USER, à utiliser avec les pages sans le mot de passe magique
     * ou non lié à une société.
     * ex : /restricted/FicheSocieteComparaison/liste_modification.php
     *
     * Si user est passé en paramètre et est différent de VE_USER on redirige vers select_ve_user.php
     */
    function authenticate_ve_user()
    {
        global $user;
        if (!isset($user) || empty($user)) {
            if ($_COOKIE['VE_USER'] === 'pop')
                $user = false;
            elseif (isset($_GET['user']))
                $user = mb_strtolower($_GET['user'], PROJECT_CHARSET);
            elseif (isset($_COOKIE['VE_USER']))
                $user = mb_strtolower($_COOKIE['VE_USER'], PROJECT_CHARSET);
            elseif (isset($_POST['user']))
                $user = mb_strtolower($_POST['user'], PROJECT_CHARSET);
            else
                $user = false;
        } else {
            $user = mb_strtolower($user, PROJECT_CHARSET);
        }

        // La liste des script ou l'authentification est obligatoire
        $AuthentificationIsRequired = array(
            'ContactList.php',
            'FicheSociete_ChangeImage.php',
            'FicheSociete_ChangeVideo.php',
            'FicheSociete_EtatSociete.php',
            'FicheSociete_ImageProduitRecadrer.php',
            'FicheSociete_CropImage.php',
            'FicheSociete_PreviewImage.php',
            'FicheSociete_ModifIDP.php',
            'FicheSociete_NouvelleImage.php',
            'FicheSociete_NouvelleVideo.php',
            'FicheSociete_SaveElement.php',
            'FicheSociete_SuppAnnonceur.php',
            'FicheSociete_SupprimerVideo.php',
            'FicheSociete_ValideKW.php',
            'FicheSociete.php',
            'FicheSocieteComparaison/index.php',
            'listeOutSourceurs.php',
            'outsourceursRecupContact.php',
            'PDFListModif.php',
            'SaveIDP_lien.php',
            'SaveIDP.php',
            'ExhibitionList.php',
            'FicheSociete_LoupeIDPLien.php',
        );

        //On vérifie que l'utilisateur existe
        if ($user && ($user != 'pop')) {
            $sql = "SELECT
                        DISTINCT LOWER(ID), NomComplet
                    FROM
                        common.SignatureVE
                    WHERE
                        LOWER(ID)='" . $user . "'
            ";
            $res = mysql_load_balanced_query($sql);
            if (mysql_num_rows($res) == 0) {
                $old_user = $user;
                unset($user);
            }
        }

        // Si $user est valide
        if ($user) {
            // Si $user est different du précédent, on relogue?
            if (!empty($_COOKIE['VE_USER']) && (mb_strtolower($_COOKIE['VE_USER'], PROJECT_CHARSET) != $user)) {
                $change_user = '&change_user=' . $user;
                $identification_ve_user = make_url_site(Application::getLanguage(), 'www') . '/restricted/select_ve_user.php';
                //On fait suivre les post et get
                $url_params = array();
                // _POST
                foreach ($_POST as $k => $v) {
                    $url_params['&' . $k . '=' . $v] = '&' . $k . '=' . $v;
                }
                // _GET
                foreach ($_GET as $k => $v) {
                    $url_params['&_post' . $k . '=' . $v] = '&_post' . $k . '=' . $v;
                }
                // Construction de l'url
                $url = $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"] . implode('', $url_params);
                $url_asked = str_replace(array('?', '&_post', '&'), array('@@1', '@@3', '@@2'), $url);
                $url_asked = str_replace(array('@@1user=' . $user, '@@2user=' . $user), array('', ''), $url_asked);
                // Redirection vers select_ve_user
                die("<script type=\"text/javascript\">document.location.href = 'https://" . $identification_ve_user . "?url_asked=" . $url_asked . $change_user . "';</script>");
            }
            // On ecrit le ccokie VE_USER d'identification avec + 1 an
            LibCookies::_SetCookie("VE_USER", $user, time() + 31536000, '/', '.' . make_fin_url(Application::getLanguage(), Application::getSiteId()));
            preg_match("/\/(?:restricted|r|private)\/(.*\.php)/", $_SERVER['PHP_SELF'], $out);

            // Si on est dans une des pages necessitant l'authentification, on ecrit le div rouge avec le login
            if (in_array($out[1], $AuthentificationIsRequired)) {
                echo renderIdentificationDiv($user);
            }
        } else {
            // Si on est pas logué
            preg_match("/\/(?:restricted|r|private)\/(.*\.php)/", $_SERVER['PHP_SELF'], $out);
            // Si on est dans une des pages necessitant l'authentification
            if (in_array($out[1], $AuthentificationIsRequired)) {

                $identification_ve_user = make_url_site(Application::getLanguage(), 'www') . '/restricted/select_ve_user.php';
                //On fait suivre les post et get
                $url_params = array();
                // _POST
                foreach ($_POST as $k => $v) {
                    $url_params['&' . $k . '=' . $v] = '&' . $k . '=' . $v;
                }
                // _GET
                foreach ($_GET as $k => $v) {
                    $url_params['&_post' . $k . '=' . $v] = '&_post' . $k . '=' . $v;
                }
                // Construction de l'url
                $url = $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"] . implode('', $url_params);
                $url_asked = str_replace(array('?', '&_post', '&'), array('@@1', '@@3', '@@2'), $url);
                if ($old_user) {
                    $url_asked = str_replace(array('@@1user=' . $old_user, '@@2user=' . $old_user), array('', ''), $url_asked);
                    $old_user = "&old_user=" . $old_user;
                }
                // Redirection vers select_ve_user
                die("<script type=\"text/javascript\">document.location.href = 'https://" . $identification_ve_user . "?url_asked=" . $url_asked . $old_user . "';</script>");
            }
        }
    }

    /** Cette fonction doit rester la jumelle de celle de access et vice-versa */
    // OCL 02.08.2007 Cette fonction est-elle encore à jour et pertinente ?????
    function stow($s)
    {
        $tmp = "";
        for ($i = 0; $i < mb_strlen($s, PROJECT_CHARSET); $i++)
            $tmp .= ord(mb_substr($s, $i, 1, PROJECT_CHARSET));

        /**
          TMP = StrReverse(Right(CStr(Abs(CDbl(TMP) * 7) - 3), 7))
         */
        $tmp = strrev(mb_substr("" . abs(($tmp * 7) - 3), -7, NULL, PROJECT_CHARSET));

        /**
          If (CLng(Mid(TMP, 3, 1)) > 6) Then
         */
        if (mb_substr($tmp, 2, 1, PROJECT_CHARSET) > 6) {
            /**
              TMP = Mid(TMP, 1, 2) & Chr$(75 + CLng(Mid(TMP, 2, 1))) & Mid(TMP, 2, 2) & Chr$(65 + CLng(Right(TMP, 1))) & Mid(TMP, 4)
             */
            $tmp = mb_substr($tmp, 0, 2, PROJECT_CHARSET) . chr(75 + mb_substr($tmp, 1, 1, PROJECT_CHARSET)) . mb_substr($tmp, 1, 2, PROJECT_CHARSET) . chr(65 + mb_substr($tmp, -1, NULL, PROJECT_CHARSET)) . mb_substr($tmp, 3, NULL, PROJECT_CHARSET);
        } else {
            /**
              TMP = Mid(TMP, 1, 1) & Chr$(75 + CLng(Mid(TMP, 1, 1))) & Mid(TMP, 1, 2) & Chr$(65 + CLng(Right(Mid(TMP, 1, Len(TMP) - 1), 1))) & Mid(TMP, 3)
             */
            $tmp = mb_substr($tmp, 0, 1, PROJECT_CHARSET) . chr(75 + mb_substr($tmp, 0, 1, PROJECT_CHARSET)) . mb_substr($tmp, 0, 2, PROJECT_CHARSET) . chr(65 + mb_substr($tmp, -2, 1, PROJECT_CHARSET)) . mb_substr($tmp, 2, NULL, PROJECT_CHARSET);
        }

        /**
          TMP = TMP & "Af45Jzr"
         */
        $tmp .= "Af45Jzr";

        /**
          TMP = Left(TMP, 7)
         */
        $tmp = mb_substr($tmp, 0, 7, PROJECT_CHARSET);

        return $tmp;
    }

    /**
     * Fonction qui construit le w2ai spécifique a une société
     *
     * @param string $wSociete mot de passe de la société
     * @return string $w2aiSoc le mot de passe "passe partout" de la société
     */
    function makeW2aiSoc($wSociete)
    {
        if (!preg_match("/" . Application::getBaseW2Ai() . "/", $wSociete)) {
            if ($wSociete) {
                $w2aiSoc = $wSociete . Application::getBaseW2Ai();
            } else {
                $w2aiSoc = $wSociete;
            }
        } else {
            $w2aiSoc = $wSociete;
        }
        return $w2aiSoc;
    }
}
?>
