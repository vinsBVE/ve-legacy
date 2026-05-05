/**
 * Librairie de fonctions javascript pour les interfaces de gestion des liens cassés.
 */


// REGEX pour récuperer les arguments d'une function.
var FUNCTION_ARGS = /^function\s*[^\(]*\(\s*([^\)]*)\)/m;
var FUNCTION_ARG_SPLIT = /,/;
var FUNCTION_ARG = /^\s*(_?)(\S+?)\1\s*$/;
var STRIP_COMMENTS = /((\/\/.*$)|(\/\*[\s\S]*?\*\/))/mg;
var FUNCTION_VALUES = /\(([^\(\)]+)\)/m;
var FUNCTION_VALUES_QUOTES = /'|"/mg;

if (!String.prototype.trim) {
    String.prototype.trim = function()
    {
        return this.replace(/^\s+|\s+$/g, '');
    };
}

function forceType(value)
{
    try {
        // Si on arrive à faire un JSON.parse c'est que l'on arrrive à caster la value en un type "connu".
        return JSON.parse(value);
    } catch (error) {
        // Si on n'arrive pas à caster la value on return en type string.
        return String(value);
    }
}
;

function getValues(fn)
{
    var $inject = [];

    // On supprime les commentaires.
    var valuesText = fn.toString().replace(STRIP_COMMENTS, '');

    // On extraits les valeurs.
    var valuesDecl = valuesText.match(FUNCTION_VALUES);
    if (null === valuesDecl) {
        return [];
    }

    if (0 < valuesDecl[1].split(FUNCTION_ARG_SPLIT).length) {
        var argsTab = valuesDecl[1].split(FUNCTION_ARG_SPLIT);
        for (var val in argsTab) {
            var result = forceType(argsTab[val].replace(FUNCTION_VALUES_QUOTES, ""));
            $inject.push(result.trim());
        }
    } else {
        $inject.push(valuesDecl[1].trim());
    }

    return $inject;
}
;

function ouvrir_societe(socid)
{
    var societe_win = window.open("/private/modif_web_societe.php?s=" + socid, "societe", "status=1, scrollbars=1, resizable=1," + centered_param(600, 200));
    societe_win.focus();
}

function ouvrir_produit(socid, prodid, lg)
{
    var societe_win = window.open("/scripts/Societe.php?IDProduit=" + prodid + "&fiche_societe_only=1&l=" + lg + "&s=" + socid, 'societe', 'status=0, scrollbars=1, resizable=1,' + centered_param(750, 550));
    societe_win.focus();
}
;

function modif_lien(socid, prodid, table, langue)
{
    var modif_lien_win = window.open("/private/modif_lien_produit.php?socid=" + socid + "&prodid=" + prodid + "&table=" + table + "&langue=" + langue, 'modif_lien', 'status=0, scrollbars=1, resizable=1,' + centered_param(600, 400));
    modif_lien_win.focus();
}

function ouvrir_interface_societe(socid, mdp)
{
    var domain = window.location.hostname.split('.')[1];
    var tld = "com";
    var newPortailDomain = ["aeroexpo", "agriexpo"];
    if (-1 != newPortailDomain.indexOf(domain)) {
        tld = "online";
    }

    var baseUrl = "https://secure." + domain + "." + tld;
    var interface_societe_win = window.open(baseUrl + "/statsco-backoffice/views/synthesis.xhtml?s=" + socid + "&w=" + mdp, "societe", "status=1,scrollbars=1,resizable=1," + centered_param(950, 800));
    interface_societe_win.focus();
}
;

function ouvrir_fiche_societe(socid, mdp, droit)
{
    var interface_societe_win = window.open("/restricted/FicheSociete.php?s=" + socid + "&w=" + mdp + "&droit=" + droit, "FicheSociete", "status=1,scrollbars=1,resizable=1," + centered_param(950, 800));
    interface_societe_win.focus();
};

