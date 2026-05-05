<?php
/*
 * @popmodif OCL 19/04/2007 Plus besoin de header puisqu'ils sont
 * maintenant générés automatiquement par la classe CssGenerator
 */

include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");

/**
 * Gestion de paramètres variables en fonction de différents contextes
 */
if (!$__PDF__) {
    $prod_pointerDiapoDisplay = 'display:table-cell !important;' . "\n";
}
else {
    $prod_pointerDiapoDisplay = "";
}

?>
.prod_pointer {
    background-color:#F6F6F6;
    padding: 4px 4px 4px 4px;
    margin : 6px 6px 6px 6px;
    width:590px;
    overflow:auto;
    text-align:left;
    cursor:pointer;
}

.prod_pointer .photo {
    cursor:pointer;
    vertical-align: middle;
}

.prod_pointer .diapo {
    background-image: url(http://<?php echo make_url_site($l,"img");?>/images_<?php echo $SITE_ID; ?>/2ai/diapo-fg2.gif);
    width:95px;
    height:95px;
    text-align:center;
    vertical-align: middle;
    <?php echo $prod_pointerDiapoDisplay; ?>
}

.prod_pointer .right {
    height:65px;
    width:430px;
}

.prod_pointer .right .blue a {
    color:<?php echo $SITE_LNKCOLOR; ?>;
}

.prod_pointer .right .black a {
    color:#000000;
}

.prod_pointer .right .info_supp {
    color:#000000;
    text-align:right;
}

.prod_pointer #plus {
    float:right;
    background-image:url(http://<?php echo make_url_site($l,"img");?>/images_<?php echo $SITE_ID; ?>/2ai/plus.gif);
    background-repeat:no-repeat;
    background-position:center;
    width:20px;
    height:20px;
    cursor:pointer;
}

.prod_pointer #plus.invisible {
    visibility:hidden;
}
        
.prod_pointer a {
    margin-top:8px;
}
