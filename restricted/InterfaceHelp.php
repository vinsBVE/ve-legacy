<?php
$isEditable = isset($_GET['admin']);
$path = '/home/dirind/www/logs/trad/helps/';
if($procedure == 'outsourcer'){
	$file = $path.'outsourcer.html';
}
elseif($procedure == 'translation'){
	$file = $path.'translation.html';
}
if( !is_dir($path) ){
	mkdir($path,0777,true);
}
if( isset($_POST['FCKProcedures']) ) { // If file content is modified
	file_put_contents($file,stripslashes($_POST['FCKProcedures']));
}
else if( !is_file($file) ){
	file_put_contents($file,'new file');
}
// Retrieve the file content based on type of procedure called
$Content = file_get_contents($file);
$dispContent = $Content;
preg_match_all("/<img(.+)(src=\"(http:\/\/(.+)\.(.+)\.(.+)\/images_di\/(.+)|\/images_di\/(.+))\")(.+)\/>/i",$dispContent,$output);/*changes - full and not full path*/
$outputimg = $output[0];
$output2 = preg_replace("/(src=\"(http:\/\/(.+)\.(.+)\.(.+)\/images_di\/|\/images_di\/))/i","src=\"http://img.directindustry.com/images_di/",$outputimg);/*replace image source here*/
$dispContent = str_replace($output[0],$output2,$dispContent);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?=$l?>" xml:lang="<?=$l?>">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>"/>
		<title>Documentation</title>
	<?php
		if($isEditable){
			echo '<script type="text/javascript" src="/restricted/fckeditor/fckeditor.js"></script>';
		}
	?>
		<style type="text/css">
			body {
				font: 12px/normal Arial,Verdana,sans-serif;
				text-align: center;
				background-color: <?php echo $SITE_BGCOLOR ?>;
			}
			#Wrapper, #DivProceduresDisplay {
				overflow: visible;
				margin: 0;
				padding: 0;
				border: none;
				background-color: #FFFFFF;
			}
			#DivProcedures, #DivProceduresDisplay {
				height: 720px;
				margin: 0 auto;
				padding: 10px;
				overflow: scroll;
				border: 1px solid #EAEAEA;
				broder-width: 1px 0 0 1px;
				text-align: left;
			}
			#FCKProcedures {
				display: none;
			}
		</style>
	</head>
	<body>
		<div id="DivProceduresDisplay" style="display:block;">
			<?php	echo $dispContent; ?>
		</div>
<?php if($isEditable) { ?>
		<script type="text/javascript">
			//<![CDATA[
			function editerProcedures() {
				// change the button for validation form
				var valid = document.getElementById('Button');
				valid.value = 'Enregistrer';
				valid.onclick = function() { document.getElementById('ProceduresForm').submit(); }

				// create new FCKeditor
				var div = document.getElementById('DivProcedures');
				var div2 = document.getElementById('DivProceduresDisplay');
				div2.style.display = "none";
				div.style.display = "block";
				var TextArea = new FCKeditor('FCKProcedures', false, '520', 'ToolbarDI', div.innerHTML);
				TextArea.BasePath = '/restricted/fckeditor/';
				var test=TextArea.CreateHtml();
				document.getElementById('Wrapper').innerHTML = TextArea.CreateHtml();
			}
			//]]>
		</script>
		<form method="post" action="/restricted/InterfaceHelp.php?procedure=<?=$procedure?>&admin=1" id="ProceduresForm">
<?php } ?>
			<div id="Wrapper">
				<div id="DivProcedures" style="display:none;">
					<?php echo $Content; ?>
				</div>
			</div>
<?php if($isEditable) { ?>
			<p style="text-align: center">
				<input name="submitButton" type="submit" id="Button" onclick="editerProcedures(); return false;" value="Modifier"/>
			</p>
		</form>
<?php } ?>
	</body>
</html>
