/* global */
html {
height: 100%;
}

body {
color: #555;
font: 12px Verdana, Geneva, Arial, sans-serif;
height: 100%;
}

.left {
float: left;
}
.right {
float: right;
}
.center {
text-align: center;
}
.clear {
clear: both;
}
.bold {
font-weight: bold;
}
.overflow {
overflow: hidden;
}
.fondEncartGris {
background-color: #E5E5E5;
}
p {
margin: 0 0 10px;
}
img[alt=Exemple] {
margin: 0 0 10px;
}
strong {
font-weight: bold;
}
em {
font-style: italic;
}
.divCenter {
margin: 0 auto !important;
}
.wcol530 {
width: 530px;
}
.wcol970 {
width: 970px !important;
}
#general {
min-height: 100%;
position: relative;
text-align: left;
}
#headerWrapper, #mainWrapper, #footerWrapper {
width: 100%;
}
* html #headerWrapper {
width: auto;
}
.contentWrapper {
margin: 0 auto;
text-align: left;
width: 970px !important;
}

/*///// HEADER ////*/
#headerWrapper {
background-position: top center;
background-repeat: no-repeat;
}
#headerWrapper .contentWrapper {
height: 150px;
position: relative;
}
#headerWrapper .contentWrapper #headerLogo {
position: absolute;
top: 0;
left: 25px;
z-index: 100;
}
#headerWrapper .contentWrapper .logo_client {
padding: 10px;
background-color: #FFF;
text-align: center;
position: absolute;
top: 0;
right: 30px;
z-index: 100;
}
#headerWrapper .contentWrapper .logo_client img{
max-height: 95px;
height:expression(this.offsetHeight>=95 ? "95px" : "auto");
}
#headerWrapper .contentWrapper .statutAdmin {
width: 970px;
font-size: 18px;
font-weight: normal;
text-align: center;
color: #FFF;
position: absolute;
top: 5px;
left: 0;
z-index: 1;
}
#headerWrapper .contentWrapper .statutAdmin span {
width: 220px;
display: block;
margin: 0 auto;
padding: 10px 10px 10px 40px;
background: url([IMG_URL]backoffice/adminStatut.gif) no-repeat 10px center #C00;
border: #d90e00 solid 1px;
}

/* navigation */
table ul.navigation,
#headerWrapper ul.navigation {
text-align: center;
padding: 122px 0 0;
z-index: 200;
}
* html #headerWrapper ul.navigation li {
display: inline;
zoom: 1;
z-index: 200;
background: url([IMG_URL]new-graphics/header/menu-tab.png) transparent no-repeat -31px left;
}
*+html #headerWrapper ul.navigation li {
display: inline;
zoom: 1;
z-index: 200;
background: url([IMG_URL]new-graphics/header/menu-tab.png) transparent no-repeat -32px left;
}
table ul.navigation li,
#headerWrapper ul.navigation li {
display: inline-block;
margin: 0 3px;
font-family: Century Gothic, Verdana, sans-serif;
font-size: 13px;
font-weight: bold;
text-align: center;
background: url([IMG_URL]new-graphics/header/menu-tab.png) transparent no-repeat bottom left;
z-index: 200;
line-height: 28px;
min-height: 28px;
height: 28px;
min-width: 115px;
width: 115px;
}
table td ul.navigation li a,
#headerWrapper ul.navigation li a {
color: #FFFFFF;
text-decoration: none;
}
table ul.navigation li.menu_actif,
#headerWrapper ul.navigation li.menu_actif {
background-position: top left;
border-right: 1px solid #C7C8CA;
height: 29px;
}

table ul.navigation li.menu_actif,
table ul.navigation li a:hover,
#headerWrapper ul.navigation li a:hover,
#headerWrapper ul.navigation li.menu_actif a {
color: #555659;
}

/* flags */
#headerWrapper ul.flags {
position: absolute;
top: 10px;
right: 0;
z-index: 100;
}
#headerWrapper ul.flags li {
margin: 0;
padding: 0;
}

