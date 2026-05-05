<?php
$base_url="http://win.".$_REQUEST["SITE_LABEL"].".com/archive/";


$nom_dossier=$_REQUEST["SITE_ID"]."_".$_REQUEST["s"]."/".$_REQUEST["s"].".pdf";
$fichier=$base_url.$nom_dossier;
$dir = "C:\www\archive\\".$_REQUEST["SITE_ID"]."_".$_REQUEST["s"];

if(is_dir($dir)){
	if( fopen($fichier,"r") ){
		header("Content-Type: application/pdf");
		header("Content-Length: ".filesize($nom_dossier) );
		header("Content-Disposition: attachment; filename=".rawurldecode($nom_dossier));
		readfile($nom_dossier);
		die();
		?>
		<script language="javascript">
		//version en popup
		//var pdf_win_dossier_win = window.open('<?php echo $fichier?>','pdf_win_dossier','top=0,left=0,width=900,height=700,location=0,resizable=1');
		window.close();
		</script>
		<?php
	}
	else{
		echo "La société que vous avez choisi n'a pas encore d'archive existante";
	}
}
else{
		echo "La société que vous avez choisi n'a pas encore d'archive existante";
}
?>
