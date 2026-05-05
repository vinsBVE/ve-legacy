<?php
// Inclusion de la classe helpzone
include("/home/dirind/www/".$SITE_NAME."/restricted/helpZone/helpZone.class.php");

  //////////////////////////////////////////////////////////////////////////////////////////////
 ///////////////////////         TRAITEMENT DES ARGUMENTS                //////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////
$myHelpZone= ${'_'.$_SERVER['REQUEST_METHOD']}['id'];
if( empty( $myHelpZone ) ) { exit(); }
$myAction= ${'_'.$_SERVER['REQUEST_METHOD']}['action'];
$myWiki = ""; /*changes*/


  //////////////////////////////////////////////////////////////////////////////////////////////
 ///////////////////////              TRAITEMENT ACTION                  //////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////

switch( $myAction )
{
	// Sauvergarde en BD du text d'aide
	case 'save':
	if( isset( $_POST['newtexte'] ) && isset( $_POST['newwiki']) )
	{
		$content= saveHelpZone( $myHelpZone, $_POST['newtexte'], $_POST['newwiki'] );/*changes*/
		break;
	}

	// Edition du text d'aide
	case 'edit':
		$content= editHelpZone( $myHelpZone );
		break;

	// Affichage du texte d'aide (par défaut)
	case 'view':
	default:
		$content= viewHelpZone( $myHelpZone );
		break;
}

if( $content !== false )
{
	global $myWiki;
	echo $content;
	if(!isset($NoteDebug))
	{
			$NoteDebug = new NoteDebug(make_fin_url($l,$SITE_NAME), $SITE_ID, true);
	}
	$NoteDebug->AffWiki = true;
	$NoteDebug->Calque();/*changes*/
	if( !empty($myWiki) )
	{	$NoteDebug->Wiki($myWiki,2);	}
	else
	{	$NoteDebug->Wiki('moteur_de_recherche_interne',2);	}
}

  //////////////////////////////////////////////////////////////////////////////////////////////
 ///////////////////////           FONCTIONS DIVERSES                    //////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////

/**
 * Retourne un text d'aide mis en forme (trim + stripslashes)
 * @param string $idHelpZone Zone d'aide
 */
function getTextAide( $idHelpZone, $editMode=false ) {
	$ecranaide= 'access';
	$monhelpzone=new helpzone($ecranaide,$idHelpZone);
 	$monhelpzone->calculerAide();
 	$content[0] = trim( stripslashes($monhelpzone->getTexteAide() ) );
 	$content[1] = trim(stripslashes($monhelpzone->getWikiAide() ) );/*changes*/
 	global $myWiki;/*changes*/
 	$myWiki = trim(stripslashes($content[1]));/*changes*/
 	if( $content[0] == 'vide' && !$monhelpzone->existeAide() )
 	{
 		if( $editMode ) {
 			// Si le texte d'aide n'existe pas, en mode edition, on affiche pas 'vide'
 			 $content[0]= '';
 		}
 		else {
	 		// Si le texte d'aide n'existe pas, on affiche un message un peu plus joli que 'vide'
 			$content[0]= '<br /><br /><span style="width:100%; font-style:italic; margin:auto; text-align:center">Ce texte d\'aide n\'existe pas à l\'heure actuelle,<br /> cliquez sur \'Editer\' pour le créer </span>';
 		}
 	}
 	return $content;
}


/**
 * Retourne la page de visualisation d'un texte d'aide
 * @param string $idHelpZone Zone d'aide
 * @return string Code source de la page
 */
function viewHelpZone( $idHelpZone ) {

	// Récupère le texte
	$content= getTextAide( $idHelpZone );

	// Path des images des boutons
	$iconPath= getIconPath();

	// Div d'action a effectuer
	$formEdit=  '<form action="'.$_SERVER['PHP_SELF'].'" id="mainform" method="POST">'."\n";
	$formEdit.= '<input type="hidden" name="id" value="'.$idHelpZone.'">'."\n";
	$formEdit.= '<input type="hidden" name="action" value="edit">'."\n";
	$formEdit.= '</form>'."\n";
	$formEdit.= '<div style="width:400px; margin:auto; margin-top:5px">'."\n";
	$formEdit.= '<button style="height: 30px; font-weight: bold;width: 160px; vertical-align:middle;" onclick="document.forms.mainform.submit();">
						<img style="vertical-align: middle;" src="'.$iconPath.'/loupe.png" alt=""> &nbsp;<span style="vertical-align: middle;">Editer</span>
				</button>'."\n";

	// On affiche le bouton 'Fermer' uniquement sous IE
	if( detectIE() ) {
		$formEdit.= '<button style="height: 30px; font-weight: bold;width: 160px; vertical-align:middle;" onclick="opener=self;self.close();">
						<img style="vertical-align: middle;" src="'.$iconPath.'/close.gif" alt=""> &nbsp;<span style="vertical-align: middle;">Fermer</span>
					</button>'."\n";
	}

	$formEdit.= '</div>'."\n";


	// Construction du html
	$htmlSource= getHtmlTop( $idHelpZone );

	$htmlSource.= '<div id="cadrePrincipal" style="padding:3px;width:550px;height:480px;overflow: auto;border:solid black 1px; margin:auto; text-align:left">'."\n";
	$htmlSource.= $content[0];
	$htmlSource.= '</div>'."\n";

	$htmlSource.= $formEdit;

	$htmlSource.= getHtmlEnd();

	return $htmlSource;

}