/*///// MAIN ////*/
#mainWrapper {
border-top: 1px solid #C0C1C4;
padding: 30px 0 235px;
}
/* MainMenu BO */
table#mainMenu {
width: 580px;
margin: 0 36px 20px 0;
float: left;
}
/*Flash message*/
.user-message {
margin: 20px auto;
width: 970px;
}
.user-message div {
font-size: 10px;
margin: 0 0 5px;
padding: 3px 3px 3px 25px;
height: 1%;
}
.user-message div.warning {
color: #806f05;
border: #f8d90a solid 1px;
background: url([IMG_URL]backoffice/warning-message.png) no-repeat 3px 1px #fffad9;
}
table#mainMenu td a {
color: #555;
text-decoration: none;
}
* html table#mainMenu td a:hover {
color: #808080;
}
table#mainMenu tr:hover td {
cursor: pointer;
}
table#mainMenu tr:hover td a {
color: #FFF;
}
table#mainMenu td {
height: 65px;
vertical-align: middle;
border-bottom: #FFF solid 1px;
}
table#mainMenu td.mainMenuCol1 {
width: 40px;
color: #FFF;
font: bold 40px Verdana, Geneva, sans-serif;
text-align: center;
}
table#mainMenu td.mainMenuCol2 {
width: 100px;
font-weight: bold;
text-transform: uppercase;
padding: 0 15px;
background-color: #eaeaea;
}
table#mainMenu td.mainMenuCol3 {
width: 400px;
padding: 0 5px;
background-color: #eaeaea;
}
/* MainMenu Statut BO */
table#mainStatut {
width: 350px;
font-size: 12px;
}
table#mainStatut td {
background-color: #eaeaea;
border: #FFF solid 1px;
padding: 10px 8px;
vertical-align: middle;
}
table#mainStatut td strong {
font-weight: bold;
}
table#mainStatut td.mainStatutCol1 {
width: 66%;
}
table#mainStatut td.mainStatutCol2 {
width: 34%;
}
table#mainStatut td.mainStatutOn {
color: #FFF;
background-color: #00cc65;
text-align: center;
text-transform: uppercase;
font-weight: bold;
}
table#mainStatut td.mainStatutOff {
color: #FFF;
background-color: #cc0000;
text-align: center;
text-transform: uppercase;
font-weight: bold;
}
table#mainStatut td a {
color: #555 !important;
}
/* MainMenu Infos BO */
div.mainInfo {
margin: 0 0 0 625px;
}
ul.mainInfoList {
margin: 0;
padding: 0;
}
ul.mainInfoList li {
list-style-type: square;
list-style-position: inside;
margin: 0 0 2px;
}
ul.mainInfoList li a {
color: #555;
text-decoration: none;
}
ul.mainInfoList li a:hover {
text-decoration: underline;
}
div.index div#mainInfosNews {
margin: 10px 0px 0px 618px;
width: 331px;
padding: 10px 8px;
background-color: #EAEAEA;
}
div.index div#mainInfosNews h3 {
margin: 0px 0px 5px;
font-size: 14px;
}
div.index div#mainInfosNews p {
margin: 0px 0px 10px;
font-size: 12px;
}
/* Products BO */
div#globalFrameHTML {
padding: 5px 0 5px 0 !important;
display: none;
}
div#globalFrameHTML table.leftPanel {
height: 156px !important;
margin-right: 2px;
}
div#globalFrameHTML table.productText {
margin-left: 2px;
width: 735px !important;
}
div#globalFrameHTML table.productText tr{
margin-left: 2px;
width: 735px !important;
}
div#globalFrameHTML table.productHtmlDetail tr.lineProductHtmlDetail {
margin-left: 2px;
width: 770px !important;
}
div#globalFrameHTML div.productActions {
margin-top: 5px;
}
div#globalFrameHTML div.groupSelection {
margin: 0px;
border: none !important;
}
.ficheSociete b {
font-weight: bold;
}
.ficheSociete table td{
vertical-align: middle;
}
.ficheSociete div#fiche_societe {
width: 100% !important;
}
.ficheSociete div#definitionsProduits table, .ficheSociete div#precisionDemande table, .ficheSociete div#kwrefManagement table#KWRefArray {
margin: 0 auto;
}
.ficheSociete div#bomenu p font{
font-size: 12px !important;
}
.ficheSociete div#bomenu table{
border-collapse: inherit;
color: #555 !important;
width: 100% !important;
}
.ficheSociete div#bomenu table.infozoneClient, .ficheSociete div#bomenu table.infozoneClient table{
margin: 0px;
}
.ficheSociete div#bomenu table.infozoneClient {
margin-bottom: 10px;
}
.ficheSociete div#service_unavailable_data table{
border-collapse: inherit;
border-spacing: 5px;
}
.ficheSociete div#list_product_container table{
border-collapse: inherit;
/*border-spacing: 1px;*/
}
.ficheSociete div#list_product_container table td{
padding: 1px;
}
.ficheSociete div#bomenu table#AutoNumber1 td{
padding: 10px;
}
.ficheSociete div#bomenu td font, .ficheSociete div#bomenu td i{
color: #555 !important;
}
.ficheSociete input#company_WebSite{
width: 385px;
}
.ficheSociete div#kwrefManagement {
width: 100%;
}
.ficheSociete table#KWRefArray {
width: 100% !important;
font-size: 11px !important;
}
.ficheSociete table#KWRefArray .kwrWord{
padding: 2px 5px;
}
.ficheSociete div.addBar {
text-align: center;
}
.ficheSociete .blue_button,
div#globalFrameHTML .blue_button {
font-size:11px !important;
}
.ficheSociete input.idpLien {
width: 250px !important;
font-size: 9px !important;
}
div#globalFrameHTML input.idpLien {
width: 235px !important;
font-size: 9px !important;
}
.ficheSociete div#await_validate table td {
color: #555555 !important;
}

