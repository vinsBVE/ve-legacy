<?php
/**
* Toute Pitite classe servant à afficher une div de choix de langue, qui appele un script de traitement ajax dont 
* l'url est fournie au constructeur
* note: pour rendre cette classe plus "générique" il faut sortir la fonction javascript ajaxIt, la renommer (ajaxIt existe 
* déja dans les fiches société) puis envoyer son nom au constructeur. Enfin il faut gerer son appel avec un eval dans le 
* script de la fonction getHead
* note 2: il faut décommenter, au besoin, l'inclusion de /restricted/XmlHttpGen.js dans la fonction getHead()
* note 3: c'est bien une enclume pour enfoncer un petit clou, voir une punaise
*/

class divChoixLangue{
	
	var $idDiv;
	var $ajax;
	var $choixLangues;

	var $SITE_ID = '';
	var $SITE_NAME = '';

	/**
	* Constructeur
	* @param string $urlTraitementAjax : url du script appellé en ajax
	* @param string $idDiv : id de la div pour éviter des doublons
	* @param stringArray $choixLangues : tableau de langues
	*/
	function divChoixLangue($urlTraitementAjax, $idDiv = 'divChoixLangue', $choixLangues = array('En', 'Fr', 'De', 'Es', 'It')){
		
		global $SITE_ID, $SITE_NAME;
		
		$this->idDiv = $idDiv;
		$this->ajax = $urlTraitementAjax;
		$this->choixLangues = $choixLangues;
		$this->SITE_ID = $SITE_ID;
		$this->SITE_NAME = $SITE_NAME;
	}

	/**
	* cette fonction écrit le code html réservée à l'en-tete du document
	*/
	function getHead(){
		?>
		<style>
			#<?=$this->idDiv?> {
				position:absolute;
				border:2px solid #F7F7F7;
				border-right-color: #CACACA;
				border-bottom-color: #CACACA;
				width:<?=(30*count($this->choixLangues))+50?>;
				height:35;
				background-color:#F0F0F0;
				padding:5;
				z-index:20;
			}
		</style>
		<!-- Fichier necessaire à la fonction ajaxIt, décommenter si ce fichier n'est pas déja inséré dans le script utilisé
		<script language="javascript" src="/restricted/XmlHttpGen.js"></script>
		-->
		<script language="javascript">
			function afficheDivChoixLangue(e, idVideo){
				if (!e) e = window.event;
				if (e){
					if (e.pageX || e.pageY){
						mouseX = e.pageX;
						mouseY = e.pageY;
					}
					else if (e.clientX || e.clientY){
						mouseX = e.clientX + document.body.scrollLeft;
						mouseY = e.clientY + document.body.scrollTop;
					}
				}
				document.getElementById('<?=$this->idDiv?>').style.display = '';
				document.getElementById('<?=$this->idDiv?>_idVideo').value = idVideo;
				document.getElementById('<?=$this->idDiv?>').style.top = mouseY;
				document.getElementById('<?=$this->idDiv?>').style.left = mouseX;
			}
			
			function ajaxIt(lg){
				xmlhttp_div = xmlhttp_gen();
				idVideo = document.getElementById('<?=$this->idDiv?>_idVideo').value;
				url = "<?=$this->ajax?>?lg="+lg+"&idVideo="+idVideo;
				xmlhttp_div.open('POST',url,true);
				xmlhttp_div.onreadystatechange=function() {
									if (xmlhttp_div.readyState==4) {
										str = xmlhttp_div.responseText;
										document.getElementById('<?=$this->idDiv?>').style.display = 'none';
										if (str.length==0){
											document.getElementById('flag_'+idVideo).src = "/images_<?=$this->SITE_ID?>/2ai/flag-"+lg+".gif";
										}
										else{
											alert(''+str);
										}
									}
								}
				xmlhttp_div.send(null);
			}
		</script>
		<?
	}

	/**
	* Cette fonction écrit le code html réservé au corps du document
	*/
	function getBody(){
		?>
		<input type="hidden" name="<?=$this->idDiv?>_idVideo" id="<?=$this->idDiv?>_idVideo" value="undefined" />
		<div id="<?=$this->idDiv?>" style="display:none">
			<div style="position:relative; font-size:11px; cursor:pointer; float:right" align='right' onClick="javascript:document.getElementById('<?=$this->idDiv?>').style.display='none'"><u>Annuler</u></div>
			<?
			foreach($this->choixLangues as $lgCourante){
				?>
				<img src="http://<?=make_url_site('En','img')?>/images_<?=$this->SITE_ID?>/2ai/flag-<?=$lgCourante?>.gif" onclick="javascript:ajaxIt('<?=$lgCourante?>')">&nbsp;
				<?
			}
			?>
		</div> 
		<?
	}

	/**
	* cette fonction écrit le code html servant à déclancher l'évenement de changement de langue quand on 
	* clique sur le code fournit en parametre
	* @param string $innerHTML : code html sur lequel rajouter l'évenement
	* @param int $idVideo : id de la video concernée
	*/
	function addEvent($innerHTML, $idVideo){
		?>
		<div onClick="javascript:afficheDivChoixLangue(window.event, '<?=$idVideo?>')" style="cursor:pointer">
			<?=$innerHTML?>
		</div>
		<? 
	}
}
?>
