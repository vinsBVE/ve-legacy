<?php
include_once(Application::getPathBeginning() . '/restricted/traitementVideo.class.php');
/**
 * Lecteur vidéo pour les vidéos de produits.
 *
 * UTILISATION:
 *
 * -# instancier l'objet en debut de script
 *		ex.
 *		include("/home/dirind/www/".$SITE_NAME."/restricted/lecteurVideo.class.php");
 *		$lecteur = new lecteurVideo('lecteurVideo',$wVideo, $hVideo, $margeDivLect);
 *
 * -# appeller la méthode getHEAD() dans l'en-tête du document html
 *		ex.
 *		<head>
 *		<?=$lecteur->getHEAD(); ?>
 *		...
 *		</head>
 *
 * -# appeller la méthode getLecteurVideoBody() dans le corps du document html
 *		ex.
 *		<body>
 *		<?=$lecteur->getLecteurVideoBody(); ?>
 *		...
 *		</body>
 *
 * -# appeller la méthode getOnClick() lors de la définition de l'element avec lequelle
 *      on souhaite déclancher l'affichage
 *		ex.
 *		...
 *		<table>
 *			<tr>
 *				<td <?=$lecteur->getOnClick($d["idVideo"], $d["idProduit"], $d["langue"])?>>
 *		...
 * .
 *
 * Notes:
 * - la fonction onClick redéfini le style!!! c'est pas tres malin si l'element dans lequel on l'inclus a déja un attribut style définit... mais bon, c'est facile à faire sauter aussi
 * - piege:
 *  - la méthode getOnClick RENVOI le code html
 *  - les autres méthodes ECRIVENT le code html
 *  .
 * .
 */