.ficheSociete table.productText td.iconVideo,
.ficheSociete table.productText td.iconWww,
.ficheSociete table.productText td.iconTxt,
div#globalFrameHTML table.productText td.iconVideo,
div#globalFrameHTML table.productText td.iconWww,
div#globalFrameHTML table.productText td.iconTxt {
padding: 0 2px 0 0 !important;
}

.ficheSociete table.productText div.kwRef,
.ficheSociete table.productText div.kwRef input {
width: 355px !important;
}
div#globalFrameHTML table.productText div.kwRef,
div#globalFrameHTML table.productText div.kwRef input,
div#globalFrameHTML table.productText td.colKwRef,
div#globalFrameHTML table.productText td.colKwRef {
width: 375px !important;
font-size: 11px !important;
}
div#globalFrameHTML table.productText td.colIdpLien {
width: 395px !important;
}
.ficheSociete div#service_unavailable_data div{
width: auto !important;
}
.ficheSociete #company_Note {
width: 965px !important;
}
.ficheSociete div#helpzone_droiton_infoslienimgcad {
text-align: center;
}
/* Catalogue BO */
.pdfList div#helpzone_catalogues_serviceimpossible {
width: 100% !important;
}
.pdfList div#helpzone_catalogues_serviceimpossible table {
margin: auto;
}
.pdfList div#pdfListInfo {
margin: 0 auto;
}
.pdfList div#pdfListInfo table {
margin: auto;
}
.pdfList div#pdfListInfo table td {
vertical-align: middle;
}
.pdfList table#tab_contour {
margin: auto;
width: 100%;
}
.pdfList table#tab_contour td {
vertical-align: middle;
}
.pdfList table#tab_contour tr.pdfListLine {
height: 95px;
background-color: #EDEDED;
border-bottom: 1px solid #FFFFFF;
}
.pdfList table.pdfListItem {
width: 100%;
font-size: 13px;
}
.pdfList table.pdfListItem a{
color: #000;
text-decoration: none;
}
.pdfList table.pdfListItem a:hover{
color: #000;
text-decoration: underline;
}
.pdfList table.pdfListItem td{
padding: 5px;
}
.pdfList table.pdfListItem tr.pdfListLine td.pdfListCol0 {
text-align: center;
width: 80px;
border-right: 1px solid #FFF;
}
.pdfList table.pdfListItem tr.pdfListLine td.pdfListCol1 {
text-align: center;
width: 30px;
}
.pdfList table.pdfListItem tr.pdfListLine td.pdfListCol2 {
width: 410px;
font-size: 12px;
text-align: left;
}
.pdfList table.pdfListItem tr.pdfListLine td.pdfListCol3 {
width: 85px;
text-align: center;
border-left: 1px solid #FFF;
}
/* News BO */
.adminPress p.newsWarningMessage {
color: #FF0000;
padding-top: 20px;
text-align: center;
}
.adminPress table td.flagCol {
width: 35px;
}

