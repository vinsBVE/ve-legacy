<?php
/*
 * Dump le contenu d'un fichier de cache
 *
 */

class SimpleVarDump {
	private $myVar;
	private $myDump;
	private $lineBreak;
	private $indent;

	function __construct( $var, $indent=0, $lineBreak= "<br />\n" ) {
		$this->myVar= $var;
		$this->lineBreak= $lineBreak;
		$this->indent= $indent;
		$this->myDump= array();
	}

	private function load(){
		$type= gettype( $this->myVar );
		switch( $type ){
			case 'object':
				// On récupère la classe
				$classe= get_class($this->myVar);
				// On initialise un ID pour show/hide le div
				$id= $classe.rand(1,10000);
				$this->AddDump( $this->ControlLabel("Objet '$classe'", $id), 'blue');
				$this->startSubDump( $id, $this->indent == 0 );
				// On récupère les attributs :
				$liste_attr= get_object_vars( $this->myVar );
				foreach( $liste_attr as $nomAttr => $curAttr ) {
					$attrDump= new SimpleVarDump( $curAttr, $this->indent +1, $this->lineBreak );
					$this->AddDump( '* ['.$nomAttr.'] : '.$attrDump->dump(), false, false, true );
				}
				$this->endSubDump();
				break;

			case 'array' :
				$id= 'array'.rand(1,10000);
				$this->AddDump( $this->ControlLabel("Array (".count($this->myVar).")", $id), 'green');
				$this->startSubDump( $id );
				foreach( $this->myVar as $key => $val ) {
					$attrDump= new SimpleVarDump( $val, $this->indent +1, $this->lineBreak );
					$this->AddDump( '- ['.$key.'] => '.$attrDump->dump(), false, false, true );
				}
				$this->endSubDump();
				break;

			case 'string' :
				$this->AddDump( '('.$type.' '.mb_strlen($this->myVar, PROJECT_CHARSET).') '.$this->myVar, 'purple', true );
				break;

			case 'boolean' :
				$this->AddDump( '('.$type.') '.($this->myVar?'True':'False') );
				break;

			case 'NULL' :
				$this->AddDump( '<em>null</em>', 'grey' );
				break;

			case 'integer' :
				$this->AddDump( '('.$type.') : '.$this->myVar, 'red' );
				break;

			default :
				$this->AddDump( '('.$type.') '.$this->myVar );
				break;

		}
	}

	private function AddDump( $dump, $color=false, $altDecode=false, $noTreatment=false ) {

		if( empty( $dump ) ) return '';

		if( $noTreatment ){
			$this->myDump[]= array( $dump, false );
			return;
		}

		$line= '<span';
		if( $color != false )
			$line.= ' style="color:'.$color.'"';
		if( $altDecode )
			$line.= ' title="'.urldecode($dump).'"';
		$line.= '>'.$dump.'</span>';

		$this->myDump[]= array( $line, true );
	}

	public function dump(){
		$this->load();
		if( !is_array( $this->myDump ) || count( $this->myDump ) == 0 )
			return "** Erreur (ceci n'est pas le contenu du fichier) **";

		foreach( $this->myDump as $line ){
			$return.= $line[0];
			if( $line[1] !== false ) $return.= $this->lineBreak;
		}

		return $return;
	}

	public function startSubDump( $id, $display=false ){
		$this->myDump[]= array( '<div id="'.$id.'" style="display:'.($display?'block':'none').'; border:dashed 1px black; margin:5px; padding:10px; width:95%; ">'."\n", false );
	}

	public function endSubDump(){
		$this->myDump[]= array( '</div>'."\n", false );
	}

	private function controlLabel( $label, $id ){
		return '<span style="text-decoration:overline underline" onClick="openCloseDiv(\''.$id.'\')">'.$label.'</span>';
	}
};



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head>
<title>Visionneuse de fichier de cache</title>
<style type="text/css">
<!--
 #selectCacheDiv{ border:black solid 1px; width:800px; height:300px; margin:50px auto; text-align:left; }
 #selectCacheDiv li { width:100%; margin:5px; }
 #selectCacheDiv li p { width:400px; display:inline; }
-->
</style>
<script type="text/javascript">
	function openCloseDiv( idDiv ){
		var myDiv= document.getElementById( idDiv );
		if( myDiv.style.display == 'none' ) myDiv.style.display= 'block';
		else myDiv.style.display= 'none';
	}
</script>
</head>
<body>
<h2 style="margin:auto; text-align:center">Visionneuse de fichier de cache</h2>
<div style="text-align:center;margin:auto">
<form action="<?=$_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
<div id="selectCacheDiv">
	<h3 style="text-align:center">Recherche du fichier de cache</h3>
	<div style="width:250px; height:150px; float:left; padding-left:30px">
		<p> Chemin direct : </p>
		<p> Uploader un fichier : </p>
		<p> Chercher un fichier sur le serveur : </p>
	</div>
	<div style="float:left; width:500px; height:150px; margin-left:15px; margin-bottom:10px;">
		<p><input type="text" size="65" name="cachefile" value="<?=$cachefile;?>" /></p>
		<p><input name="cacheupload" type="file" /></p>
		<p><!--
			<select name="find_id">
				<option>www</option>
				<option>delphine</option>
				<option>guillaume</option>
				<?
					//for( $i='a'; $i <= 'l'; $i++ ) echo '<option>dev'.$i.'</option>';
				?>
			</select>
			<select name="find_name">
				<option>di</option>
				<option>ne</option>
				<option>ae</option>
				<option>me</option>
			</select>
			<select name="find_langue">
				<option>Fr</option>
				<option>En</option>
				<option>Es</option>
				<option>De</option>
				<option>It</option>
			</select>-->
		</p>
		<p>Type de Dump :<input type="radio" name="dumpType" value="simple" checked="checked" /> Depliable&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						 <input type="radio" name="dumpType" value="vardump" /> var_dump
		</p>
	</div>
	<div style="clear:both; text-align:center; margin-bottom:10px;">
	 <input style="text-align:center" type="submit" value="Afficher le fichier de cache" />
	</div>
</div>
</form>
<h3>Affichage du contenu du fichier</h3>
<div style="overflow:auto;width:90%;height:600px;border:solid black 1px;text-align:left; margin:auto; padding:25px">
<?php
	if( !empty( $_FILES['cacheupload']['tmp_name'] ) && file_exists( $_FILES['cacheupload']['tmp_name']) )
		$cachefile= $_FILES['cacheupload']['tmp_name'];


	if( !empty( $cachefile ) )
	{
			$cache_element = file_get_contents($cachefile);
			$lastModified= date( "d/m/Y à G:i:s", filemtime($cachefile));
			$objNew = unserialize($cache_element);
			echo '<h3 style="margin:auto;text-align:center">Fichier : '.$cachefile;
			echo ' <em>(modifié le '.$lastModified.')</em>'.'</h3>';
			echo '<hr width="80%">';

			if( $dumpType != 'vardump' ){
				$myDump= new SimpleVarDump( $objNew );
				echo $myDump->dump();
			}
			else{
				var_dump( $objNew );
			}

	}

?>
</div>
</div>
</body>
</html>
