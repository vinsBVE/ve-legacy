<script type="text/javascript">
    //<![CDATA[
    <?php
    if(!$WSClick){ 
        if( !isset($WSposLeft) ) $WSposLeft = 190;
    	if( !isset($WSposTop) ) $WSposTop = 105;
    	if( $WSBackG ) $WSBackG = "background-color:#".$WSBackG.";";
        ?>
    document.write("<div id='waitsearch' style='position:absolute;left:<?=$WSposLeft?>px;top:<?=$WSposTop?>px;<?=$WSBackG?>height:100%;z-index:100;'>\n"); 
        <?php
        //border:3px solid #FF0000;
	}
	?>
	document.write("\t<p style='text-align:center;vertical-align:middle;position:absolute;left:5%;top:30px'>");
	document.write("<font face='Verdana' size='2'><?= Translate(1004);?></font><br/>");
	document.write("<img src='http://<?=make_url_site($l,"img")?>/images_<?= $SITE_ID ?>/2ai/wait.gif' alt=''/></p>\n");
    <?php
    if(!$WSClick) {?>
    document.write("\t<table style='width:100%;height:100%;position:absolute;left:0px;top:0px;'><tr><td>&nbsp;</td></tr></table>\n");
	document.write("</div>\n");
        <?php
    }
    ?>
    //]]>
</script>
<?php
    //<script type="text/javascript" src="/scripts/Wait_JS.js"></script>
    if( $__GLOB__ ){
        //$__GLOB__->getCSM()->registerScriptFile('/scripts/Wait_JS.js');
        $tab_js["WaitSearch"] = " hide_waitsearch(); \n";
        $__GLOB__->AddArrayValue("FunJS", $tab_js );
    }
?>