.adminPress div.panelinfo table{
color : #555 !important;
}
.adminPress div.panelinfo img{
margin-top: 5px;
}
#newsRegister {
width: 400px;
margin: 0 0 0 20px;
padding: 0 0 0 20px;
float: right;
border-left: #DDD solid 1px;
}
#newsRegister h4 {
font-size: 12px;
font-weight: bold;
margin: 0 0 20px;
}
#newsRegister input, #newsRegister select {
margin: 0 0 5px;
}
#newsRegister input.textRegister {
width: 97%;
}
#newsRegister table {
margin: 0 0 20px;
}
#newsRegister th {
width: 33%;
text-align: right;
padding: 0 10px 0 0;
font-weight: normal;
}
.newsCenterBtn {
text-align: center;
margin: 0;
}
.newsCenterBtn input{
height: 30px;
}
table.newsUsers {
width: 510px;
margin: 0 0 5px;
}
table.newsUsers tr{
height: 18px;
}
table.newsUsers td.newsUsersNumber {
width: 14%;
text-align: right;
padding: 0 5px 0 0;
}
table.newsUsers td.newsUsersLang {
width: 25%;
text-align: left;
padding: 0 0 0 5px;
}

table.newsTableTitle {
margin: 10px 0 0;
}
table.newsTableTitle td {
padding: 5px;
color: #FFF;
border: #FFF solid 1px;
}
table.newsTableTitle td.newsTitlePhoto {
width: 170px;
text-align: center;
}
table.newsTableTitle td.newsTitleTexte {
text-align: center;
}
table.newsTableTitle td.newsTitleDate {
width: 190px;
text-align: center;
}

table.newsTable {
margin: 0 0 20px;
font-size: 11px;
}
table.newsTable td {
vertical-align: middle;
padding: 10px 0;
}
table.newsTable td.newsPhoto {
width: 180px;
text-align: center;
color: #C00;
}
table.newsTable td.newsDate {
width: 200px;
text-align: center;
}
table.newsTable td.newsPhoto p, table.newsTable td.newsDate p {
margin: 5px 0 0;
}
table.newsTable td table tr {
border-bottom: #FFF solid 5px;
}
table.newsTable td table td {
padding: 0;
}
table.newsTable a {
text-decoration: none;
}
table.newsTable a:hover {
color: #1E90FF;
}
table.newsTable td table td.newsTexteContent {
padding: 0 5px;
height: 32px;
background-color: #ebebeb;
border-left: #FFF solid 5px;
border-right: #FFF solid 5px;
width: 452px;
}
table.newsTable td table td.newsTexteLang {
width: 60px;
text-align: center;
}
table.newsTable td table td.newsTexteLang a {
display: block;
height: 30px;
line-height: 30px;
color: #0000fe;
background-color: #FFF;
border: #0000fe solid 1px;
}
table.newsTable td table td.newsTexteLang a.active {
display: block;
height: 30px;
line-height: 30px;
color: #FFF;
background-color: #0000fe;
border: #0000fe solid 1px;
}

table.newsFollow {
width: 520px;
}
table.newsFollow th {
font-weight: normal;
vertical-align: middle;
}
table.newsFollow td {
text-align: right;
}

