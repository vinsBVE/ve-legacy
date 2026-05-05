<?php
/**
 * certaine fonctions de ce fichier sont testé unitairement :
 * @sa testMail2dbLibrary.php
 */
// On déclare d'abord les fonctions:

// Si la fonction getmxrr n'existe pas (serveur windows),
// On la créé à l'aide de la commande DOS <nslookup>
if(!function_exists('getmxrr'))
{
    function getmxrr($hostname,&$mxhosts)
    {
        if(!is_array($mxhosts))
            $mxhosts = array();
        if( !empty( $hostname ) )
        {
            @exec( "nslookup -type=MX $hostname", $output, $ret );
            while( list( $k, $line ) = each( $output ) )
            {
                // On recherche la présence de d'entrées MX:
                if( preg_match( "/^{$hostname}\tMX preference = ([0-9]+), mail exchanger = (.*)$/", $line, $parts ))
                {
                    $mxhosts[ $parts[1] ] = $parts[2];
                }
                else if(preg_match("/^(.*) mail exchanger = (.*)$/",$line,$parts)){
                	$mxhosts[$parts[1]] = $parts[2];
                }
            }
            if( count( $mxhosts ) )
            {
                // S'il y a plusieurs enregistrements MX, on les classe par ordre de priorité
                reset( $mxhosts );
                ksort( $mxhosts );
                $i = 0;
                while( list( $pref, $host ) = each( $mxhosts ) )
                {
                    $mxhosts2[$i] = $host;
                    $i++;
                }
                $mxhosts = $mxhosts2;
                return true;
            }else{
                 return false;
            }
        }
    }
}

/**
 * Retourne la liste des mails VE contenus dans la base Postfix
 *
 * @return array
 */
function getPostfixMail() {
    $lstMailVe = array();

    $sql = "SELECT address FROM alias;";
    $r = mysql_load_balanced_mail_query($sql);
    while($r && $row = mysql_fetch_object($r)) {
        // de nombreux alias sont du type address: "@nauticexpo.com.mx" ou "@nautic-expo.com"
        if (mb_strpos($row->address, '@', 0, PROJECT_CHARSET) !== 0) {
            $lstMailVe[] = $row->address;
        }
    }

    $sql = "SELECT username FROM mailbox;";
    $r = mysql_load_balanced_mail_query($sql);
    while($r && $row = mysql_fetch_object($r)) {
        if (mb_strpos($row->username, '@', 0, PROJECT_CHARSET) !== 0) {
            $lstMailVe[] = $row->username;
        }
    }
    return $lstMailVe;
}

/**
 * Retourne TRUE si la chaine en param (champ From)
 * contient @directindustry @nauticexpo ou @archiexpo
 * et n'est pas connu de la base postfix.
 * FALSE sinon.
 *
 * @param string $strFrom
 * @param boolean $quiet
 * @return boolean
 */
function isUnknownPostfix($strFrom, $quiet=false) {
    if( $quiet ) {
        ob_start();
    }
    // liste des mails connus de postfix initialisés plus bas.
    global $lstMailPostfixVe;
    $retour = FALSE; // à priori il ne sagit pas d'un mail à exclure

    // on essaye d'aller le chercher qu'une fois.
    if ( empty($lstMailPostfixVe) ) {
        echo "execution de getPostfixMail()\n";
        $lstMailPostfixVe = getPostfixMail();
        echo 'postfix connait '.count($lstMailPostfixVe).' adresses mail'."\n";
    }

    // Si le param contient bien le nom du site
    if ( preg_match("/@(directindustry|nauticexpo|archiexpo)/",$strFrom) ) {
        // Mais que postfix ne le connais pas
        if ( !in_array($strFrom, $lstMailPostfixVe) ) {
            // temporairement je ne traite pas les From comportant 'request'
            // l'alias n'existe que sur le domaine directindustry
            if ( strstr($strFrom,'request')===false){
                echo "$strFrom n'est pas connu de la base postfix\n";
                $retour = TRUE;
            }
        }
    }
    if( $quiet ) {
        ob_get_clean();
    }


    return $retour;
}
/**
 * retourne la regExp permettant de verifier la construction syntaxique de l'adresse mail selon la norme.
 * @return string
 */
function getMailRegExp(){
    return '^[[:alpha:]]{1}[[:alnum:]]*((\.|_|-)[[:alnum:]]+)*@[[:alnum:]]*((\.|-)[[:alnum:]]+)*(\.[[:alpha:]]{2,})$';
}
/**
 * Retourne true si le mail a un format valide
 * false sinon
 *
 * @sa testMail2dbLibrary.php
 *
 * @param $email string
 * @param $strict bolean
 * @return boolean
 */
