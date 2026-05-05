<?php
    include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/restricted_auth.fun.php";
    include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/waitSearch.class.php";
    include_once "/home/dirind/www/" . $SITE_NAME . "/private/salon/libSalon.class.php";
    include_once "/home/dirind/www/" . $SITE_NAME . "/const/salon.const.php";
    include_once "/home/dirind/www/" . $SITE_NAME . "/scripts/utils.fun.php";

    // On force le typage en entier afin de se prémunir des injections sql.
    // Ex. ?s=126391'||(SELECT 0x7a58466d FROM DUAL WHERE 8269=8269 AND SLEEP(5))||'
    $s = (int)$s;

    ob_start();
	//VERIFICATION DES DROITS
    $authDiv = '';
    if (!has_right($s, $w, 9999, $authDiv)) {
        header("Location: /");
        die("");
    }
    $authDiv = ob_get_clean();

    // FLUSH DU CACHE DE LA SOCIETE
    $openStand = FALSE;
    if( isset($makeCache) ) { //post ou get
        if ($makeCache!='cacheOnly') {
            $openStand = TRUE;
        }

    	// Demande de flush des varnish.
    	updateForceFlushFlag($s, $SITE_ID);
    }

    //INITIALISATIONS
    $page_id = 'ExhibitionList';
    include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete.inc.php";
    include_once "/home/dirind/www/" . $SITE_NAME . "/private/statutcom.func.php";
    //préparation du blocage (ou non) de certains menus
    $statutCom = getIdStatut($s);
    $bloqueAdminPress = FALSE;
    $w2ai = makeW2aiSoc($w);	//on forme le mot de passe semi-magique
    $interne = ( $w==$w2ai );	//si le mot de passe fourni est magique: on est en interne (stag, comm ou droit on)
    if (isStatutAbonneBranding($statutCom) || ( isStatutEssaiDefinitif($statutCom) && !$interne)) {
        $bloqueAdminPress = TRUE;
    }

    //divers
    $NoteDebug->Affiche = isset($_GET['AFFICH_REPORT']) || $CONTEXT=="DEV";
    $profilLog = isVeUser($w, TRUE);
    $waitSearch = new waitSearch();

    // On calcule le lien vers le stand public onglet salon pour l'ouvrir sur le bouton enregistrer
    $objUrlTMP=$__GLOB__->createObject("UrlTool", 'UrlTool', array(FALSE));

    $argsSalon= array();
    $argsSalon['s']= $s;
    $argsSalon['NomSociete'] = $fs->societe["Nom"];
    $argsSalon['MEA']= TRUE;
    $urlStandSalon = $objUrlTMP->getFullUrl("standListOtherExhibition", $argsSalon);
    //construction de la classe outil
    $libSalon = new LibSalon();
    $ListePays = '(' . SALON_ZONEGEO_PAR_DEFAUT . ')';
    //Récupère la liste des salons à afficher
    $orderBy = trim( str_replace( '_', ' ', $_GET['orderBy']) );
    $listeSalonDeLaSociete = $libSalon->getListeOnlineSalon(FALSE, $ListePays, $orderBy, $s);
    //Récupère la liste des participations
    $listeParticipation = $libSalon->getSalonParticipation($s);
    $totalList = count($listeSalonDeLaSociete);
    $height = 50 * $totalList;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<title><?=$SITE_LABEL.' - '.Translate(1348)?></title>
<link href="/restricted/css/reset.css" rel="stylesheet" type="text/css" />
<?php
    $__GLOB__->getCSM()->registerCssFile('/restricted/css/global.tpl.css');
    $__GLOB__->getCSM()->registerCssFile('/restricted/css/'.$SITE_ID.'.tpl.css');
?>
<link href="/scripts/scrollbar.css.php" rel="stylesheet" type="text/css"/>
<link href="/restricted/ExhibitionList.css" rel="stylesheet" type="text/css"/>
<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js"></script>
<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/jquery.corner.js"></script>
<?php
    echo $waitSearch->getHtmlHead();
    echo $NoteDebug->CalqueHead();
    $__GLOB__->getCSM()->registerCssFile('/restricted/css/'.$SITE_ID.'.tpl.css');
?>
    <script type="text/javascript" src="/scripts/win_utils.js"></script>
    <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
    <script type="text/javascript" src="/restricted/ExhibitionList.js"></script>
    <script type="text/javascript" src="/restricted/FicheSociete.js"></script>
<?php
    $__GLOB__->getCSM()->registerHeadVar('s', $s);
    $__GLOB__->getCSM()->registerHeadVar('w',  '"'.$w.'"', FALSE);
    echo $__GLOB__->getCSM()->renderHeadVars();
?>