.newsletterImage {
float: right;
margin: 25px 0;
}
.newsletterTexte {
font-size: 11px;
margin: 60px 0 0;
}
.newsCacheInfos {
font-size: 11px;
text-align: center;
color: #0000FE;
margin: 0 0 20px;
}
.newsCatName {
color: #C00;
}
.newsOnline {
color: #00cc65;
}
.newsOffline, .newsDegradeOffline {
background-color: #FF0000;
color: #FFFFFF;
}
/* Salons BO*/
.exhibitionList form#listSalonParticipation, .exhibitionList form#reloadAndShowStand {
text-align: center;
}
.exhibitionList form#listSalonParticipation button, .exhibitionList form#reloadAndShowStand button {
line-height: 0px !important;
height: 30px !important;
}
.exhibitionList div#listeSalonParticipationDiv {
width:840px !important;
}

.exhibitionList form#listSalonParticipation div#titreListe {
margin: 0 10px 10px !important;
}



.exhibitionList #listeSalonParticipationDiv div.cell, .exhibitionList #listeSalonParticipationDiv td.cell {
vertical-align: middle;

}
.exhibitionList #listeSalonParticipationDiv div.head {
font-size: 12px;
}
.exhibitionList table#ListeSalonParticipationTable {
width: 100%;
}
/*Request BO*/
.contactList .headBox {
background: url([IMG_URL]backoffice/head-bkg.gif) repeat-x left -1px !important;
border : 1px solid #D5D5D5;
width : 838px !important;
}
.contactList div.div_hidden {
display:none;
}
.contactList .ContactBox th {
text-align: center;
vertical-align: middle;
}
.contactList .ContactBox button {
height: 30px !important;
}
.contactList div#helpzone_droiton_reponsespreformates {
height: 464px !important;
}
.contactList div#cadreGestionReponseDemande {
width: 843px;
}

.contactList table#activboutondem td.col-info-demande{
color:#FFFFFF;
border:1px solid #EFEFEF;
border-right:0px;
width: 435px;
font-size: 12px;
}
.contactList table#activboutondem td.col-info-demande div{
margin:10px;
}
.contactList tbody#editContact td {
font-size: 12px !important;
}
div#Content_dtc {
padding-bottom: 10px;
}
/*///// FOOTER /////*/
#footerWrapper {
background: url([IMG_URL]backoffice/ombre-footer.png) repeat-x;
bottom: 0;
position: absolute;
}
#footerWrapper .contentWrapper {
height: 174px !important;
padding: 20px 0 0 0;
position: relative;
}
#footerWrapper div#divContactComm table td,
#footerWrapper div#divContactPress table td{
vertical-align: bottom;
}

#footerWrapper div#divContactComm table td p,
#footerWrapper div#divContactPress table td p{
margin : 0;
}
/*Your Result BO*/
.requestList div#actionBloc {
text-align: center;
}
.requestList a {
color: #555;
}
.requestList div#infoStatBanner {
text-align: center;
font-size: 12px !important;
}
.requestList div.Title_Graphe {
position: relative;
padding-bottom: 8px;
}
.requestList div.Title_Graphe span.alignRight{
right: 0;
top: 0;
position: absolute;
}
.requestList div.SousLigne {
width: 100% !important;
}
.requestList div#blocCamVisibilite {
float: right !important;
margin: 30px 5px 5px 0px;
}
/* signatures */
#footerWrapper ul#signature {
position: relative;
bottom: 0;
text-align: center;
}
#footerWrapper ul#signature li {
display: inline-block;
margin: 0 20px;
}
* html #footerWrapper ul#signature li {
display: inline; zoom: 1;
width: 365px;
}
*+html #footerWrapper ul#signature li {
display: inline; zoom: 1;
max-width: 390px;
}
#footerWrapper ul#signature h4 {
font-size: 12px;
font-weight: normal;
font-style: italic;
color: #FFF;
margin: 5px 10px;
text-align: left;
}

#footerWrapper ul#signature b {
font-weight: bold;
}
#footerWrapper ul#signature li p {
margin: 0 0 2px;
}
#footerWrapper ul#signature li a {
text-decoration: none;
}
#footerWrapper div#divContactComm, #footerWrapper div#divContactPress {
text-align: right;
padding: 0 0 6px 10px;
height: 144px !important;
}
#footerWrapper div#divContactComm p, #footerWrapper div#divContactPress p {
padding-bottom:10px;
}
/* TITRES */
h2 {
font-size: 14px;
font-weight: bold;
margin: 0 0 30px;
}
h3 {
font-size: 12px;
font-weight: bold;
margin: 30px 0 10px;
}