/**
 * Retourne la page d'édition d'un texte d'aide
 * @param string $idHelpZone Zone d'aide
 * @return string Code html de la page
 */
function editHelpZone( $idHelpZone ) {

	// Récupère le texte d'aide
	$content= getTextAide( $idHelpZone, true );

	// Path des images des boutons
	$iconPath= getIconPath();

	// Construction du html
	$htmlSource = getHtmlTop( $idHelpZone, true );

	$htmlSource.= '<div id="cadrePrincipal" style="width:500px;padding:3px;border:1px solid black;font-family:arial;font-size:9pt;text-align:left;background-color:#FFFFFF;margin:auto">';

	$htmlSource.= '<form id="mainform" action="'.$_SERVER['PHP_SELF'].'" method="POST">'."\n";
	$htmlSource.= '<input type="hidden" name="id" value="'.$idHelpZone.'">'."\n";
	$htmlSource.= '<input type="hidden" name="action" value="save">'."\n";
	$htmlSource.= '<textarea cols="47" rows="32" style="width:500px;" id="newtexteaide" name="newtexte">'.$content[0].'</textarea>';
	$htmlSource.= '<br />'.'<strong>Wiki <span class="wikitext">&#63;</span> link: </strong><input type="text" id="newwikiaide" name="newwiki" size="50" maxlength="60" value="'.$content[1].'"/>'.'<br />';
	$htmlSource.= '</div>';

	$formEdit.= '<div style="width:400px; margin:auto; margin-top:5px">'."\n";
	$formEdit.= '<button style="height: 30px; font-weight: bold;width: 160px; vertical-align:middle;" onclick="document.forms.mainform.submit();">
						<img style="vertical-align: middle;" src="'.$iconPath.'/ok.png" alt=""> &nbsp;<span style="vertical-align: middle;">Enregistrer</span>
				</button>'."\n";

	// On affiche le bouton 'Fermer' uniquement sous IE
	if( detectIE() ) {
		$formEdit.= '<button style="height: 30px; font-weight: bold;width: 160px; vertical-align:middle;" onclick="opener=self;self.close();">
						<img style="vertical-align: middle;" src="'.$iconPath.'/close.gif" alt=""> &nbsp;<span style="vertical-align: middle;">Fermer</span>
					</button>'."\n";
	}
	$formEdit.= '</div>'."\n";
	$formEdit.= '</form>'."\n";

	$htmlSource.= $formEdit;

	$htmlSource.= getHtmlEnd( true );

	return $htmlSource;
}

/**
 * Retourne le début du code html de la page (fonction de factorisation du code)
 * @param int $idHelpZone ID de la zone d'aide
 * @param boolean $editMode Mode modification OUI/NON
 * @return string Code html de la page
 */
