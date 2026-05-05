<?php
/**
 * use all scripts in /private/PDFProcess/retreatment/
 * Goal of this script :
 *     - convert a PDF into a JPG encapsuled in a PDF file.
 * This script is used for PDF in error when rendering JPG is empty or corrupt.
 */
error_reporting(0xFFFF ^ E_STRICT);
$sourceID = Application::getRequestParameterValue('sourceID');
if(!isset($sourceID) || !is_numeric($sourceID)) {
	exit('<center>Aucun ou mauvais ID PDF.<br/><input type="button" onclick="window.opener = self; self.close();" value="Fermer la fenetre" />');
}
$sourceID  = (int)$sourceID;
$density   = 100;
$overwrite = false;

if(Application::getContext() !== 'DEV') {
	$url = new UrlTool(false, '', false);
	$url = $url->getFullRequestUrl();
	if(!preg_match('#^http://worker\.[a-z]+\.com#', $url)) {
        header('Location: http://worker.'.strtolower(Application::getSiteLabel()).'.com/private/PDFProcess/retreatment.php?sourceID='.$sourceID);
		exit();
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<title>Convertisseur PDF "Standard" - PDF 100% image</title>
		<style type="text/css">
		.label {
			text-align: right;
			padding-right: 10px;
		}
		iframe {
			border: 1px solid gray;
			width: 100%;
		}
		</style>
		<script type="text/javascript" src="/lib/jquery/jquery.js"></script>
		<script type="text/javascript" src="/private/PDFProcess/retreatment/retreatment.js"></script>
	</head>
	<body>
		<center>
<?php if (Application::getContext() === 'DEV'):?>
	<h2>Attention m&ecirc;me en environnement de d&eacute;veloppement vous travaillez sur les vrai PDF.</h2>
<?php endif;?>
			<form action="/private/PDFProcess/retreatment/PDFRetreatment_process.php?sourceID=<?= $sourceID ?>" method="post" onsubmit="$('#PDFCopy').removeAttr('disabled'); return true;">
				<table>
					<tr><th colspan="2">Retraiter le PDF <?php echo $sourceID?></th></tr>
					<tr>
						<td class="label"><label for="density">R&eacute;solution:</label></td>
						<td><input name="density" type="text" value="<?= $density ?>" onchange="checkDPI(this);" /> dpi</td>
					</tr>
					<tr>
						<td colspan="2" style="text-align: center; font-size: 0.7em;">(images web 72dpi - photo numerique 300dpi - conseill&eacute; 100~125dpi)</td>
					</tr>
					<tr>
						<th colspan="2"><input name="start" type="submit" value="Convert !" /> <input name="kill" type="submit" value="stop" onclick="window.stop(); return true;" /></th>
					</tr>
					<tr>
						<th colspan="2"><input id="PDFCopy" name="copy" type="submit" value="ecraser la VO" disabled="disabled"/></th>
					</tr>
				</table>
			</form>
		</center>
		<p style="padding: 20px 0 3px; margin: 0;">Convertion process info :</p>
		<iframe id="IFrameID" name="IFrame" src="" />
	</body>
</html>