<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/" . $SITE_NAME . "/restricted/Degrade.func.php");

// On force le typage en entier afin de se prémunir des injections sql.
// Ex. ?s=126391'||(SELECT 0x7a58466d FROM DUAL WHERE 8269=8269 AND SLEEP(5))||'
$s = (int)$s;

$textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
$companyService = Application::getIocComponent('CompanyService');
$user = Application::getCookieValue('VE_USER');
$user = $textCleaningHelper->ucFirst($user);
$authDiv = '';
ob_start();
if( !has_right($s,$w,9999) ) {
    header("Location: /");
    die("");
}
$authDiv = ob_get_clean();
$page_id = "PDFList";

include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.func.php");
//préparation du blocage (ou non) de certains menus
$statutCom = getIdStatut($s);
$isDowngraded = $companyService->isDowngraded((int) $statutCom);
if ($isDowngraded && BackOffice::isClient()) {
    header("Location: /");
    die("");
}
$bloqueAdminPress = false;
$w2ai = makeW2aiSoc($w);    //on forme le mot de passe semi-magique
$interne = ( $w===$w2ai );   //si le mot de passe fourni est magique: on est en interne (stag, comm ou droit on)
if( isStatutAbonneBranding($statutCom) || ( isStatutEssaiDefinitif($statutCom) && !$interne) ){
    $bloqueAdminPress = true;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<title><?=$SITE_LABEL?> - <?=Translate(758)?></title>
<?php
$__GLOB__->getCSM()->registerCssFile('/restricted/css/reset.css');
$__GLOB__->getCSM()->registerCssFile('/restricted/css/global.tpl.css');
$__GLOB__->getCSM()->registerCssFile('/restricted/css/'.$SITE_ID.'.tpl.css');
?>
<link href="/lib/jquery/plugins/fancybox/jquery.fancybox.css" rel="stylesheet" type="text/css" />

<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js"></script>
<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/jquery.corner.js"></script>
<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/fancybox/jquery.fancybox.js"></script>
<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/jquery.jeditable.js"></script>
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
        locate = "/statsco-backoffice/views/level1.xhtml?s=<?=($s)?($s):($id);?>&w=<?=($w=='presslink')?($w2ai):($w);?><?=(isset($droit)&&($droit!=""))?"&droit=".$droit:""?>";
    } else {
        locate = "/restricted/"+new_page+".php?s=<?=($s)?($s):($id);?>&w=<?=($w=='presslink')?($w2ai):($w);?><?=(isset($droit)&&($droit!=""))?"&droit=".$droit:""?>";
    }

    document.location = locate;
}

$(document).ready(function() {
    $('.logo_client').corner("bottom 5px");
});

function receiveMessage(event)
{
  // Event recu du backoffice light pour afficher les pdf(/ve_ng/backoffice/views/scripts/catalog/list.phtml).
  if(event.data.event_id && event.data.event_id == "fancybox") {
      if(event.data.results) {
        $.fancybox(event.data.results, {
          'autoScale'     : true,
          'autoDimensions': true,
          'type'          : 'image'
        });
      }
  }

  // Event recu du backoffice light pour le scroll.
  if(event.data === 'scroll'){
    window.scroll(0,0);
    return;
  }

  // Event recu du backoffice light pour definir la taille de l'iframe.
  if(event.data.height){
    document.getElementById('iframe_main').height = (event.data.height) + "px";
  }
  // Event recu du backoffice light pour definir la taille de l'iframe.
  if(event.data.width){
    document.getElementById('iframe_main').width = (event.data.width) + "px";
  }
}

// Reception de message(window.postMessage).
window.addEventListener("message", receiveMessage, false);

function AdjustIframeHeight(i) {
    i = i + 100;
    document.getElementById("iframe_main").style.height = parseInt(i) + "px";
}
</script>
</head>
<body style="height: 100%">
    <div id="general" class="pdfList">
    <?php
        include_once("/home/dirind/www/".$SITE_NAME."/restricted/BackOffice/template/header.php");
        echo $authDiv;
    ?>
        <div id="mainWrapper">
            <div class="iframePdfList">
                <iframe name="iframe_main" id="iframe_main" frameBorder="0" style="border: none;" width="100%" src="<?= LibUrl::getUrlToVeNg('backoffice-light','catalog','index',array('s' => $s, 'w' => $w, 've_user' => $user))?>"></iframe>
            </div>
        </div>
    <?php
        include_once("/home/dirind/www/".$SITE_NAME."/restricted/BackOffice/template/footer.php");
    ?>
        </div>
</body>
</html>
