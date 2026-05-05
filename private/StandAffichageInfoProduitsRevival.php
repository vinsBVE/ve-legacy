<?php
/**
 * @theme : Affichage des variables de TraitementInfoProduitsRevival
 *
 */
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/KWRef.fun.php");
$objUrlTool = new UrlTool();
$scriptToggle = "
    <script type=\"text/javascript\" language=\"javascript\">
        function toggleProduct(idProd, show){
        	var _big    = document.getElementById('div_visuel_'+idProd+'_big');
            var _little = document.getElementById('div_visuel_'+idProd+'_little');
            if(show=='little'){
                _big.style.display='none';
                _little.style.display='block';
            }else{
                _big.style.display='block';
                _little.style.display='none';
            }
        }
    </script>
";
$html.= $scriptToggle;
flush();
$html.= $entete;
flush();
$html.= $onglets;
flush();
$html.= "<br>\n";
$footer = "<font color='#808080'>".Translate( 1083 , $l).'<br />';
$footer_links=array();
foreach($objSociete->footerLinks as $id=>$link){
	if(!empty($link)){
        $footer_links[$id]=$link;
	}
}
//Les liens a ajouter si - de 7
if(count($footer_links)<7){
    $liens_supplementaires = array(
		'di'=>array(61279,65027,60997,71759,63449,60974,68806),
    	'ne'=>array(16489,16682,16491,2792,11726,19864,1856),
    	'me'=>array(1,2,3,4,5,6,7),
    	'ae'=>array(7,1,1070,542,2575,786,238)
    );
    //Récupération des libélés kwref
    $kwref_res = getKWRef($liens_supplementaires[$SITE_ID], $l);
    foreach($liens_supplementaires[$SITE_ID] as $id){
    	if(count($footer_links)<7){
    		$kwref_traite=traitement_url(traitement_motcle($kwref_res[$id][$l.'Sing'],$l));
			if(!isset($footer_links[$kwref_traite])){
	    		$link_param = array(
					'href'=>'https://'.make_url_site($l,"www").$objUrlTool->get('recherche_kwref', array("MotCle"=>$kwref_traite), $l),
					'style'=>'color:#808080; font-size:10px;',
					'name'=>$kwref_res[$id][$l.'Sing'],
					'title'=>$kwref_res[$id]['Description']
				);
	    		$footer_links[$kwref_traite]= makeLink($link_param, ucfirst($kwref_traite));
			}
    	}
    }
}
$footer .= '| '.implode(' | ', $footer_links).' |<br /><br />'.Translate( 187 , $l).'</font>';
$html.= $footer;
?>
