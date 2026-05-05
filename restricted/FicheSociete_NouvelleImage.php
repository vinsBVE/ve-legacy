<?php
/**
* @theme Fiche Societe
* @theme Chargement d'une nouvelle image
* @param : $type_image : type d'image (produit => photo , logo => logo, partenaire => part, presse => press, salon => salon)
* @param : $prod : nom de l'image
* @param : $s : id de la societe
* @param : $droit : valeur du parametre droit (si pas droit pas de possibilité de donner une url pour la source de l'image)
*/
include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/OutilsDeModification.class.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
if(!hasOneRight($droit)){
	if(!($type_image!= 'salon' || $type_image!= 'part')){
		if( !has_right($s,$w,5) ) {
			header("Location: /");
			die("");
		}
	}
}
//outil de modification pour les opérations en base
$tools = new OutilsDeModification();
//outil de barre d'attente
$waitSearch = new waitSearch(Translate(452,$langue_choisie));
//id dicos
$idDico = ($type_image=='logo') ? (1190) : (412);
if('photo' == $type_image) {
    // Désactivation temporaire de la fonctionnalité dans le cadre du multi-photo.
    die(Translate(2533));
}
else {
    $formUrl = 'FicheSociete_ChangeImage.php';
}
//lien vers la page google comportant le nom de la société
$q = "SELECT Nom FROM Societe WHERE ID=" . (int)$s;
$res = mysql_load_balanced_query($q);
if(list($nom) = mysql_fetch_array($res)){
	$href = "http://images.google.com/images?hl=en&q=%22".urlencode($nom)."%22%2Blogo";
}
else{
	$href = "http://images.google.com/images?hl=en";
}
echo '<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="'.strtolower($l).'" lang="'.strtolower($l).'">
<head>
	<title>'.$SITE_LABEL.'</title>
	'.$waitSearch->getHtmlHead().'
	<script type="text/javascript">
	    //<![CDATA[
		function charge_image(){
			var form = document.forms["change_image"];
			var checkExt= true;
			if( !form.elements["file_image"].value && form.elements["url_img"] && !form.elements["url_img"].value ) return false;
			//vérification de l\'url
			if(form.elements["url_img"] && form.elements["url_img"].value){
				var er = /^[a-zA-Z0-9]+:\/\/.*$/; // test le ://
				if(!er.test(form.elements["url_img"].value)){
					form.elements["url_img"].value = \'http://\'+form.elements["url_img"].value;
				}
				// Vérification de l\'extension de l\'image
				checkExt = checkImageExtension(form.elements["url_img"].value);
			}
			else checkExt = checkImageExtension(document.getElementById("file_image").value);
			if(checkExt){
				'.$waitSearch->afficher(false).'
				form.elements["page_source"].value=1;
				form.submit();
			}
			else alert("'.addslashes(Translate(1546,$l)).'");
		}
		function checkImageExtension(input_value){
			var ret = true;
		    var tmp = input_value.split(".");
			var ext = "";
			ext = tmp[tmp.length - 1];
			if(ext == input_value) ret= false; // Le fichier n\'a pas d\'extension
			ext = ext.toLowerCase();
			// Verification des extensions autorisées
			if( ext != "jpg" && ext != "jpeg" && ext != "gif" && ext != "tif" && ext != "bmp" && ext != "png" ) ret = false;
			return ret;
		}
		//]]>
	</script>
	<script type="text/javascript" src="/scripts/win_utils.js"></script>
	<link rel="stylesheet" href="FicheSociete_Style.css" type="text/css"/>
  <script src="../lib/jquery/jquery.min.js" type="text/javascript"></script>
  <script src="../lib/jquery/plugins/shiny/js/jquery.shinyform.js" type="text/javascript"></script>
  <link href="../lib/jquery/plugins/shiny/css/shinyform.css" rel="stylesheet" type="text/css"/>
  <script type="text/javascript">
    $(document).ready(function() {
      $("input:file").shinyform({
          txtNameFile : "",
          txtButtonFile : "'.Translate(416).'"
      });
    });
   </script>
</head>
<body class="bodyPopup" style="text-align:center;padding:16px;" onunload="hideWaitSearch();">
	'.$waitSearch->getHtmlBody().'
		<form id="imageForm" name="change_image" action="'.$formUrl.'" method="post" enctype="multipart/form-data" onSubmit="return checkImageExtension();">
			<span style="font-weight: bold; color: #999999;">'.Translate(719,$langue_choisie).'</span><br/><br/>
      <div style="margin : 0 auto;width : 281px;">
			<input type="file" id="file_image" style="padding-left : 160px;" name="file_image" size="130" onKeyPress="if(event.keycode==13){charge_image();}"/>
      </div>
			<br/><br/>
			'.Translate($idDico,$langue_choisie).'<br/><br/>';
if($droit!=''){
	echo Translate(2565).'
                <br/>
                <input type="text" name="url_img" value="" size="50"/><br/><br/>';
	if($type_image=='logo'){
		echo '
                <span class="lien" onClick="window.open(\''.$href.'\',\'google\',\'width=800 height=600 toolbars=no,scrollbars=yes\');">
				Recherche sur Google
			</span><br/><br/>
		';
	}
}
echo '
			<input type="button" value="'.Translate(436,$langue_choisie).'" onClick="charge_image();"/>
			<input type="hidden" name="page_source" value=""/>
			<input type="hidden" name="type_image" value="'.$type_image.'"/>
			<input type="hidden" name="prod" value="'.$prod.'"/>
			<input type="hidden" name="s" value="'.$s.'"/>
			<input type="hidden" name="w" value="'.$w.'"/>
			<input type="hidden" name="droit" value="'.$droit.'"/>
			<input type="hidden" name="profil" value="'.$profil.'"/>
		</form>
	'.$waitSearch->cacher().'
</body>
</html>';
