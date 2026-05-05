<?php
include_once("/home/dirind/www/" . $SITE_NAME . "/restricted/waitSearch.class.php");
$waitSearch = new waitSearch("Traitement des images en cours... Veuillez patienter");

$Language = $__GLOB__->GetVar('l');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $Language ?>" lang="<?php echo $Language ?>">
    <head>
        <title><?php echo $__GLOB__->SITE_NAME() ?></title>
        <meta http-equiv="content-type" content="text/html;charset=<?=PROJECT_CHARSET?>" />
        <meta http-equiv="Content-Style-Type" content="text/css" />
        <? echo $waitSearch->getHtmlHead() ?>
        <style type="text/css">
            html {
                background-color: <?php echo $__GLOB__->SITE_FGCOLOR() ?>;
                font: 12px/180% Arial, Verdana, sans-serif;
            }
            #FormTable {
                width: 100%;
                text-align: left;
                color: #FFFFFF;
            }
            .center {
                text-align: center;
            }
        </style>
    </head>
    <body>
        <?php
        echo $waitSearch->getHtmlBody();

        // Gestion de la réception du formulaire
        if (isset($_POST['ImageSubmit'])) {
            include_once Application::getPathBeginning() . '/private/DiPoPImageNe.class.php';

            $filePath = '';
            $boolUploadedFile = false;
            // cas d'un upload d'image
            if ($_FILES['ImageFile']['error'] == UPLOAD_ERR_OK) {
                $filePath = Application::getPathBeginning() . '/images_' . Application::getSiteId() . '/tmp/universe-' . $idUniverse . '.jpg';
                $boolUploadedFile = move_uploaded_file($_FILES['ImageFile']['tmp_name'], $filePath);
            }

            // si l'upload a fonctionné ou que l'image existe
            if ($boolUploadedFile && TRUE === file_exists($filePath)) {
                $img = new DiPoPImageNe($filePath);
                $img->save_images_universe($idUniverse);

                unlink($filePath);
                echo '<script type="text/javascript">window.opener = self; self.close()</script>';
            } else {
                echo '<center>Une erreur s\'est produite !</center>';
                echo $waitSearch->cacher();
            }
        }
        // sinon le formulaire de changement de l'image
        else {
            $query = 'SELECT ID, GroupeSing' . $Language . ' AS Name FROM GroupeCat WHERE ID = ' . $idUniverse;
            $results = mysql_load_balanced_query($query);
            $result = mysql_fetch_assoc($results);
            ?>
            <form name="<?php $Table ?>ImageChange" action="ChangeImageUniverse.php" method="post" enctype="multipart/form-data"/>
            <table id="FormTable">
                <colgroup>
                    <col width="70%"/>
                    <col width="30%"/>
                </colgroup>
                <tr>
                    <td colspan="2" class="center"><i>Nouvelle image pour l'univers <b><?php echo $result['Name'] ?></b></i></td>
                </tr>
                <tr>
                    <td colspan="2">
                        Option : télécharger une nouvelle image<br/>
                        <input type="file" name="ImageFile" size="35"/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="center">
                        <input type="hidden" name="idUniverse" value="<?php echo $idUniverse ?>"/>
                        <input type="submit" name="ImageSubmit" value="Changer la Photo"/>
                    </td>
                </tr>
            </table>
            </form>
            <?php
            echo $waitSearch->cacher();
        }
        ?>
    </body>
</html>
