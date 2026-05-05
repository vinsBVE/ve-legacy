<?php
global $__GLOB__;
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/helpZone/helpZoneAffichage.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/DeriveImages.class.php");
//Ranges
if(!isset($submit)){
    $fileSave = "/home/dirind/www/".$__GLOB__->SITE_NAME()."/private/DeriveImages.ranges.php";
    if(!file_exists($fileSave)){
        $ranges = array(
            'logo-p'    =>array('min'=>3000,   'max'=>11000,    'dmi'=>10,  'dma'=>240),
            'logo-pp'   =>array('min'=>800,   'max'=>2700,     'dmi'=>5,  'dma'=>120)
        );
    }else{
        $f_ressource = fopen ($fileSave, "r");
        $contents = fread ($f_ressource, filesize ($fileSave));
        $ranges = unserialize($contents);
    }
}else{
	$ranges = array(
                'logo-p'    =>array('min'=>$logo_p_min,     'max'=>$logo_p_max,     'dmi'=>$logo_p_dim_min,   'dma'=>$logo_p_dim_max),
                'logo-pp'   =>array('min'=>$logo_pp_min,    'max'=>$logo_pp_max,    'dmi'=>$logo_pp_dim_min,  'dma'=>$logo_pp_dim_max)
            );
}


$tabSurfaceHTML="";
$tabTailleHTML="";
foreach($ranges as $taille=>$surfaces){
	$taille = str_replace('-', '_', $taille);
    if($taille!='pub' and $taille!='vignette'){
        $tabSurfaceHTML.="  <tr>
                                <td>".$taille."</td>
                                <td style='background-color:#EFEFEF;'><input type='text' size='7' name='".$taille."_min' id='".$taille."_min' value='".$surfaces['min']."' onkeyup=\"isNumeric(this, '#EFEFEF');\" /> px²</td>
                                <td style='background-color:#EFEFEF;'><input type='text' size='7' name='".$taille."_max' id='".$taille."_max' value='".$surfaces['max']."' onkeyup=\"isNumeric(this, '#EFEFEF');\" /> px²</td>
                                <td style='background-color:#E4F3CE;'><input type='text' size='7' name='".$taille."_dim_min' id='".$taille."_dim_min' value='".$surfaces['dmi']."' onkeyup=\"isNumeric(this, '#E4F3CE');\" /> px</td>
                                <td style='background-color:#E4F3CE;'><input type='text' size='7' name='".$taille."_dim_max' id='".$taille."_dim_max' value='".$surfaces['dma']."' onkeyup=\"isNumeric(this, '#E4F3CE');\" /> px</td>
                            </tr>";
    }else{
    	$tabTailleHTML.="   <tr>
                                <td>".$taille."</td>
                                <td style='background-color:#EFEFEF;'></td>
                                <td style='background-color:#EFEFEF;'></td>
                                <td style='background-color:#E4F3CE;'><input type='text' size='7' name='".$taille."_h' id='".$taille."_h' value='".$surfaces['h']."' onkeyup=\"isNumeric(this, '#EFEFEF');\" /> px</td>
                                <td style='background-color:#E4F3CE;'><input type='text' size='7' name='".$taille."_w' id='".$taille."_w' value='".$surfaces['w']."' onkeyup=\"isNumeric(this, '#EFEFEF');\" /> px</td>
                            </tr>";
    }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
    <head>
    	<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
        <title>Vérification des images</title>
    	<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js" ></script>
        <script language="javascript" type="text/javascript" src="/lib/jquery/plugins/facebox/jquery.facebox.js"></script>
        <link href="/lib/jquery/plugins/facebox/facebox.css" media="screen" rel="stylesheet" type="text/css" />
        <style type="text/css">
            html{
                font-family:Arial;
            }
            .barre{
            	width:300px;
                border:1px solid #000000;
            }
            .barre div{
            	background-color: #000000;
                width:0px;
            }
            #preview{

                position:absolute;
                top:40%;
            	display:none;
                border:5px solid red;
            }
            .close_image{
        			display:none;
        		}
        </style>

