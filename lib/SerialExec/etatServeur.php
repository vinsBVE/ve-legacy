<?php

/**
 * interface de visualisation et de pilotage de la file d'attente de serialexec
 * 
 * port d'administration = 7413
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/lib/SerialExec/ConnexionSerialExec.class.php");

$objConnexion = new ConnexionSerialExec();
$retour = $objConnexion->sendAdminCommand("stat");
$objConnexion->closeConnexion("admin");
?>
<html>
    <head>
        <title>Etat SerialExec</title>
        <link rel="stylesheet" href="/lib/SerialExec/serialexec.css.php">
        <script type="text/javascript" src="/lib/scriptaculous/lib/prototype.js"></script>
        <script type="text/javascript" src="/lib/scriptaculous/src/scriptaculous.js"></script>
        <script type="text/javascript">
            function sendCommand(){
                $("contenuAdmin").innerHTML = "";
                new Ajax.Request('/lib/SerialExec/sendCommand.php',
				{
				    method:'get',
				    parameters:{
				        cmd:$("commande")
				    },
				    onSuccess: function(transport){$("contenuAdmin").innerHTML = transport.responseText;}, 
				    onFailure: function(){ alert('Something went wrong...') }
				  });

            }
        </script>
    </head>
    <body>
        <center><u><b>Serial Exec</b></u></center>
        <div class="header">Résultat de la commande</div>
        <div class="contenu" id="contenuAdmin"><?php echo nl2br($retour) ?></div>
        <div class="header"><input type="text" id="commande">&nbsp;<button class="bouton" onclick="sendCommand()">Envoyer</button></div>
    </body>
</html>
