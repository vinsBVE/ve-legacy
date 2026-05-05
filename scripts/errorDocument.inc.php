<?php
/**
 * Ce script est destiné a être inclus en cas d'erreur serveur de type 403, 410, ou la redirection n'a pas de sens.
 * Cependant pour le visiteur, il est prevu que si on fournit une variable $url
 * la redirection se fasse par javascript après qq secondes.
 *
 *
 * @param array $http tableau des codes d'erreur http
 * @param string $url url vers laquelle on doit rediriger en javascript
 *
 */

$msg = '';
$onload = '';

if($url!=false){
    // delai en millisecondes
    $delay = 3000;
    $msg = 'You will be redirect in '.($delay/1000).'secondes<br />';
    $msg .= "<a href=\"$url\">go to : $url</a>";
    $onload = ' onload = "redirect()" ';
}

?>

<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 2.0//EN">
<html>
    <head>
        <title><?php echo $http[$num];?></title>
        <script language="javascript">
            function redirect() {
                //alert('<?=$url?>');
                document.getElementById('msg').innerHTML='<?=$msg?>';
                setTimeout('document.location.href =\'<?=$url?>\'',<?=$delay?>);
            }
        </script>

    </head>
    <body<?php echo $onload;?>>
        <center>
        <h1><?php echo $http[$num];?></h1>
        <p id="msg"></p>
        </center>
    </body>
</html>

<?php
exit();
?>