/* OTHERS */
div#sepMenuInterface {
padding-top: 13px !important;
}
a.wikiAccueil {
display: none;
}
div#floatingBar {
z-index:100;
}
div#floatingBar div#specialChars {
height: 50px !important;
margin-top: -115px !important;
}
body  {
margin: 0;
padding: 0;
font: 12px Verdana, sans-serif;
color: #FFFFFF;
}

#conteneur {
background-color: <?php echo $SITE_BGCOLOR; ?>;

}

fieldset {
padding: 20px;
/*position:relative;*/
}

legend {
font-size: medium;
color: #FFFFFF;
/* position:absolute;
top:-20px;
right:100px;*/
margin: 5px;
padding: 5px;
}

div.left {
margin-top: 15px;
margin-right: 20px;
float: left;
}

div.right {
float: right;
/*position: relative;
left:20px;*/
/*margin-left: 170px;*/
margin-right: 50px;
padding: 2px;
margin-top: 15px;
}

div#ifr_src_url{
float:left;
background-color: <?php echo $SITE_BGCOLOR; ?>;
}

input#input_src_url{
width:auto;
font-size:7pt;
float:left;
color:<?php echo $SITE_FGCOLOR; ?>;
background-color: <?php echo $SITE_BGCOLOR; ?>;
}


div#annonceurs_1 {
float: left;
margin-top: 40px;
margin-left: 20px;
padding: 2px;
}

div#annonceurs_2 {
float: right;
margin-top: 40px;
margin-left: 1px;
margin-right: 50px;
padding: 2px;
}


div#raccourcis2{
float: right;
/*margin-left: 170px;*/
margin_top: 40px;
margin-right: 90px;
padding: 2px;
}

div#conteneur {
margin: 50px;
}



.admintable {
font: 12px Verdana, sans-serif;
border-style:solid;
border-width:1px;
border-color: #FFFFFF;
border-spacing: 0px;
border-collapse: collapse;
}

.admintable th {
border-style:solid;
border-width:1px;
border-color: #FFFFFF;
background-color: <?php echo $SITE_FGCOLOR; ?>;
}

.admintable tr {
border-style:solid;
border-width:1px;
border-color: #FFFFFF;
padding: 2px;
}

.admintable td {
text-align: center;
border-style:solid;
border-width:1px;
border-color: #FFFFFF;
padding: 5px;
}

td.titre {
text-align: left;
background-color: <?php echo $SITE_FGCOLOR; ?>;
margin: 2px;
}


a {
/*color: #0000ff;*/
color : #FFFFFF;
text-decoration : underline;
}

a:hover {
color : #FFFFFF;
text-decoration : underline;
}

table.tabmenu {
font-family: arial ,sans-serif;
font-size: xx-small;
color: #777777;
cursor: pointer;
/*border-spacing: 1px;
border-collapse: collapse;*/
width: 640px;
border: 0;
background-color: #DDDDDD;
}

.tabmenu td{
width: 110px;
text-align: center;
background-color: #EEEEEE;
}

.itemMenu {
color: #0000ff;
text-decoration : underline;
}
/* interface stats_vignette.php */
.bold13{
font-weight:bold;
font-size:13px;
}
.PCTDispoOk{
background-color:#00CC00;
font-weight:bold;
font-size:13px;
}
.PCTDispoNoOk{
background-color:#FF0000;
font-weight:bold;
font-size:13px;
}
.DispoOk{
background-color:#00CC00;
font-weight:bold;
font-size:16px;
}
.DispoNoOk{
background-color:#FF0000;
font-weight:bold;
font-size:16px;
}
td.firstCol{
text-align:right;
}
.firstCol a{
font-size:13px;
text-decoration:none;color:#FFFFFF;
}
/* fin interface stats_vignette.php */