class lecteurVideo {
    /**
     * Référence à l'objet global
     * @var GlobalVar
     */
    var $objGlobal;
    /**
     * Identifiant du lecteur vidéo
     * @var string
     */
    var $idLecteur = 'lecteur';
    /**
     * Largeur de la vidéo
     * @var int
     */
    var $wVideo = '';
    /**
     * Hauteur de la vidéo
     * @var int
     */
    var $hVideo = '';
    /**
     * Marge autour de la vidéo
     * @var int
     */
    var $marge = '';
    /**
     * Autoriser une nouvelle video
     * @var boolean
     */
    var $nouvelleVideoAuthorise = false;
    /**
     * Couleur de fond
     * @var string
     */
    var $backColor;
    var $coulMouseOut = '#0000FF';
    var $coulMouseOver = '#7777FF';
    /**
	 * Constructeur
	 * @param string idLecteur : id de la div contenant le lecteur sur la page
	 * @param int width : largeur de la div
	 * @param int height : hauteur de la div
	 * @param int marge : marge en px
	 */
    function lecteurVideo($idLecteur,$wVideo=480,$hVideo=360,$marge=3){
        global $__GLOB__,$l ,$SITE_ID;
        $this->objGlobal =& $__GLOB__;
        $this->idLecteur = $idLecteur;
        $this->wVideo = $wVideo;
        $this->hVideo = $hVideo;
        $this->marge = $marge;
        $this->wVideoCachee = -2*($this->wVideo+$this->marge);
        $this->hVideoCachee = -2*($this->hVideo+$this->marge);
        $this->backColor = "E0E0E0";
        $this->l = $l;
        $this->messageAttente = '
			<div id="waitsearch_video" style="position:relative;width:100%;top:45%;z-index:200;font-family:Verdana;font-size:10px;text-align:center;">
				'.Translate(1218).'
			</div>';
		$this->messageDownloadFlash = "<a class='a_recherche_maigre' target='_blank' href='http://www.adobe.com/go/getflash/'>".Translate(1124,$l)."</a>";
		//attention piege: ne pas mettre de " ni de \n dans la phrase (appel js par la suite)
    }
    /**
	 * Fonction qui écrit le code html du lecteur dans la head du document
	 * @param boolean winutils : on inclue ou pas le script /scripts/win_utils.js
	 */
    function getHEAD(){
        global $__GLOB__, $SITE_ID, $droit, $profil, $s, $w, $SITE_NAME;
		$CSM = Application::getPage()->getClientScriptManager();
		ob_start();
		//CAT20091009 on utilise un beau tableau pour le lecteur video, mais si on ne fait pas l'include de headGlobalJsVars.inc.php ça plante!
		//todo: vérifier les variables globales utilisées par les script ci-dessous
        $jsVideoVarArray = array(
            'idLecteur'=>$this->idLecteur,
            'context'=>$this->objGlobal->CONTEXT(),
            'wVideo'=>$this->wVideo,
            'marge'=>$this->marge,
            'hVideo'=>$this->hVideo,
            'messageAttente'=>$this->messageAttente,
            'nouvelleVideoAuthorise'=>$this->nouvelleVideoAuthorise,
            'backColor'=>$this->backColor,
            'droit'=>$droit,
            's'=>$s,
        	'w'=>$w,
            'messageDownloadFlash'=>$this->messageDownloadFlash,
            'profil'=>$profil
        );
        $CSM->registerHeadVar('jsVideoVarArray', $jsVideoVarArray);
        $CSM->registerScriptFile('/scripts/win_utils.js');
        $CSM->registerScriptFile('/scripts/item_id.js');
        $CSM->registerScriptFile('/lib/jquery/jquery.js');
        $CSM->registerScriptFile('/lib/jwplayer/jwplayer.key.js');
        $CSM->registerScriptFile('/lib/jwplayer/jwplayer.js');
        $CSM->registerScriptFile('/restricted/lecteurVideo.js');

		include_once(Application::getPathBeginning() . '/scripts/headGlobalJsVars.inc.php');
		/*
		//Feinte de rendu dans restricted et private
		if(preg_match("/\/(r(?:estricted)?|p(?:rivate)?)\//", $_SERVER['SCRIPT_URL'])){
			echo $__GLOB__->getCSM()->renderHeadVars();
			echo $__GLOB__->getCSM()->renderScriptFiles();
		}
		*/
		$out = '
    	#'.$this->idLecteur.' {
    		position:absolute;
    		border:2px solid #F7F7F7;
    		border-right-color: #C0C0C0;
    		border-bottom-color: #C0C0C0;
    		top:-800px;
    		left:-600px;
    		width:'.($this->wVideo+2*$this->marge).';
    		height:'.($this->hVideo+2*$this->marge+50).';
    		background-color:#'.$this->backColor.';
    		padding:'.$this->marge.';
    		z-index:1005;
    	}
    	#divBloquante_'.$this->idLecteur.' {
    		position:absolute;
    		top:0px;
    		left:0px;
    		width:100%;
    		height:100%;
    		z-index:1004;
    		background-color:#FFFFFF;
    		-moz-opacity:0.4;
    		opacity: 0.4;
    		filter:alpha(opacity=40);
    	}
    	#divLecteur{
    		position:relative;
    		background-color:#'.$this->backColor.';
    		border:1px ridge #FFFFFF;
    		width:'.$this->wVideo.';
    		height:'.$this->hVideo.';
    		color:'.$this->coulMouseOut.';
    		font-family:Verdana;
    	}
    	#menu{
    		position:absolute;
    		bottom:'.(($this->menuSupprimer || $this->menuAjouter) ? '15' : '5').'px;
    		font-family:Verdana;
    		font-size:10px;
    		width:100%;
    		color:'.$this->coulMouseOut.';
    	}';
        $CSM->registerStyle('lecteurVideo', $out);
		//Feinte de rendu dans restricted et private
		/*
		if(preg_match("/\/(r(?:estricted)?|p(?:rivate)?)\//", $_SERVER['SCRIPT_URL'])){
			echo $__GLOB__->getCSM()->renderStyles();
		}
		*/
		return ob_get_clean();
    }
    /**
	 * Fonction qui écrit le code html du lecteur dans le corps du document
	 */
    function getLecteurVideoBody(){
        $labelManager = Application::getLabelManager();
        $contextBean = Application::getContextBean();
        $siteBean = $contextBean->getSiteBean();
        global $SITE_ID, $l;
		$out = '
    	<div id="'.$this->idLecteur.'">
    		<div id="menu" style="text-align:center;">';
    		if($this->menuAjouter){
    			$out.='
    			<span 	style="color:'.$this->coulMouseOut.';cursor:pointer;"
    					onmouseover="this.color = \''.$this->coulMouseOver.'\';"
    					onmouseout ="this.color = \''.$this->coulMouseOut.'\';"
    					onclick="clickMenuAjouter();"
    					>
    				['.Translate(1207).']
    			</span>
    			&nbsp;-&nbsp;';
    		}
    		if($this->menuSupprimer){
                    $txtSuppr = $labelManager->translate('bo_suppression_corporate_video', $l, $siteBean->getId());
    			$out.='
    			<span 	style="color:'.$this->coulMouseOut.';cursor:pointer;"
    					onmouseover="this.color = \''.$this->coulMouseOver.'\';"
    					onmouseout ="this.color = \''.$this->coulMouseOut.'\';"
    					onclick="clickMenuSupprimer(\''. $txtSuppr . '\');"
    					>
    				['.Translate(178).']
    			</span>
    			&nbsp;-&nbsp;';
    		}
    		if($this->menuSupprimer || $this->menuAjouter){
    			$out.='
    			<span 	style="color:'.$this->coulMouseOut.';cursor:pointer;"
    					onmouseover="this.color = \''.$this->coulMouseOver.'\';"
    					onmouseout ="this.color = \''.$this->coulMouseOut.'\';"
    					onclick="cache();"
    					>
    				['.Translate(998).']
    			</span>';
    		}
    		else{
    			$out.='
    			<img src="https://'.make_url_site($this->l,'img').'/images_'.$SITE_ID.'/2ai/close-Tr-'.$this->l.'.gif" onclick="cache();" style="cursor:pointer;"/>';
    		}
    		$out.='
    		</div>
    		<div id="divLecteur" style="text-align:center;">
    			'.$this->messageAttente.'
    		</div>
            <input type="hidden" name="lecteurVideo_idVideo"    id="lecteurVideo_idVideo"   value="" />
            <input type="hidden" name="lecteurVideo_idProduit"  id="lecteurVideo_idProduit" value="" />
            <input type="hidden" name="lecteurVideo_langue"     id="lecteurVideo_langue"    value="" />
            <input type="hidden" name="lecteurVideo_typeVideo"  id="lecteurVideo_typeVideo" value="" />
    	</div>
    	<div id="divBloquante_'.$this->idLecteur.'" style="display:none;">
    	</div>';
		return $out;
    }
    /**
	 * Fonction qui retourne le message correspondant au statut de la video
	 * @param int id: id de la video
	 */
    function getLibelleAction($id){
        $libelleAction = '';
        if($id=='no' || $id=='-1' || $id=='') {
            $libelleAction = 'Associer une video';
        }
        else{
            $video = new traitementVideo($id);
            if($video->statut=='1' ){ //&& $video->verif!='0'
                $libelleAction = 'Afficher la video (idVideo:'.$video->id.')';
            }
            elseif($video->statut=='0'){
                $libelleAction = 'Video invalide !!! (idVideo:'.$video->id.')';
            }
            else{
                $libelleAction = 'Video à traiter ou en cours de traitement (idVideo:'.$video->id.')';
            }
        }
        return $libelleAction;
    }
    /**
	 * Fonction qui retourne le onClick correspondant
	 * @param int $idVideo id de la video considérée
	 * @param int $idProduit id du produit concerné (ou de la societe si $typeVideo = 'corporate')
	 * @param string $langue langue de la video
	 * @param boolean $modifier si modifier = true: on ouvre la pop up de choi de la video
	 * @param boolean $thisEventOnly Supprime la propagation de l'evenement click le long du DOM
	 * @param string $typeVideo Type de la video ( 'corporate' ou 'produit' )
     * @param string $extVid Type de la video ( 'corporate' ou 'produit' )
	 */
    function getOnClick($idVideo, $idProduit, $langue, $modifier = false, $thisEventOnly=false, $typeVideo = 'produit', $companyID=null,$companyW=null , $extVid = '') {
        $onclick = '';
        $onclickReturn = '';
        if ($thisEventOnly) {
        	$onclickReturn = 'event.cancelBubble=true;';
        }
        if ($modifier) {
        	if($companyID){
        		$onclick = ' style="cursor:pointer;" onclick="setJsVideoVarArray(\''.$companyID.'\',\''.$companyW.'\');ajouter(\''.$idVideo.'\',\''.$idProduit.'\',\''.$langue.'\',\''.$typeVideo.'\');'.$onclickReturn.'" ';
        	}
        	else{
        		$onclick = ' style="cursor:pointer;" onclick="ajouter(\''.$idVideo.'\',\''.$idProduit.'\',\''.$langue.'\',\''.$typeVideo.'\');'.$onclickReturn.'" ';
        	}
        }
        else{
        	if($companyID){
        		$onclick = ' style="cursor:pointer;" onclick="setJsVideoVarArray(\''.$companyID.'\',\''.$companyW.'\');lectureVideo('.$idVideo.',\''.$idProduit.'\',\''.$langue.'\',\''.$typeVideo.'\');'.$onclickReturn.'" ';
        	}
        	else{
        		$onclick = ' style="cursor:pointer;" onclick="lectureVideo('.$idVideo.',\''.$idProduit.'\',\''.$langue.'\',\''.$typeVideo.'\', \''.$extVid.'\' );'.$onclickReturn.'" ';
        	}

        }
        return $onclick;
    }


    /**
	 * Fonction qui retourne la fonction à utiliser pour modifier, ou afficher la video
	 * @param int idVideo : id de la video considérée
	 * @param int idProduit : id du produit concerné
	 * @param string langue: langue de la video
	 * @param (optionnel) boolean modifier: si modifier = true: on ouvre la pop up de choi de la video
	 */
    function getOnClickSimplement($idVideo, $idProduit, $langue, $modifier = false, $typeVideo = 'produit'){
        $onclick = '';
        if ($modifier){
            $onclick = " ajouter('$idVideo', '$idProduit', '$langue', '$typeVideo'); ";
        }
        else{
            $onclick = " lectureVideo('$idVideo', '$idProduit', '$langue', '$typeVideo'); ";
        }
        return $onclick;
    }
}
?>
