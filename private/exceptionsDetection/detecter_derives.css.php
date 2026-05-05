body,#modal-manual{
    background-color:<?php echo $SITE_BGCOLOR; ?>
}

h1{
    color:#FFFFFF;
    font-family:arial,helvetica,sans-serif;
    font-size:14px
}
h2{
    color:#FFFFFF;
    font-family:arial,helvetica,sans-serif;
    font-size:12px
}
a{
    font-weight:bold;
    text-decoration:none;
    color:#FFFFFF
}
input{
    font-size:10px;
}

table{
    color:#FFFFFF;
    font-family:arial,helvetica,sans-serif;
    font-size:11px;
    border-collapse: collapse;
    background-color:#EFEFEF;
}

td , th {
    font-size:11px;
}
th {
    background-color:<?php echo $SITE_FGCOLOR; ?>;
}

.tab_result td, #tab_result td {
    background-color:<?php echo $SITE_BGCOLOR; ?>;
}

.tab_result,#tab_result {
    background-color:<?php echo $SITE_FGCOLOR; ?>;
}

td div{
    padding: 0px;
    font-size:11px;
}

.td_nb{
	margin: 0;
	padding: 0;
    background-color:#FFFFFF;
    text-align:center;
}
.div_deriv1 {
    background-color:#FFEEEE;
}
.div_deriv1 a ,.div_deriv1 a:visited{
    color: #0000FF;
}
.div_deriv1 a:hover {
    color:<?php echo $SITE_FGCOLOR; ?>;
}
.div_deriv2 {
    background-color:#FFDDDD;
}
.div_deriv2 a ,.div_deriv2 a:visited{
    color: #0000FF;
}
.div_deriv2 a:hover {
    color:<?php echo $SITE_FGCOLOR; ?>;
}

.inactif {
    background-color:#996666;
    font-style: italic;
    font-weight:normal;
}
.inactif a ,.inactif a:visited{
    color: #6600BB;
    font-weight:normal;
}
.inactif a:hover {
    color:<?php echo $SITE_FGCOLOR; ?>;
    font-weight:normal;
}

.deplace {
    font-weight:bold;
    color:#FF0000;
    padding:0px 12px 0px 12px;
    text-decoration:underline;
}
.tdeplac {
    background-color: #000000;
    font-style:normal;
    font-weight:bold;
    padding: 0px 40px 0px 40px;
    color: #DFDFDF;
}

img.asc {
    position:relative;
    cursor:pointer;
    margin:0px; top:-2px;
}
img.desc {
    position:relative;
    cursor:pointer;
    margin:0px;
    top:2px;
}

.MenuTypeAuto,.MenuTypeManuel {
    padding:2px;
    font-size:11px;
    font-weight: bold;
}
.itemMenuType {
    color: #EFEFEF;
    cursor: pointer;
    font-size:10px;
    padding:2px;
}
.itemMenuTypeOn {
    color: <?php echo $SITE_FGCOLOR; ?>;
    text-decoration:underline;
    cursor: pointer;
    font-size:11px;
    padding:2px;
}

.autorise {
    font-weight: bold;
    background-color: <?php echo $SITE_ID!='ne'?'#CECEAE':'#AEAECE'; ?>;
    border-style: outset;
    border-color:<?php echo $SITE_FGCOLOR; ?>;
    border-width:0px;
}
.derive_info {
    padding:12px;
    font-weight: normal;
}
.derive_info a, .derive_info a:visited {
    font-size: 11px; font-weight: normal;
    cursor:pointer;
    color:<?php echo $SITE_BGCOLOR; ?>; background-color:<?php echo $SITE_FGCOLOR; ?>;
    margin-left: 50px; padding: 2px 4px 2px 4px;

}
.derive_info a:hover {
    color:<?php echo $SITE_FGCOLOR; ?>;
    font-weight: normal;
}

.ordre {
    font-size:8px;
    color: #BBBBBB;
    position: relative;
    top: -5px;
}

.etiquette {
    position: absolute;
    left: 200px;
    width: 750px;
    padding: 4px;
    border: 1px solid <?php echo $SITE_FGCOLOR; ?>;
    background-color: #FFF6CC;
    font-size: 10px;
    text-align: left;
    line-height: 14px;
}

.opePop {
    font-size:10px;
}

.tr_solid_bottom {
    border-bottom:1px solid <?php echo $SITE_FGCOLOR; ?> ;
}

a.modal-close-style{
    cursor:pointer;
    margin: 20px 0 0 0;
    padding:10px;
    border: solid 2px #FFF;
    width: 80px;
    display:block;
}

#modal-overlay {
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
    z-index: 99;
    background: #1C1C1C;
    display:none;
     opacity : 0.50;
    -moz-opacity : 0.50;
    -ms-filter: "alpha(opacity=50)"; /* IE 8 */
}