/**
 * Ouvre une fenêtre sur la fiche société en positionant le scroll
 * pour modifier les liens du produit sélectionné
 *
 * @param int socid Identifiant de la société
 * @param string socpwd Password de la société
 * @param int prodid Identifiant du produit
 */
function modif_lien_produit(socid, socpwd, prodid)
{
    var modif_lien_win = window.open("/restricted/FicheSociete.php?s=" + socid + "&w=" + socpwd + "&droit=on" + '#prod_' + prodid, 'modif_lien_produit_' + socid);
    modif_lien_win.focus();
}
;

/**
 * Ouvre une fenêtre sur la fiche société en positionnant le scroll
 * pour modifier les liens des demandes
 *
 * @param int socid Identifiant de la société
 * @param string socpwd Password de la société
 */
function modif_lien_docDevisOu(socid, socpwd)
{
    var modif_lien_win = window.open("/restricted/FicheSociete.php?s=" + socid + "&w=" + socpwd + "&droit=on#doc_url", 'modif_lien_produit_' + socid, 'status=1, scrollbars=1, resizable=1,' + centered_param(600, 400));
    modif_lien_win.focus();
}
;

function modif_lien_salon(idsalon)
{
    var modif_lien_win = window.open("/private/salon/adminSalon.php?com=editSalon&salon=" + idsalon, 'modif_part', 'status=0, scrollbars=1, resizable=1,' + centered_param(1000, 800));
    modif_lien_win.focus();
}
;

function modif_lien_societe(socid)
{
    var modif_lien_win = window.open("/private/modif_lien_societe.php?socid=" + socid, 'modif_lien', 'status=0, scrollbars=1, resizable=1,' + centered_param(600, 300));
    modif_lien_win.focus();
}
;

function open_window()
{
    var traitement_win = window.open('', 'traitement_win', 'status=0, scrollbars=1, resizable=1,' + centered_param(600, 300));
    traitement_win.focus();
}
;

function check_all(name, state, theform)
{
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].name === name)) {
            theform.elements[i].checked = state;
        }
    }
}
;

function checkSociety(className, state)
{
    var checkboxList = document.getElementsByClassName(className);
    var listLength = checkboxList.length;

    for (var i = 0; i < listLength; i++) {
        if ((checkboxList[i].type === "checkbox")) {
            checkboxList[i].checked = state;
        }
    }
}
;

function check_date(theform)
{
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].name === "ligne_prod") &&
            (theform.elements[i].id != "")) {
            theform.elements[i].checked = 'checked';
        }
    }
}
;

function vider_tout(name, theform, table)
{
    var press_num = "";
    var press_num_id = "";
    var cpt = 0;
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].checked) &&
            (theform.elements[i].name === name)) {
            press_num = press_num + "- " + theform.elements[i].value + "(" + theform.elements[i + 2].value + ")";
            if ((cpt % 4) === 3) {
                press_num = press_num + "\n\
";
            } else {
                press_num = press_num + " ";
            }

            press_num_id = press_num_id + "p" + cpt + "=" + theform.elements[i].value + "&l" + cpt + "=" + theform.elements[i + 2].value + "&";
            cpt++;
        }
    }

    if (press_num != "") {
        if (confirm("Les liens des produits suivants vont etre supprimés : \n" + press_num)) {
            open_window();
            document.find_broken_links_form.params.value = "table=" + table + "&" + press_num_id + "cpt=" + cpt;
            document.find_broken_links_form.action = '/private/modif_lien_produit_vider.php';
            document.find_broken_links_form.target = 'traitement_win';
            document.find_broken_links_form.submit();
        }
    }
    else
        alert("Aucun produit sélectionné.");
}
;

