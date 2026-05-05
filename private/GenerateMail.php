<?php
/**
* Script appelé depuis Access générant automatiquement un mail
*/
    require_once VE_COMMONS_CONFIG_PATH . 'enums/TypeMailFAEnum.class.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>
            <?=$SITE_LABEL?>
        </title>
        <meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
        <link href="/private/css/generateMail.css" rel="stylesheet"type="text/css" />
        <script type="text/javascript" src="/restricted/fckeditor/fckeditor.js"></script>
        <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
        <script type="text/javascript" src="/restricted/js/tools.common.js"></script>
        <script type="text/javascript">
            /**
             * Initialisation de FCKEditor
             */
            function initFCKeditor() {
                var oFCKeditor = new FCKeditor("editableZone");
                oFCKeditor.CheckBrowser = false; // because js packer remove /*@cc_on!@*/ pattern used to detect MSIE
                oFCKeditor.BasePath = "/restricted/fckeditor/";
                oFCKeditor.Width = '915';
                oFCKeditor.Height = document.getElementById("editableZone").offsetHeight;
                oFCKeditor.ToolbarSet = "ToolbarMailInterne";
                oFCKeditor.Config.ToolbarCanCollapse = false;
                oFCKeditor.Config.AutoDetectLanguage = false;
                oFCKeditor.Config.DefaultLanguage = "<?=strtolower(Application::getLanguage())?>";
                oFCKeditor.Config.EnterMode = "br";
                oFCKeditor.Config.IgnoreEmptyParagraphValue = true;
                oFCKeditor.Config.FillEmptyBlocks = false;
                oFCKeditor.Config.EnableSourceXHTML = true;
                oFCKeditor.Config.EnableXHTML = true;
                oFCKeditor.Config.FormatOutput = true;
                oFCKeditor.Config.FormatSource = true;
                oFCKeditor.Config.FullPage = true;
                oFCKeditor.Config.ShowBorders = false;
                //Config de la popup de lien
                oFCKeditor.Config.DefaultLinkTarget = "_blank";
                oFCKeditor.Config.LinkDlgHideTarget = true;
                oFCKeditor.Config.LinkDlgHideAdvanced = true;
                oFCKeditor.Config.LinkBrowser = false;
                oFCKeditor.Config.LinkUpload = false;
                oFCKeditor.ReplaceTextarea();
            }

            function reSize(){
                var bloc_width = document.getElementById("blocGlobal").offsetWidth+100;
                var document_width = document.documentElement.clientWidth;
                if(document_width < bloc_width){
                    var deltaX = bloc_width - document_width;
                    window.resizeBy(deltaX,0);
                    window.moveBy(-deltaX/2,0);
                }
            }

            function send() {
                var error = false;
                if( typeof( FCKeditorAPI ) !== "undefined" ) {
                    contenu = FCKeditorAPI.GetInstance("editableZone").GetXHTML(true);
                    if (contenu.length > 0) {
                        document.getElementById("reponse_mail").value = contenu;
                        document.getElementById("form_mail").submit();
                    } else {
                        error = true;
                    }
                } else {
                    error = true;
                }

                if (error === true) {
                    if (document.getElementById("errorElement") === null) {
                        var errorEl = document.createElement('div');
                        errorEl.innerHTML = '<p style="color:red;font-size:24px;">Une erreur est survenue, regénérez votre mail.</p>';
                        errorEl.id = 'errorElement';
                        var ref = document.getElementById("form_mail");

                        ref.parentNode.insertBefore(errorEl, ref);
                    }
                }
            }

        </script>
    </head>
    <body style="background-color: #FFFFFF;" onload="reSize();">
        <div id="blocGlobal">
            <?php
                $siteID = Application::getContextBean()->getSiteBean()->getName();
                if( ((!isset($type)) || '' == $type)) {
                    echo '<div class="info-message error">Type is required!</div>';
                    exit();
                }

                $type = str_replace('_', ' ', $type);

                switch ($action){
                        //Envoi de la réponse par mail
                    case 'send' :
                        if((isset($to) && $to != '') && (isset($from) && $from != '') && (isset($s) && $s != '') &&
                        (isset($type) && $type != '') && (isset($langue) && $langue != '') &&
                        ((isset($bcc) && $bcc != '') || ((isset($cc) && $cc != ''))) &&
                        (isset($subject) && $subject != '') && (isset($reponse)) )
                        {
                            require_once('/home/dirind/www/www/private/GenerateMail.class.php');
                            $generateMail = new GenerateMail($type, $s);

                            $reponse = stripslashes($reponse);
                            $sending = $generateMail->send($to, $from, $subject, $reponse, $cc, $bcc);

                            if($sending){
                                $result = Translate(1451, $l);
                            } else {
                                $result = Translate(1134, $l);
                            }

                            echo '<div class="info-message">' . $result . '</div>';
                            break;
                        } else {
                            echo '<div class="info-message error">No message to send!</div>';
                            break;
                        }

                    default :
                        $type = str_replace('_', ' ', $type);
                        require_once '/home/dirind/www/www/private/GenerateMail.class.php';
                        $viewHtmlGenerateMail = new GenerateMail($type, $s);
                        echo $viewHtmlGenerateMail->getHtmlContent();
                        break;
                }
            ?>
        </div>
        <div style="clear:both;"></div>
    </body>
</html>
