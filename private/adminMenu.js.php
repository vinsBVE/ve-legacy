<script language="Javascript">
var menu_width = 640;
<?php
$style = "";
if(stristr($_SERVER['HTTP_USER_AGENT'], "MSIE")) {
	$style = "margin-top:1px;";
}
?>
var menu_header = "<table onmouseleave='hide_menu()' style='width:100%; font-family:arial,helvetica,sans-serif;font-size:xx-small;color:#777777;cursor:pointer;<?=$style?>' width='111' valign='top' cellspacing='1' cellpadding='0' border='0' bgcolor='#DDDDDD'>\n";
var menu_footer = "</td></tr></table>\n";

function confirmProvenancePDF( elt ) {
	if ( confirm('Provenance PDF : Etes-vous sûr(e) de vouloir lancer ce traitement ?') ) {
        set_url(elt.href);
        return true;
    }
    return false;
}

function make_menu_html(div_name){
    var titre = "<tr><td bgcolor='#EEEEEE' align='center'>";
    var liens = "<tr><td bgcolor='#EEEEEE' onmouseleave='hide_menu()'>";
    if( div_name == 'press_part_pub' ) {
        titre += "<font color='#000000'> - PDF / Pub - </font>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/salon/adminSalon.php?com=search&toRenew=1' target=\"iframe_main\"><u>Gestion des salons</u></a><br><hr noshade size='1'>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/select_pdf.php' target=\"iframe_main\">Voir PDF</a><br>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/select_video.php' target=\"iframe_main\">Voir Video</a><br>";
		liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/AjoutImage.php' target=\"iframe_main\">déposer une image<br>";
    }
    if( div_name == 'annonceur' ) {
        titre += "<font color='#000000'> - Exposants - </font>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/restricted/FicheSocieteComparaison/liste_modification.php' target=\"iframe_main\"><u>Modifs clients</u></a><hr>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/find_broken_links_tech.php' target=\"iframe_main\"><u>Liens cassés Tech</u></a><br>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/exceptionsDetection/detecter_derives.index.php' target=\"iframe_main\"><u>Détecter dérives</u></a><br>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/restricted/listeOutSourceurs.php?interfaceAdmin=1' target=\"iframe_main\"><u>OutSourceurs recup contenu</u></a><br>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/restricted/OutsourcerStatistic.php' target=\"iframe_main\"><u>Outsourceurs Contacts Stats</u></a><br>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/salon/SalonRDV.php' target=\"iframe_main\"><u>RDV Salon</u></a><br><hr noshade size='1'>";
    }
    if( div_name == 'visiteur' ) {
        titre += "<font color='#000000'> - Visiteur - </font>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='/private/visiteur.php' target=\"iframe_main\"><u>Visiteurs</u></a><br>";
    }
    if( div_name == 'traduction' ) {
        titre += "<font color='#000000'> - Traduction - </font>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='https://secure.<?=make_fin_url('En')?>/i18n-backoffice/views/traduction.xhtml' target=\"iframe_main\"><u>Dico Trad</u></a><br>";
    }
    if( div_name == 'admin' ) {
        titre += "<font color='#000000'> - Admin - </font>";
        liens += "<a  class=\"itemMenu\"  onClick=\"set_url(this.href)\" href='http://developpement.virtual-expo.com/projects/incidents' target='_blank'>Gestion incidents</a><br>";
    }

    titre += "</td></tr>";
    liens += "</td></tr>";
    html = menu_header + titre + liens + menu_footer;
    return html;
}

function hide_menu(){
    var d=document.getElementById("menu");
    d.style.display='none';
}

function show_menu(div_name,pos){
    var d=document.getElementById("menu");
    d.innerHTML = make_menu_html(div_name);
	if(pos==-1) {
		d.style.left = document.body.clientWidth - 150;
		d.style.width='150px';
	} else {
		d.style.left = ((document.body.clientWidth - menu_width) / 2) + (pos*128);
		d.style.width='128px';
	}
    d.style.display='block';
}

function maximize_frame(){
    var d=document.getElementById("iframe_main");
    d.style.height = document.body.clientHeight - 16;
}

var current_url = '<?= ($URL?urldecode($URL):"/private/admin.php") ?>';

function set_url(u){
    current_url = u;
    window.status = "current_url = "+current_url;
}

function todi(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "directindustry");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_di_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_di");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "di1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "di2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "di3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "di4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "di5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "di6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "di7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "di8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "di9");
    if( i == true )
        document.location.href = 'https://admin.directindustry.com/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function tone(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "nauticexpo");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_ne_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_ne");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "ne1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "ne2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "ne3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "ne4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "ne5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "ne6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "ne7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "ne8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "ne9");
    if( i == true )
        document.location.href = 'https://admin.nauticexpo.com/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function toae(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "archiexpo");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_ae_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_ae");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "ae1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "ae2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "ae3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "ae4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "ae5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "ae6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "ae7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "ae8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "ae9");
    if( i == true )
        document.location.href = 'https://admin.archiexpo.com/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function tome(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "medicalexpo");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_me_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_me");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "me1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "me2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "me3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "me4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "me5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "me6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "me7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "me8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "me9");
    if( i == true )
        document.location.href = 'https://admin.medicalexpo.com/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function toag(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "agriexpo");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_ag_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_ag");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "ag1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "ag2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "ag3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "ag4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "ag5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "ag6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "ag7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "ag8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "ag9");
    if( i == true )
        document.location.href = 'https://admin.agriexpo.online/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function toar(i){
    newurl = current_url;
    newurl = newurl.replace("<?= strtolower($SITE_LABEL) ?>", "aeroexpo");
    newurl = newurl.replace("_<?= $SITE_ID ?>_", "_ar_");
    newurl = newurl.replace("_<?= $SITE_ID ?>", "_ar");
    newurl = newurl.replace("<?= $SITE_ID ?>1", "ar1");
    newurl = newurl.replace("<?= $SITE_ID ?>2", "ar2");
    newurl = newurl.replace("<?= $SITE_ID ?>3", "ar3");
    newurl = newurl.replace("<?= $SITE_ID ?>4", "ar4");
    newurl = newurl.replace("<?= $SITE_ID ?>5", "ar5");
    newurl = newurl.replace("<?= $SITE_ID ?>6", "ar6");
    newurl = newurl.replace("<?= $SITE_ID ?>7", "ar7");
    newurl = newurl.replace("<?= $SITE_ID ?>8", "ar8");
    newurl = newurl.replace("<?= $SITE_ID ?>9", "ar9");
    if( i == true )
        document.location.href = 'https://admin.aeroexpo.online/private/admin_index.php?URL='+escape(newurl);
    else
        window.status = "next_url = " + newurl;
}

function refresh_frame(i) {
    if( i == true )
        window.iframe_main.document.location.href = current_url;
    else
        window.status = "refresh_frame = " + current_url;
}

function close_menu(i) {
    if( i == true )
        document.location.href = current_url;
    else
        window.status = "close_menu = " + current_url;
}

</script>