function vider_tout_plus(name, theform, table, lien, id)
{
    var press_num = "";
    var press_num_id = "";
    var cpt = 0;
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].checked) &&
            (theform.elements[i].name === name)) {
            press_num = press_num + "- " + theform.elements[i].value + "(" + theform.elements[i + 2].value + ")";
            if ((cpt % 4) === 3) {
                press_num = press_num + "\n";
            } else {
                press_num = press_num + "\t";
            }

            press_num_id = press_num_id + "p" + cpt + "=" + theform.elements[i].value + "&l" + cpt + "=" + theform.elements[i + 2].value + "&";
            cpt++;
        }
    }
}
;

function vider_tout_salon(name, theform)
{
    var press_num = "";
    var press_num_id = "";
    var cpt = 0;
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].checked) &&
            (theform.elements[i].name === name)) {
            press_num = press_num + "- " + theform.elements[i].value + "(" + theform.elements[i + 2].value + ")";
            if ((cpt % 4) === 3) {
                press_num = press_num + "\n";
            } else {
                press_num = press_num + "\t";
            }

            press_num_id = press_num_id + "p" + cpt + "=" + theform.elements[i].value + "&l" + cpt + "=" + theform.elements[i + 2].value + "&";
            cpt++;
        }
    }

    if (press_num != "") {
        if (confirm("Les liens des salons vont etre supprimés, pas de regrets ? \n" + press_num)) {
            open_window();
            document.find_broken_links_form.params.value = press_num_id + "cpt=" + cpt;
            document.find_broken_links_form.action = '/private/modif_lien_salon_vider.php';
            document.find_broken_links_form.target = 'traitement_win';
            document.find_broken_links_form.submit();
        }
    } else {
        alert("Aucun produit sélectionné.");
    }
}
;

function avertir(name, theform, table)
{
    var press_num = "";
    var press_num_id = "";
    var cpt = 0;
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type === "checkbox") &&
            (theform.elements[i].checked) &&
            (theform.elements[i].name === name)) {
            press_num = press_num + "- " + theform.elements[i].value + "(" + theform.elements[i + 2].value + ")";
            if ((cpt % 4) === 3) {
                press_num = press_num + "\n";
            } else {
                press_num = press_num + "\t";
            }

            press_num_id = press_num_id + "p" + cpt + "=" + theform.elements[i].value + "&l" + cpt + "=" + theform.elements[i + 2].value + "&s" + cpt + "=" + theform.elements[i + 1].value + "&";
            cpt++;
        }
    }

    if (press_num != "") {
        if (confirm("Avertir les annonceurs des produits suivants : \n" + press_num)) {
            open_window();
            document.find_broken_links_form.params.value = press_num_id + "cpt=" + cpt + "&table=" + table;
            document.find_broken_links_form.action = '/private/find_broken_links_avertir.php';
            document.find_broken_links_form.target = 'traitement_win';
            document.find_broken_links_form.submit();
        }
    }
    else
        alert("Aucun produit sélectionné.");
}
;

function societe_ignorer_tout(name, theform)
{
    var pressNum = new Array();
    var formElementCount = theform.elements.length;
    for (var i = 0; i < formElementCount; i++) {
        if ((theform.elements[i].type == "checkbox") && (theform.elements[i].checked)) {
            var element = document.getElementById("btnBlackList_" + theform.elements[i].name + "_" + theform.elements[i].value);
            if ("undefined" !== typeof element) {
                var content = element.onclick.toString().split("{");
                var contentFn = content[1].split("}")[0];
                pressNum.push(getValues(contentFn));
            }
        }
    }

    var pressNumCount = pressNum.length;
    if (pressNumCount > 0) {
        var links = '';
        var cleanUrls = new Array();
        for (var i = 0; i < pressNumCount; i++) {
            var pressNumParamCount = pressNum[i].length;
            cleanUrls[i] = new Array();
            // Y commence à 1 pour ne pas avoir le premier paramètre du tableau.
            for (var y = 1; y < pressNumParamCount; y++) {
                pressNum[i][y] = decodeURIComponent((pressNum[i][y] + '').replace(/\+/g, '%20'));
                cleanUrls[i].push(pressNum[i][y]);
                links += pressNum[i][y] + "\n";
            }
        }

        if (confirm("Les liens des sociétés suivants vont être ignorés : \n" + links)) {
            var y = 0;
            for (var i = 0; i < pressNumCount; i++) {
                var sourceId = pressNum[i][0];
                showProgress(sourceId);
                var addResult;
                var ajax = create_xmlhttp();
                var postdata = 'urls=' + escape(toJsonString(cleanUrls[i]));

                ajax.open('POST', '/private/find_broken_links_blacklist.php', false);
                ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                ajax.send(postdata);
                if (ajax.status == 200) {
                    eval('var addResult=' + ajax.responseText);
                    if (addResult.state) {
                        hideRow(sourceId);
                        y++;
                        if (y == pressNumCount) {
                            window.location.reload(true);
                        }
                    } else {
                        alert('Erreur lors du blacklistage: ' + addResult.error);
                    }

                    hideProgress(sourceId);
                }
            }
        }
    } else {
        alert("Aucune société sélectionnée.");
    }
}
;