<?php if(!isset($submit)){ ?>
        <script type="text/javascript">
			//<![CDATA[
            function isNumeric(_input, _color){
                var _validateur = document.getElementById('validateur');
                var _value = _input.value;
                var _regex = new RegExp(/[^0-9]/);
                while(_regex.test(_value)){
                	_value = _value.replace(/[^0-9]/, '');
                }
                _input.value = _value;
                if(_value.length==0){
                	_input.parentNode.style.backgroundColor='red';
                }else{
                    _input.parentNode.style.backgroundColor=_color;
                }
            }

            function validate(){
                var _valid = true;
                var _input_s = new Array('logo_p','logo_pp');
                for(var i=0; i<_input_s.length; i++){
                    _valid = _valid && (document.getElementById(_input_s[i]+'_min').value.length > 0);
                    _valid = _valid && (document.getElementById(_input_s[i]+'_max').value.length > 0);
                }
                return _valid;
            }
			//]]>
        </script>
<?php }
    //Ajout du javascript pour afficher l'aide
    echo(jsAide());
?>
    </head>
    <body style="text-align:center;">
    	<?php
    	if(isset($submit))
    	{
		// affichage du bouton activer / désactiver l'aide
		echo helpZoneAffichage::getHtmlBoutonsOnOff();
    	}
		?>
       <script type="text/javascript">

            if (window.innerWidth)  _width = window.innerWidth;
            else                    _width = document.body.clientWidth;
            if (window.innerHeight) _height = window.innerHeight;
            else                    _height = document.body.clientHeight;

        </script>
<?php if(!isset($submit)){ ?>
        <form action="#" method="post">
            <table border="0" cellspacing="0"  cellpadding="10" style="margin-top:25px;margin-left:auto;margin-right:auto;">
                <colgroup>
                    <col style="background-color:#A1CFE7;" />
                    <col />
                    <col />
                    <col />
                    <col />
                </colgroup>
                <tr>
                    <td style="background-color:#4AA3D1;"><strong>Type</strong></td>
                    <td style="background-color:#DDD;"><strong>Surface Mini</strong></td>
                    <td style="background-color:#DDD;"><strong>Surface Maxi</strong></td>
                    <td style="background-color:#CDE4A4;"><strong>Hauteur ou Largeur Mini</strong></td>
                    <td style="background-color:#CDE4A4;"><strong>Hauteur ou Largeur Maxi</strong></td>
                </tr>
                <?php echo $tabSurfaceHTML; ?>
                <tr style="background-color:#DDD;">
                    <td style="background-color:#4AA3D1;"><strong>Type</strong></td>
                    <td style="background-color:#DDD;" colspan="2">&nbsp;</td>
                    <td style="background-color:#CDE4A4;"><strong>Hauteur</strong></td>
                    <td style="background-color:#CDE4A4;"><strong>Largeur</strong></td>
                </tr>
                <?php echo $tabTailleHTML; ?>
                <tr>
                	<td colspan="5" style="background-color:#FFFFFF;">&nbsp;</td>
                </tr>
                <tr>
                	<td style="background-color:#DDD;" colspan="5">
                		<strong>Pourcentage d'erreur pour la vérification du ratio</strong> (produit)&nbsp;:&nbsp;&nbsp;
                		<input type="text" name="ratio" value="7" size="2"/>&nbsp;%
                	</td>
                </tr>
                <tr>
                	<td colspan="5" style="background-color:#FFFFFF;">&nbsp;</td>
                </tr>
                <tr>
                	<td colspan="5" style="background-color:#FFFFFF;">
                		<input style="width:40px;" type="submit" name="submit" value="Go"  onclick="return validate();"/>
                	</td>
                </tr>
            </table>

        </form>
<?php
    }else{
        $DeriveImages = new DeriveImages($ranges,$ratio);
    }
	//Fermeture du script de la zone d'aide
	echo(initAide(false));
?>

    </body></html>