function getHtmlTop( $idHelpZone, $editMode=false )
{
	$htmlSource = '<html>'."\n";
	$htmlSource.= '<head>'."\n";
	$htmlSource.= '<script language="javascript">'."\n";
	$htmlSource.= 'function resizeToDiv() {'."\n";
	$htmlSource.= ' var winHeight=document.getElementById(\'cadrePrincipal\').offsetHeight + 250;
        			var winWidth=document.getElementById(\'cadrePrincipal\').offsetWidth + 50;
    				window.resizeTo(winWidth,winHeight);'."\n";
	$htmlSource.= '}'."\n";
	$htmlSource.= '</script>'."\n";
	if( $editMode ) {
		global $SITE_FGCOLOR; /*changes*/
		$htmlSource.="<script type=\"text/javascript\" src=\"/restricted/fckeditor/fckeditor.js\"></script>\n";
		$htmlSource.="<script type=\"text/javascript\" src=\"/restricted/helpZone/helpZone.js\"></script>\n";
		$htmlSource.="<style><!--.wikitext {border:2px solid $SITE_FGCOLOR;color:$SITE_FGCOLOR;}--></style>";/*changes*/
	}
	$htmlSource.= '</head>'."\n";
	$htmlSource.= '<body style="text-align:center; margin:auto">'."\n";
	$htmlSource.= '<h2 style="text-align:center; font-weight:normal; font-size:16px; margin:5px auto; font-style:italic">'.($editMode?"Modification":"Texte d'aide").' : <strong>'.$idHelpZone.'</strong></h2>'."\n";

	return $htmlSource;
}

/**
 * Retourne la fin du code html de la page (fonction de factorisation du code)
 * @param int $idHelpZone ID de la zone d'aide
 * @param boolean $editMode Mode modification OUI/NON
 * @return string Code html de la page
 */
function getHtmlEnd( $editMode=false )
{
	$htmlSource= "\n".'<script language="javascript">resizeToDiv();</script>'."\n";
	if( $editMode ) {
		$htmlSource.= '<script>
			var myTextArea= document.getElementById(\'newtexteaide\');
            var widthfck=myTextArea.offsetWidth;
            var heightfck=myTextArea.offsetHeight;
            oFCKeditor = new FCKeditor(\'newtexteaide\') ;
            oFCKeditor.BasePath	= \'/restricted/fckeditor/\' ;
            // on taille le FCKeditor à la taille du textarea
            oFCKeditor.Width=widthfck;
            oFCKeditor.Height=heightfck;
            // une barre d\'outils personnalisée
            oFCKeditor.ToolbarSet = "ToolbarDI" ;
            oFCKeditor.ReplaceTextarea();
            </script>'."\n";
	}
	$htmlSource.= '</body>'."\n";
	$htmlSource.= '</html>';
	return $htmlSource;
}

/**
 * Met a jour un texte d'aide en BD (le créé si il n'existe pas)
 * @param int $idHelpZone ID de la zone d'aide
 * @param string $newHelpText Nouveau texte d'aide
 * @return string Code html de la page de confirmation
 */
function saveHelpZone( $idHelpZone, $newHelpText, $newHelpWiki ) {
	$ecranaide= 'access';
	$newHelpText= urldecode( $newHelpText );
	$newHelpWiki=mysql_real_escape_string($newHelpWiki);

	$helpZone= new helpzone($ecranaide,$idHelpZone);
	if( $helpZone->existeAide() )
	{
		// Modification du texte d'aide en BD
		$helpZone->modifierAide( $newHelpText, $newHelpWiki );
	}
	else
	{
		// Création du texte d'aide en BD
		$helpZone->creerAide( $newHelpText );
	}

	if( detectIE() ) {

		$htmlSource = '<html><head><meta http-equiv="refresh" content="0;URL=javascript:window.close();"></head>'."\n";
		$htmlSource.= '<body onLoad="opener=self;self.close();" style="margin:auto; text-align:center">'."\n";
		$htmlSource.= '<div style="padding-top:100px; width:400px;height:500px;padding:3px;border:1px solid black;font-family:arial;font-size:9pt;text-align:left;background-color:#FFFFFF;margin:auto">';
		$htmlSource.= '<h2 style="vertical-align:middle; font-weight:bold; text-align:center; font-size:16px; margin:200px auto auto; font-style:italic">Les modifications ont été correctement appliquées</h2>';
		$htmlSource.= '<button style="vertical-align:middle; margin-top:20px; height: 30px; font-weight: bold;width: 160px; margin-left:100px;" onclick="opener=self;self.close();">
							<img style="vertical-align: middle;" src="http://img.archiexpo.fr/images_ae/2ai/contact/close.gif" alt=""> &nbsp;<span style="vertical-align: middle;">Fermer</span>
					</button>'."\n";'>';
		$htmlSource.= '</body>'."\n";
		$htmlSource.= '</html>';
	}
	else {
		header("Location: ".$_SERVER['PHP_SELF']."?id=$idHelpZone" );
		exit();
	}

	return $htmlSource;

}

/**
 * Retourne le chemin vers les icones utilisés dans les boutons
 * @return string
 */
function getIconPath() {
	global $__GLOB__;
	return 'https://'.make_url_site($__GLOB__->getVar( 'l'),"IMG").'/images_'.$__GLOB__->SITE_ID().'/2ai/contact';
}

/**
 * Detecte si le navigateur client est Internet Explorer ou non
 * @return boolean
 */
function detectIE() {
	return (mb_strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE', 0, PROJECT_CHARSET) !== FALSE);
}

?>