<?php include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.js.php"); ?>
<script language="javascript">
  function EnregistreInfo (champ, valeur){
	  pathname = '/';
	  myDomain = location.hostname;
	  if( myDomain )
		  myDomain = "." + myDomain.replace(/(www|di.|ne.|admin)\./,"");
	  var largeExpDate = new Date();
	  largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
	  SetCookie(champ,valeur,largeExpDate,pathname,myDomain);
  }

  function SetCookie (name, value){
	  var argv = SetCookie.arguments;
	  var argc = SetCookie.arguments.length;
	  var expires = (argc > 2) ? argv[2] : null;
	  var path = (argc > 3) ? argv[3] : null;
	  var domain = (argc > 4) ? argv[4] : null;
	  var secure = (argc > 5) ? argv[5] : false;
	  document.cookie = name + "=" + escape (value) + ((expires == null) ? "": ("; expires=" + expires.toGMTString())) + ((path == null) ? "" : (";path=" + path)) + ((domain == null) ? "" : ("; domain=" + domain)) + ((secure == true) ? "; secure" : "");
  }

  function ChangeLanguage(lang){
	  EnregistreInfo("l",lang);
	  window.document.location.reload();
  }

  function go_to_page_blank(new_page){
	  document.location="/restricted/"+new_page+".php?s=<?=($s)?($s):($id);?>&w=<?=($w=='presslink')?($w2ai):($w);?><?=(isset($droit)&&($droit!=""))?"&droit=".$droit:""?>";
  }

  function open_societe(s){
	  var societe_win = window.open("/?f=1&s="+s+"&l='.$l.'", "societe");
	  societe_win.focus();
  }

  function go_to_page(new_page){
        if (new_page == 'RequestList') {
            locate = ":8080/statsco-backoffice/views/level1.xhtml?s=<?=($s)?($s):($id);?>&w=<?=($w=='presslink')?($w2ai):($w);?><?=(isset($droit)&&($droit!=""))?"&droit=".$droit:""?>";
        } else {
            locate = "/restricted/"+new_page+".php?s=<?=($s)?($s):($id);?>&w=<?=($w=='presslink')?($w2ai):($w);?><?=(isset($droit)&&($droit!=""))?"&droit=".$droit:""?>";
        }
        document.location = locate;
	}
  function popup_degrade(){
	    var win_degrade = window.open('/restricted/popup_degrade.php?statutcom=<?=$fs->societe["StatutCom"]?>&s=<?=$s?>&nomsoc=<?=(rawurlencode($fs->societe["Nom"]))?>', 'popup', 'menubar=no, status=no, scrollbars=no, resizable=yes,'+centered_param(900,400));
	    win_degrade.focus();
  }
  $(document).ready(function() {
	  var mainWrapperMinHeight = $(window).height() - ( $("#headerWrapper").outerHeight() + $("#footerWrapper").outerHeight() +60)
	  $("#mainWrapper").css({"min-height": mainWrapperMinHeight+"px"});
	  $('.logo_client').corner("bottom 5px");
	});
</script>
</head>

<body>
	<div id="general" class="exhibitionList">
    <?php
        include_once("/home/dirind/www/".$SITE_NAME."/restricted/BackOffice/template/header.php");
    	echo $authDiv;
    ?>
    	<div id="mainWrapper">
    		<div class="contentWrapper">
                <form name="listSalonParticipation" id="listSalonParticipation" method="post" action="">
                	<div id="titreListe"><?=Translate(1598)?></div>
                	<?php if(!Permissions::getPermission('CAN_ADD_EXHIBITION', $fs->societe['StatutCom']) and !isVeUser($w)):?>
                	<button style="vertical-align: middle; line-height: 20px; height: 25px; width: 250px;" onclick="popup_degrade();return false;" >
                	<?php else:?>
                	<button style="vertical-align: middle; line-height: 20px; height: 25px; width: 250px;" onclick="ajouteParticipationSalon(<?=$s?>,'<?=$w?>', '<?=$droit?>');return false;" >
                	<?php endif;?>
                		<img src="<?='https://'.make_url_site($l, 'img').'/images_'.$SITE_ID?>/2ai/contact/plus.png" alt="" style="vertical-align: middle;"/>
                		<?=Translate(1599)?>
            		</button>
            		<div id="listeSalonParticipationDiv">
            			<?= $libSalon->getHtmlSalonParticipationDiv($s, $w, $_GET['orderBy'], $droit)?>
            			<?php if($totalList):?>
            			<div id="listeSalonParticipationContainer" style="height:<?=$height?>px;overflow:hidden;">
            				<?=$libSalon->getHtmlTableParticipationAuxSalons($listeSalonDeLaSociete, $listeParticipation)?>
            			</div>
            			<?php endif;?>
            		</div>
            	</form>

            	<?php if($totalList):?>
                	<form id="reloadAndShowStand" action="" method="post">
                		<input type="hidden" id="s" name="s" value="<?=$s?>"/>
                		<input type="hidden" id="w" name="w" value="<?=$w?>"/>
                		<input type="hidden" name="droit" id="droit" value="<?=$droit?>"/>
                		<input type="hidden" name="makeCache" id="makeCache" value="1"/>
                		<button style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; width: 200px;"
                				onclick="reloadAndShowStand('<?=$urlStandSalon?>'); return false;">
                			<img src="<?='https://'.make_url_site($l, 'img').'/images_'.$SITE_ID?>/2ai/contact/ok.png" alt="" style="vertical-align: middle;"/>
                			<span style="vertical-align: middle;"><?= Translate(436,$l)?></span>
                		</button>
                	</form>
                <?php endif;?>
            </div>
    	</div>
    <?php
        include_once("/home/dirind/www/".$SITE_NAME."/restricted/BackOffice/template/footer.php");
    ?>
    </div>
<?php if (TRUE === $openStand) :?>
<script type="text/javascript">win = window.open('<?=$urlStandSalon?>','stand');</script>
<?php endif;?>
</body>
</html>