function isValidMail($email,$strict=TRUE) {

    // On test directement si l'adresse mail est valide
    if( preg_match("/" . getMailRegExp() . "/", $email) ) {
        return TRUE;
    }
    // Sinon on a pu recevoir une chaine du type : "Renecita Gyarmati" <Gyarmatiyry@brand-lighting.com>
    // ou bien MAILER-DAEMON@mail.directindustry.com (Mail Delivery System) Alors on essaye de nettoyer.
    elseif( preg_match('/([-: a-zA-Z0-9\.,_@\"]+)?<?([^ >]+)>?/i',$email,$stuff) && !$strict) {

        if (mb_strpos($stuff[2], '@', 0, PROJECT_CHARSET) !== false) {
            $email = $stuff[2];
        }
        elseif($stuff[1]!==false && mb_strpos($stuff[1], '@', 0, PROJECT_CHARSET)!==false){
            $email = trim($stuff[1]);
        }
        elseif(mb_strpos($stuff[2], '@', 0, PROJECT_CHARSET)===0) {
            $email = $stuff[1].$stuff[2];
        }
        else{
            return FALSE;
        }

        // Je reapplique l'expression du debut
        if( preg_match("/" . getMailRegExp() . "/", $email) ) {
            return TRUE;
        }
        else {
            return FALSE;
        }
    }
    else {
        return FALSE;
    }
}

/**
 * Retourne TRUE si un mail a pu etre extrait de la chaine $string FALSE sinon.
 * Si un mail a pu etre extrait alors la chaine $string passée en référence est affectée avec cette email.
 * @param string $string chaine passée en référence a affecter avec l'email quelle contient qd c le cas.
 * @return boolean
 */
function getMailFromString(&$string){
    $email = '';
    if( preg_match('/([-: a-zA-Z0-9\.,_@\"]+)?<?([^ >]+)>?/',$email,$stuff)) {
        if(mb_strpos($stuff[2], '@', 0, PROJECT_CHARSET)!==false){
            $email = $stuff[2];
        }
        elseif($stuff[1]!==false && mb_strpos($stuff[1], '@', 0, PROJECT_CHARSET)!==false){
            $email = trim($stuff[1]);
        }
        elseif(mb_strpos($stuff[2], '@', 0, PROJECT_CHARSET)===0) {
            $email = $stuff[1].$stuff[2];
        }
    }
    if(!empty($email) && preg_match("/" . getMailRegExp() . "/", $email) ) {
        $string = $email;
        return TRUE;
    }
    else {
        return FALSE;
    }
}

function mailCheck($Email,$nb_tentative=1,$EmailFromServer=null)
{
    // L'adresse email doit être correctement formatée
    if(!isValidMail($Email)){
        echo('L\'adresse '.$Email.' est mal formatée');
        return false;
    }
    // On récupère le domaine
    list(,$domain ) = explode('@',$Email);
    // On cherche des enregistrements MX dans les DNS
    if (getmxrr($domain, $MXHost))
        $ConnectAddress = $MXHost[0];
    else
        $ConnectAddress = $domain;


    //timeout en fonction du nombre de fois ou on a deja essayé d'envoyer le mail
    //pour ne pas supprimer un mail juste parce qu'il est un peu lent
    if(!$nb_tentative){
        $nb_tentative = 1;
    }
    $timeOut = $nb_tentative * 3;
    // On créé la connexion sur le port smtp (25)
    $Connect = @fsockopen($ConnectAddress,25,$errno,$errstr,$timeOut);
    if($Connect !== false)
    {
        if(preg_match("/^220/", $Out = fgets($Connect, 1024)))
        {
         if ($EmailFromServer==null)
          {$EmailFromServer = make_fin_url();
          }

         $EmailFrom="infoprod@".$EmailFromServer;


            $hello="HELO $EmailFromServer";
            echo "Je dis: $hello\r\n";
            fputs ($Connect, "$hello\r\n");
            $Out = fgets ( $Connect, 1024 );
            echo "Il repond: ".$Out."\n";
            echo "Je dis: MAIL FROM: <{$EmailFrom}>\r\n";
            fputs ($Connect, "MAIL FROM: <{$EmailFrom}>\r\n");
            $From = fgets ( $Connect, 1024 );
            echo "Il repond: ".$From."\n";
            echo "Je dis: RCPT TO: <{$Email}>\r\n";
            fputs ($Connect, "RCPT TO: <{$Email}>\r\n");
            $To = fgets ($Connect, 1024);
            echo "Il repond: ".$To."\n";
            echo "Je dis QUIT \r\n";
            fputs ($Connect, "QUIT\r\n");
            fclose($Connect);
            // Si le code renvoyé par la commande RCPT TO est 250 ou 251 (cf: RFC)
            // Alors l'adresse existe
            if (!preg_match ("/^250/", $To) && !preg_match ( "/^251/", $To )){
                // Adresse rejetée par le serveur
                echo "\nadresse ".$Email." (".$ConnectAddress.") rejetée (".preg_replace("/[\n\r]*/","",$To).")\n";
                return false;

            }
            else
                // Adresse acceptée par le serveur
                return true;
        }else{
            // Le serveur n'a pas répondu
            echo "le serveur n'a pas repondu".$Email;
            return false;
        }
    }else{
        // Connexion au serveur de messagerie impossible
        // vous pouvez afficher le message d'erreur en décommentant la ligne suivante:
        echo $Email."(".$ConnectAddress.") => ".$errno."-".$errstr;
        return false;

    }
}
?>