/**
 * Supprime un élément de l'affichage. Il s'agit d'un ligne de tableau
 * de lien cassé dans notre cas. Cette fonction est appellée après avoir
 * demander de blacklister des liens.
 * @param string id Identifiant unique de la ligne de tableau.
 */
function hideRow(id)
{
    document.getElementById(id).style.display = 'none';
}
;

/**
 * Ajoute des urls à la blackliste.
 *
 * @param string sourceId Identifiant unique de la ligne source du blacklistage.
 * @param string url Urls à blacklister séparées par des virgules sans espaces.
 */
function addToUrlBlackList(sourceId, urls)
{
    showProgress(sourceId);

    var addResult;
    var ajax = create_xmlhttp();
    urls = urls.split(',');
    var postdata = 'urls=' + escape(toJsonString(urls));
    ajax.open('POST', '/private/find_broken_links_blacklist.php', false);
    ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    ajax.send(postdata);
    if (ajax.status === 200) {
        eval('var addResult=' + ajax.responseText);
        if (addResult.state) {
            hideRow(sourceId);
        } else {
            alert('Erreur lors du blacklistage: ' + addResult.error);
        }

        hideProgress(sourceId);
    }
}
;

/**
 * Affiche un gif annimé de progression pour l'element en cours
 *
 * @param string id Identifiant unique de l'élément source
 */
function showProgress(id)
{
    var progressBox = document.getElementById('progress_' + id);
    var progressImg = document.createElement('img');
    progressImg.id = 'progressImg_' + id;
    progressImg.src = HeadGlobalJsVar_defaultImgDir + '2ai/ajaxProgressGreen.gif';
    progressBox.appendChild(progressImg);
}
;

/**
 * Efface le gif de progression
 *
 * @param string id Identifiant unique de l'élément source
 */
function hideProgress(id)
{
    var progressBox = document.getElementById('progress_' + id);
    var progressImg = document.getElementById('progressImg_' + id);
    progressBox.removeChild(progressImg);
}
;

/**
 * Cré un objet pour les appels ajax en fonction du navigateur
 * sur lequel on se trouve
 */
function create_xmlhttp()
{
    var xmlhttp;
    try {
        xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
    } catch (e) {
        try {
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        } catch (E) {
            xmlhttp = false;
        }
    }
    if (!xmlhttp && typeof XMLHttpRequest != 'undefined') {
        xmlhttp = new XMLHttpRequest();
    }

    return xmlhttp;
}
;

function saveDate(iddate, idsoc)
{
    var ajax = create_xmlhttp();
    var date = document.getElementById(iddate).value;
    ajax.open('GET', '/private/ajax.DerniereMAJContenu.php?idsoc=' + idsoc + '&date=' + date, false);
    ajax.send();
    if (ajax.status === 200) {
        if (ajax.responseText === '') {
            document.getElementById(iddate).style.backgroundColor = '#EEEEEE';
        } else {
            alert(ajax.responseText);
        }
    }
}
;
