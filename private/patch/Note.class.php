<?php
/**
 * Classe pour inclure des commentaires et des information de Debugage dans l'interface
 *
 * !!! Attention: unique droit de faire des commentaires et affichages de Debug
 * par respect pour le poids des pages et le cache
 **/
class NoteDebug {
	/**
	 * Est-ce qu'on affiche ou pas
	 * @var boolean
	 */
	var $Affiche;
	/**
	 * Flag pour l'affichage des liens vers le wiki
	 * @var boolean
	 */
	var $AffWiki = false;
	/**
	 * Domaine de destination du mail
	 * @var string
	 */
	var $FinUrl;
	/**
	 * repertoire de lock des mails par sujet
	 * @var string
	 */
	var $DirLock = "/home/dirind/www/logs/";
	/**
	 * Durée du lock. 1 minute par défaut
	 * @var int
	 */
	var $ExpireLock = "60";
	/**
	 * Contrôle également l'affichage ou pas. @see NoteDebug::Affiche
	 * Est-ce que ce n'est pas redondant ?
	 * OCL.23.03.2007
	 * @var boolean
	 */
	var $DoStructure = true;
	/**
	 * Statut de l'affichage direct
	 * false => Pas d'affichage direct (defaut)
	 * 1 => Affichage direct de tout
	 * 2 => Affichage direct des warnings seulement
	 * @var mixed
	 */
	var $Direct = false;
	/**
	 * Tableau contenant les infos à afficher
	 * @var array
	 */
	var $info = array();
	/**
	 * Tableau contenant les warnings à afficher
	 * @var array
	 */
	var $warning = array();
	/**
	 * Indice identifiant la destination des commentaires ou warnings.
	 * OCL.23.03.207 Est-ce que c'est pour faire des calques différents ??
	 * @var string
	 */
	var $indice = "base";
	/**
	 * Constructeur de l'outils NoteDebug
	 * @param string $FinUrl Domaine de destination du mail
	 * @param string $SITE_ID Identifiant du site
	 * @param boolean $do Affichage ou pas
	 * @return NoteDebug
	 */
	function NoteDebug( $FinUrl, $SITE_ID, $do = false) {
		$this->Affiche = $this->DoStructure = $do;
		$this->FinUrl = $FinUrl;
		$this->DirLock.= $SITE_ID."/";
		$this->indice = "courant";
	}
	/**
	 * Afficher des liens vers la documentation du Wiki
	 * @param string $page Nom de la page du wiki
	 * @param boolean $retour_accueil Affichage d'un lien de retour à l'accueil
	 */
	function Wiki( $page , $retour_accueil=false ) {
		if( $this->AffWiki ) {
			if($page=="EnCours") {
				$lien = '<a title="La rédaction de la doc est en cours mais non présentable ..." style="font-size:9px;">Rédaction de la doc en cours</a>';
			}
			else {
				$lien = false;
				if($retour_accueil) {
					echo '<a class="wikiAccueil" target="'.(($retour_accueil==2)?"_parent":"_self").'" href="https://'.make_url_site(Application::getLanguage(), 'admin').'/private/admin_index.php" title="Retour à l&#39;accueil" style="position:absolute;z-index:10;top:7px;left:10px;font-size:11px;float:left;color:#EFEFEF;">Revenir à l&#39;accueil</a>'."\n";
				}
				if($page) {
					$lien = '<style type="text/css">'."\n";
					$lien.= '<!--'."\n";
					$lien.= 'a.wiki, a.wiki:active, a.wiki:visited { cursor: pointer; text-decoration:none; font-size: 13px; font-weight:bold; color:'.( Application::getSiteFgColor() ? Application::getSiteFgColor() : '#FF9600' ).';  }'."\n";
					$lien.= 'a.wiki:hover { color: #FEFEFE; }'."\n";
					$lien.= '-->'."\n";
					$lien.= '</style>'."\n";
                    $lien.= '<script type="text/javascript" src="https://'.make_url_site(Application::getLanguage()).'/scripts/win_utils.js"></script>'."\n";
					$lien.= '<a class="wiki" onclick="window/open(\'https://sites.google.com/a/virtual-expo.com/intranet-ve/fonctionnement/fonctionnement-du-back-office-ve/detection-des-liens-casses-et-images-manquantes\',\'InfoWiki\',centered_param(1000,900)+\', status=no, toolbar=no, location=no, menubar=no, scrollbars=yes, resizable=yes \');" title="Accéder au WIKI sur TRAC, voir la documentation correspondante">?</a>';
				}
			}
			if($lien){
				echo '<div style="background-color:#FFFFFF;padding:1px;position:absolute;top:4px;right:30px;z-index:150;border:2px solid '.(Application::getSiteFgColor()?Application::getSiteFgColor():'#FF9600').';">
				     '.$lien.'
				     </div>'."\n";
			}
		}
	}
	/**
	 * Version light de la fonction ci-dessus qui permette de récupérer la sortie plus proprement
	 * (sans inserer des styles ou script dans le corps du doc)
	 */
	function Wikifepachier($page, $retour_accueil=false ) {
		if( $this->AffWiki ) {
			$accueil = '';
			if($retour_accueil) {
				$accueil = '
		<a 	target="'.(($retour_accueil==2)?"_parent":"_self").'"
			href="https://'.make_url_site(Application::getLanguage(), 'admin').'/private/admin_index.php"
			title="Retour à l&#39;accueil"
			style="	position:absolute;
					z-index:10;
					top:7px;
					left:10px;
					font-size:11px;
					float:left;
					color:#EFEFEF;">
			Revenir à l&#39;accueil
		</a>';
			}

			return $accueil.'
	<div style="background-color:#FFFFFF;
				padding:1px;
				position:absolute;
				top:4px;
				right:30px;
				z-index:150;
				border:2px groove '.(Application::getSiteFgColor() ? Application::getSiteFgColor():'#FF9600').';">
		<a 	class="wiki"
			style="	cursor: pointer;
					text-decoration:none;
					font-size: 13px;
					font-weight:bold;
					color:'.( Application::getSiteFgColor() ? Application::getSiteFgColor() : '#FF9600' ).'; "
			onmouseover="this.style.color=\'#000000\';"
			onmouseout="this.style.color=\''.( Application::getSiteFgColor() ? Application::getSiteFgColor() : '#FF9600' ).'\';"
			onclick="window/open(\'http://trac.popfactory.fr/directindustry.com/wiki/'.$page.'\',\'InfoWiki\',centered_param(1000,900)+\', status=no, toolbar=no, location=no, menubar=no, scrollbars=yes, resizable=yes \');"

			title="Accéder au WIKI sur TRAC, voir la documentation correspondante">
			?
		</a>
	</div>';
		}
	}
	/**
	 * Afficher des liens vers la documentation du Wiki, pareil qu'au dessus,
	 * mais pour faire bien les choses on évite de poser un morceau de css en
	 * plein milieu du body à l'arrache. On évite aussi les sorties écran à
	 * l'arrache
	 * @param string $page Nom de la page du wiki
	 * @param boolean $retour_accueil Affichage d'un lien de retour à l'accueil
	 * @return array un tableau contenant le morceau à mettre dans le <head>
	 * (index "head") et l'autre dans le <body> (index "body")
	 */
	function WikiXHTML( $page , $retour_accueil=false ) {
		$head="";
		$body="";
		if( $this->AffWiki ) {
			if($page=="EnCours") {
				$lien = "<a title=\"La rédaction de la doc est en cours mais non présentable ...\" style=\" font-size:9px;\">Rédaction de la doc en cours</a>";
			}
			else {
				$lien = false;
				if($retour_accueil) {
					$body.="<a target=\"".(($retour_accueil==2)?"_parent":"_self")."\" href=\"https://".make_url_site(Application::getLanguage(), 'admin')."/private/admin_index.php\" title=\"Retour à l&#39;accueil\" style=\"position:absolute; top:7px; left:10px; font-size:11px; float:left; color:#EFEFEF;\">Revenir à l&#39;accueil</a>\n";
				}
				if($page) {
					$head.= "<style type=\"text/css\">\n";
					$head.= "a.wiki, a.wiki:active, a.wiki:visited { cursor: pointer; text-decoration:none; font-size: 13px; font-weight:bold; color:".( Application::getSiteFgColor() ? Application::getSiteFgColor() : '#FF9600' ).";  }\n";
					$head.= "a.wiki:hover { color: #FEFEFE; }\n";
					$head.= "</style>\n";
					$head.= "<script type=\"text/javascript\" src=\"/scripts/win_utils.js\"></script>\n";
					$lien.= "<a class=\"wiki\" onclick=\"window/open('http://trac.popfactory.fr/directindustry.com/wiki/".$page."','InfoWiki',centered_param(1000,900)+', status=no, toolbar=no, location=no, menubar=no, scrollbars=yes, resizable=yes ');\" title=\"Accéder au WIKI sur TRAC, voir la documentation correspondante\">?</a>";
				}
			}
			if( $lien ) {
				$body.="<div style=\"background-color:#FFFFFF; padding:1px; position:absolute; top:4px; right:30px; z-index:150;  border: 2px solid ".( Application::getSiteFgColor() ? Application::getSiteFgColor() : '#FF9600' ).";\">\n";
				$body.=$lien."\n";
				$body.="</div>\n";
			}
		}
		return array("head"=>$head,"body"=>$body);
	}
 	/**
 	 * Affiche un commentaire HTML
 	 * @param string $txt Le commentaire à afficher
 	 * @param boolean $warn Est-ce un simple commentaire ou un warning
 	 * @param mixed $tab Destination du commentaire. False => destination par défaut @see NoteDebug::indice
 	 */
	function Comment($txt , $warn = false, $tab=false) {
		if($this->Affiche) {
			if( $this->Direct) {
				if( $this->Direct==1 || ($warn && $this->Direct==2) ) {
					echo $txt."\n";
				}
			}
			else {
				if($tab) {
					$this->indice = $tab;
				}
				if( $txt!='</div>' && mb_strpos($txt, '__ <', 0, PROJECT_CHARSET)===false ) {
					$txt.= "<br>";
					if($warn) {
						if( $warn == "1") {
							$warn = "";
						}
						if( isset($this->warning[$this->indice]) ){
							$this->warning[$this->indice].= "&nbsp;-&nbsp;".$warn." ".$txt."<br>";
						}
						else{
							$this->warning[$this->indice]= "&nbsp;-&nbsp;".$warn." ".$txt."<br>";
						}
					}
					if(isset($this->info[$this->indice])){
						$this->info[$this->indice].= "&nbsp;-&nbsp;".$txt;
					}
					else{
						$this->info[$this->indice]= "&nbsp;-&nbsp;".$txt;
					}
				}
				else {
					if( isset($this->info[$this->indice]) ){
						$this->info[$this->indice].= $txt.'<br>';
					}
					else{
						$this->info[$this->indice]= $txt.'<br>';
					}
				}
			}
		}
	}
	/**
	 * Affiche un tableau de données
	 * @param array $tab Le tableau de données à afficher
	 * @param string $name Le nom du tableau à afficher
	 * @param boolean $warn S'agit-il d'une simple info ou d'un warning
	 * @param unknown_type $pos Destination du commentaire. False => destination par défaut @see NoteDebug::indice
	 */
	function DeplieTab( $tab , $name = false , $warn = false, $pos=false) {
		if($this->Affiche) {
			if( $this->Direct ) {
				if( $this->Direct==1 || ($warn && $this->Direct==2) ) {
					if($name) {
						echo $name." :\n";
					}
					var_export($tab);
				}
			}
			else {
				if($pos) {
					$this->indice = $pos;
				}
				ob_start();

				$info = "&nbsp;-&nbsp;";
				if($name) {
					$info .= $name." :";
				}
				$info .=  "<pre>";
				$info .= var_export($tab, TRUE);
				$info .=  "</pre>";
				if(!isset($this->info[$this->indice])) {
					$this->info[$this->indice] = '';
				}
				if( !$warn ) {
					$this->info[$this->indice].= $info;
				}
				else{
					$this->warning[$this->indice].= "&nbsp;-&nbsp;".$warn."&nbsp;-&nbsp;".$info;
				}
			}
		}
	}
	/**
	 * Nouveau groupe pliable de rangement du NoteDebug
	 * @param string $blockIndice : Indicatif/Nom
	 * @param [option defaut=false] string $script : précision visuel
	 * @param [option defaut=false] string $balise : séparateur au début de la création du block (précisez \n pour avoir un retour avant
	 */
	function InitBlock( $blockIndice , $script=false, $balise=false ){
	    $keyBlock = array_keys( $this->info );
	    $i = 0;
	    while( in_array($blockIndice, $keyBlock) ) {
	        $i++;
	        $blockIndice.=$i;
	    }
		$this->Comment($balise.'<a style="cursor: pointer;" onclick="affichage(&#39;Info'.$blockIndice.'&#39;); return false;">__ <b>'.($script?$script:' Info'.$blockIndice).'</b> __</a><div id="Info'.$blockIndice.'" style="display:none; margin-left: 8px;">', false, $blockIndice );
		$this->indice = $blockIndice;
	}
	/**
	 * Fermeture du block dépliable
	 * Et Indice courant revient à script (valeur par défaut)
	 * @param [option defaut=dernier_utiliser] string $blockIndice
	 */
	function EndBlock( $blockIndice=false ) {
		if(!$blockIndice) $blockIndice = $this->indice;
		$this->Comment('</div>', false, $blockIndice);
		$this->indice = 'script';
	}
	/**
	 * Crée une alerte JS
	 * @param string $txt
	 * @param boolean $js Inclure les tags &lt;script&gt; ou non.
	 */
	function AlertJS( $txt , $js = false) {
		if($this->Affiche && is_string($txt) ) {
			$txt = str_replace(array('"',"\n"),array('"','<br>'),$txt);
			if(!$js) {
				echo '<script type="text/javascript">'."\n";
			}
			echo "\t".'alert("'.$txt.'");'."\n";
			if(!$js) {
				echo '</script>'."\n";
			}
		}
	}
	/**
	 * Définit le statut du cache pour NoteDebug. $this->DoStructure prend
	 * la valeur inverse du status envoyé en paramètre
	 * @param boolean $statut Statut du cache
	 */
	function FaitCache( $statut ) {
		$this->DoStructure = !$statut;
	}
	/**
	 * Définit le statut d'affichage direct
	 *
	 * @param boolean $val
	 */
	function DirectActif( $val ) {
		$this->Direct = $val;
	}
	/**
	 *	Calque pour l'affichage du résultat
	 */
	function Calque() {

		if( $this->Affiche && $this->DoStructure) {
			$this->AffichageJS();
			$out = '#DebugInfo * { color: #333333; } #DebugWarning * { color: #333333; }';
			Application::getPage()->getCSM()->registerStyle('Note:AffichageJS()', $out);
			$out = '
		<div id="DebugLienInfo" style="z-index:150; position:absolute; top:10px; left: 4%; width: 100px;">
			<a href="#" onclick="affichage(\'DebugInfo\'); return false;" id="LienInfoDebug" style="font-size: 10px; background-color:'.Application::getSiteFgColor().';"></a>
		</div>
		<div 	id="DebugInfo"
				align="left"
				style="	z-index:150;
						position:absolute;
						top:50px;
						left: 10%;
						width:80%;
						height:700px;
						display:none;
						background-color: #F9F9F9;
						border: 1px dashed #8c8c8c;
						color: #333333;
						margin:0px;
						padding: 0px;
						line-height:14px;
						font-size:11px;
						overflow:auto;">
		</div>
		<div id="DebugLienWarn" style="z-index:150; position:absolute; top:6px; left: 82%; width: 200px;">
			<a href="#" onclick="affichage(\'DebugWarning\'); return false;" id="LienWarnDebug" style="font-size: 12px; background-color: #FF9999;"></a>
		</div>
		<div 	id="DebugWarning"
				align="left"
				style="	display:none;
						z-index:150;
						position:absolute;
						top:50px;
						left: 10%;
						width: 80%;
						height:700px;
						margin:0px;
						padding:0px;
						line-height:14px;
						font-size:11px;
						overflow:auto;">
		</div>';
			echo $out;
		}
	}

	/**
	 *	Calque pour l'affichage du résultat
	 */
	function CalqueHead() {
		if( $this->Affiche && $this->DoStructure) {
			$html = $this->AffichageJS(false).'
		<style type="text/css">'.$this->getCSS().'</style>';
			return $html;
		}
	}

	function getCSS(){
		return '
			#DebugInfo * { color: #333333; }
			#DebugWarning * { color: #333333; }
			#DebugInfo{
				position:absolute;
		margin:20px;
				padding: 0px;
				top:50px;
		left: 5%;
		width:90%;
				height:700px;
				background-color: #F9F9F9;
				border: 1px dashed #8c8c8c;
				color: #333333;
				line-height:14px;
				font-size:11px;
				overflow:auto;
			}
	#DebugLienInfo{
		z-index:150;
		position:absolute;
		top:50px;
		left:1px;
		width:70px;
		height:17px;
		text-align:center;
		vertical-align:middle;
		background-color:'.Application::getSiteFgColor().';
		border: 1px outset #8c8c8c;
			}
	#DebugLienInfo:hover{border: 1px inset #8c8c8c;}
	#LienInfoDebug{
		font-size:10px;
		text-decoration:none;
		color:black;
	}
	#LienInfoDebug:hover{color:white;}

	#DebugWarning{
		position:absolute;
		top:50px;
		left: 5%;
		width: 90%;
		height:700px;
		margin:20px;
		padding:0px;
		line-height:14px;
		font-size:11px;
		overflow:auto;
		color: #333333;
	}
	#DebugLienWarn{
		z-index:150;
		position:absolute;
		top:6px;
		left: 82%;
		width: 200px;
	}
	#LienWarnDebug{
		font-size: 12px;
		background-color: #FF9999;
	}
			';
	}

	function loadCSS(){
		Application::getPage()->getCSM()->registerStyle('NoteDebug.CSS', $this->getCSS());
	}
	/**
	 *	Calque pour l'affichage du résultat
	 */
	function CalqueBody() {
		if($this->Affiche && $this->DoStructure){
			$html = '
		<div id="DebugLienInfo">
			<a href="#" onclick="affichage(\'DebugInfo\'); return false;" id="LienInfoDebug"></a>
		</div>
		<div id="DebugInfo" align="left" style="display:none; z-index:150;"></div>
		<div id="DebugLienWarn">
			<a href="#" onclick="affichage(\'DebugWarning\'); return false;" id="LienWarnDebug"></a>
		</div>
		<div id="DebugWarning" align="left" style="display:none; z-index:150;"></div>';
			return $html;
		}
	}


	function AffichageJS($ecritureDirecte=true){
		$js = '
		function affichage(num) {
			var item = null;
			if(document.getElementById) {item = document.getElementById(num);}
			else{
				if(document.all){item = document.all[num];}
				else{if(document.layers){item = document.layers[num];}}
			}
			if(item){
				if(item.style){
					if(item.style.display == ""){item.style.display = "none";}
					else{item.style.display = "";}
				}
				else {
					if(item.visibility == "show"){item.visibility = "hidden";}
					else{item.visibility = "show";}
				}
			}
		}';
		ob_start();
		Application::getPage()->getCSM()->registerStartEval('NOTE.AffichageJS', $js);
        $html = ob_get_clean();
		if($ecritureDirecte){
			echo $html; flush();
			return '';
		}
		else{
			return $html;
		}
	}

	public function loadHeader(){
		$this->loadCSS();
		$this->affichageJS();
	}

	/**
	 * Affiche le contenu de l'objet (commentaires et warnings)
	 */
	function Affiche($ecritureDirecte = true) {
		$html = '';
		if($this->Affiche && $this->DoStructure ) {
			$html.= '
<script type="text/javascript">
'.$this->getAfficheJS().'
</script>';
		}
		if($ecritureDirecte){
			echo $html;
			return '';
		}
		else{
			return $html;
		}
	}
	function getAfficheJS(){
		$html = '
	//<![CDATA[';
		if( count($this->info) ) {
			$html.= '
	document.getElementById("LienInfoDebug").style.padding = "2px";
	document.getElementById("LienInfoDebug").innerHTML = "Info Debug";
	document.getElementById("DebugInfo").style.padding = "3px";
	document.getElementById("DebugInfo").innerHTML = "<center> ====== &nbsp; RÉSULTATS DU TRAITEMENT GLOBAL - COMMENTAIRES RECOLTÉS - LISTE DES REQUÊTES &nbsp; ====== <\/center>";';
			foreach($this->info as $detail=>$info) {
				$html.= '
	document.getElementById("DebugInfo").innerHTML += \''.str_replace(array("\n", "\r", "'", "</"),array("<br \/>", "", "&#39;", "<\/"),addslashes($info)).'\';';
			}
		}
		if( count($this->warning) ) {
			$html.= '
	document.getElementById("LienWarnDebug").innerHTML = "&nbsp;CLICK WARNING&nbsp;";
	document.getElementById("LienWarnDebug").style.padding = "2px";
	document.getElementById("LienWarnDebug").style.border = "1px solid #FF0000";
	document.getElementById("DebugWarning").style.padding = "3px";
	document.getElementById("DebugWarning").style.border = "1px solid #FFFFFF";
	document.getElementById("DebugWarning").style.backgroundColor =  "#EEBE9E";
	document.getElementById("DebugWarning").innerHTML =  "<center>ERREUR SUR LA PAGE<\/center>";';
			foreach($this->warning as $detail=>$warn){
				$warn = stripslashes($warn);
				$warn = str_replace(array("\r\n", "\n\r", "\n", "\r"), '<br/>', $warn);
				$html.= "\n\t".'document.getElementById("DebugWarning").innerHTML +=  "'.addcslashes($warn, '"\'/\\').'";';
			}
			$html.= "\n\t".'affichage("DebugWarning");';
		}
		$html.= "\n\t".'//]]>';
		return $html;
	}

	/**
	 * Envoi de mail avec systme de lock pour ne pas surcharger
	 *
	 * @param string $to Adresse du destinataire
	 * @param string $subject Sujet du mail
	 * @param string $body Corps du message
	 * @param boolean $lock On lock ou pas
	 */
	function MailDebug($to, $subject, $body, $lock = false){
		global $argv;
		$do = true;
		if($lock) {
			$LockName = str_replace( array(" ") , array("_") , mb_substr($subject, 0, 20, PROJECT_CHARSET) );
			$LockName = preg_replace( "/([^a-zA-Z0-9_])+/","", $LockName);
			$LockFile = $this->DirLock.$LockName.".lock";
			if( file_exists($LockFile) ) {
				$tmpf = file($LockFile);
				$xtime = !is_numeric($lock) ? 1 : $lock;
				$now = time();
				$test = $tmpf[0] + ($xtime*$this->ExpireLock);
				if($test <= $now ) {
					unlink( $LockFile );
				}
				else {
					$do = false;
				}
			}
			if($do) {
				$f = fopen($LockFile,"a+");
				fwrite($f, time()."\n".date('Y-m-d H:i:s') );
				fclose($f);
			}
		}
		if($do) {
			$UrlComplete = $_SERVER['SCRIPT_URI'].str_replace($_SERVER['SCRIPT_NAME'], '', $_SERVER['REQUEST_URI']);
            require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
            $html       = null;
            $text       = 'ARGV:' . var_export($argv,true) . "\n" . 'Server ID : ' . $this->ServerID() . "\n" . 'Server Ip:' . $_SERVER['SERVER_ADDR'] . "\n" . 'Client IP : ' . Application::getVisitorIp() . "\n" . $UrlComplete . "\n" . ' HTTP_REFERER : ' . $_SERVER['HTTP_REFERER'] . "\n" . $body;
            $moreheader = 'From:' . _DEBUG_SUPPORT_ .  make_fin_url();
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
		}
	}

	/**
	 * Affiche la liste des éléments d'un objet ou d'un tableau.
	 * Traverse l'objet ou le tableau récursivement.
	 *
	 * @param mixed $ref L'objet ou le tableau à lister
	 * @param unknown_type $n
	 */
	function ListeElem( $ref, $n=0) {
		if( $this->Affiche ) {
			if( is_object($ref) ) {
				$ref = (array) $ref;
			}
			if( is_array($ref) ) {
				$tmp = $this->OnlyObj( $ref );
				$n++;
				if( count($tmp) ) {
					foreach( $tmp as $typ ) {
						$this->Comment( str_repeat("&nbsp;",$n*2).$typ );
						if( count($ref[$typ]) ) {
							$this->ListeElem( $ref[$typ], $n);
						}
					}
				}
			}
		}
	}

	/**
	 * recupére dans le tableau retour (passé en référence) la liste des éléments d'un objet ou d'un tableau.
	 * Traverse l'objet ou le tableau récursivement.
	 *
	 * @param mixed $ref L'objet ou le tableau à lister
	 * @param array $retour le tableau qui liste les éléments et qui est modifié par la fonction (passage en référence)
	 */
	function RetourneListeElem( $ref, &$retour) {
		if( is_object($ref) ) {
			$ref = (array) $ref;
		}
		if( is_array($ref) ) {
			$tmp = $this->OnlyObj( $ref );
			$n++;
			if( count($tmp) ) {
				foreach( $tmp as $typ ) {
					$retour[]=$typ;
					if( count($ref[$typ]) ) {
						$this->RetourneListeElem( $ref[$typ], $retour);
					}
				}
			}
		}
	}

	/**
	 * Filtre les éléments d'un tableau et ne retourne que les objets
	 *
	 * @param array $tab Tableau contenant les élément
	 * @return array Le tableau filtré
	 */
	function OnlyObj($tab) {
		$TabR = array();
		foreach( $tab as $type => $val ) {
			if (mb_strpos($type, "Element", 0, PROJECT_CHARSET)!==false || mb_strpos($type, "Visuel", 0, PROJECT_CHARSET)!==false ) {
				if( is_array($val) || is_object($val) ) {
					$TabR[] = $type;
				}
			}
		}
		return $TabR;
	}

	/**
	 * Affiche le poids de la page
	 *
	 */
	function PoidsPage() {
		if( $this->Affiche ) {
			ob_start();
			$size = ob_get_length();
			ob_end_clean();
			ob_start();
			$this->Calque();
			$this->Affiche();
			$size-= ob_get_length();
			ob_end_clean();
			$this->Comment(" Poids HTML + JS de la page en ayant retiré les poids des infoDebug :<br>".number_format( $size , 0 , "" , " ").' octets soit <b>'.number_format( $size/1024 , 3 , "," , " ").' Ko</b> '.( (($size/1024)/1024) > 1 ? 'soit '.number_format( ($size/1024)/1024 , 3 , "," , " ").' Mo ' : '' ) );
		}
	}

	/**
	 * Récupère le nom du serveur et l'affiche en commentaire si $comm = true
	 *
	 * @param boolean $comm Afficher le commentaire ou pas
	 * @return string Le nom du serveur
	 */
	function ServerID( $comm = true) {
		$serverNumber = exec("hostname");
		$serverNumber = mb_substr($serverNumber, "2", NULL, PROJECT_CHARSET);
		$serverName = Application::getSiteId().(int)$serverNumber;
		if( $comm ) {
		    $this->Comment(" Serveur IP: ".Application::getServerValue('SERVER_ADDR'));
		    $this->Comment(" Serveur Name: ".$serverName);
		}
		return $serverName;
	}
}
?>
