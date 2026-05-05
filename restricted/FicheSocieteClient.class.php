<?php
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/AbstractFicheSociete.class.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/afficheNewProduct.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/const/input.const.php";

/**
 * Classe FicheSocieteClient
 *
 * classe décrivant la fiche société coté client. \n
 * Notes: <br>
 * 1
 * Toute méthode du type getHtml_Xxx() doit être déclarée (à vide ou non) dans la classe mère et rajoutée dans la méthode
 * getHtml() de la classe mère.
 * La méthode getHtml() peut être redéfinie ici si on désire utiliser un ordre d'appel différent que celui défini
 * dans la classe mère
 *
 */
class FicheSocieteClient extends AbstractFicheSociete {

    var $largeurPage = "950";

    public function __construct($s, $w, $accueil = FALSE)
    {
        $this->droit = '';
        $this->profil = 'CLIENT';
        $this->larg_tab = 900;
        $this->larg_def = 430;

        parent::AbstractFicheSociete($s, $w, $accueil);
		//Si la société a un nbre de produit limité, on les réorganise
		foreach ($this->produits as $id_produit=>$p) { // removing empty and unvalidated new product
			if ($p['VisibleEnLigne']=='0' || $p['Profil'] == 'STAG') {
				if (isset($this->produitsAvantModif[$id_produit]) &&  $this->produitsAvantModif[$id_produit]['VisibleEnLigne']!='0') {
					$this->produits[$id_produit] = $this->produitsAvantModif[$id_produit];
				} else {
                    unset($this->produits[$id_produit]);
				}
			}
		}
		// Librairie Json utilisée pour la mise à jour du contact modif fiche en ajax
        $this->addComplementHeadJs('/scripts/json.js');
    }

    /*
     * retourne le code html spécifique à droit client de la partie HEAD du document html
     * (méthode appellée par getHtmlHead de la classe mère)
     */
    public function getSpecificHtmlHead()
    {
        //gestion des arrondis de certaines div
        $divArr = new divArrondie(array('divProduits',
                                        'divContactComm',
                                        'divContactPress',
                                        'divAnnonceurDegrade'));
        $divArr->getHtmlHead();
    }

    public function getHtml_Manufacturer()
    {
		if($this->FabriRevend=="Fabricant/Revendeur") {
?>
		<div style="width:880px;">
        	<p style="text-align:justify;color:#FFFFFF;font-weight: bold;">
				<?=Translate(1755,$this->l)?>
			</p>
		</div>
<?php
		}
    }

    /**
     * Retourne la petite phrase "listing de vos produits..."
     *
     * @return string (code html)
     */
    public function getHtml_TitreListe()
    {
?>
        <div align="left">
            <font color="#FFFFFF"><i><?=Translate(475,$this->l)?></i></font>
        </div>
<?php
    }

    public function getHtml_ServiceImpossible()
    {}

    public function getHtml_ServiceImpossiblePDF()
    {
        return("");
    }

    public function getHtml_BarreTitre()
    {
        $tab_langues = $this->tab_langues;
        $larg_tab = $this->larg_tab;
        $larg_def = $this->larg_def;

        $out = "
        <tr><td>
            <table     cellspacing='0'
                    cellpadding='0'
                    style='    border-top:1px solid #C0C0C0;
                            width:" . $larg_tab . "px;'>
                <tr>
                    <td class='barreTitre'
                        style='    width:40px;
                                background-color:#F8F8F8;
                                border-left:1px solid #C0C0C0;
                                border-right:1px solid #C0C0C0;'>" . limite(Translate(1069,$tab_langues[0]),8) . "</td>
                    <td class='barreTitre'
                        style='    width:180px;
                                border-right:1px solid #C0C0C0;'>" . Translate(406,$tab_langues[0]) . "</td>
                    <td class='barreTitre'
                        style='    border-right:1px solid #C0C0C0;'>" . translate(566,$tab_langues[0]) . "</td>
                    <td class='barreTitre'
                        style='    width:90px;
                                border-right:1px solid #C0C0C0;'>" . translate(1270,$tab_langues[0]) . "</td>
                    <td class='barreTitre'
                        style='    width:90px;
                                border-right:1px solid #C0C0C0;'>" . Translate(1070,$tab_langues[0]) . "</td>
                    <td class='barreTitre'
                        style=' width:90px;
                                border-right:1px solid #C0C0C0;'>" . Translate(27,$tab_langues[0]) . "</td>
                    <td style='    width:75px;
                                border-right:1px solid #C0C0C0;
                                background-color:#F8F8F8;'>&nbsp;</td>
                </tr>
            </table>

        </td></tr>";
        return $out;
    }

    /**
     * Retourne code html du lien permettant d'ajouter un nouveau produit
     *
     * @return string (code html)
     */
    public function getHtml_RajouterProduit($helpzone = NULL)
    {
?>
        <table border="0" cellpadding="0" cellspacing="0" style="width:900px;">
            <tr>
                <td colspan="4" align="center" bgcolor="#F8F8F8"><br/><?php
                    if (!Permissions::getPermission('CAN_UPDATE_BACK_OFFICE', $this->societe['StatutCom']) && !isVeUser($this->w)) {
?>
                        <input type='button' name='suppr' value="<?=Translate(672,$this->l)?>" onclick='popup_degrade();' style="cursor:pointer;font-weight:bold;font-size:14px"/>
<?php
                    } else {
?>
                        <input type='button' name='suppr' value="<?=Translate(672,$this->l)?>" onclick='ajout_produit(1);' style="cursor:pointer;font-weight:bold;font-size:14px"/><?php
                    }
?>
                    <br/><br/>
                </td>
            </tr>
        </table>
<?php
    }

    /*
    *    Affiche le code HTML de la photo
    *    redéfinie par FicheSocieteClient
    */
    public function getHtml_PhotoProduit($id_prod)
    {
		if($this->chrono) {
            $this->chrono->marque("debut de getHtml_PhotoProduit($id_prod)");
        }

        $id_site = $this->SITE_ID;
        $date_crea = $this->produits[$id_prod]['DateCrea'];
        $date_maj = $this->produits[$id_prod]['DateMAJ'];
        $mod = $this->modificationsProduits[$id_prod]['ModifImage'];
        $type = 'Modification';
        $langue = $this->l;
        $droit = $this->droit;
?>
        <TABLE border="0" cellpadding="0" cellspacing="0">
            <TR>
                <TD  width="1" height="1"><IMG border="0" src='/images_<?=$id_site?>/2ai/c-1.gif' alt=''></TD>
                <TD  style='background-image: url(/images_<?=$id_site?>/2ai/c-2.gif)' width='150'></td>
                <TD  width="1" height="1"><img border=0 src='/images_<?=$id_site?>/2ai/c-3.gif' alt=''></td>
            </TR>
            <TR height='150'>
                <TD style='background-image: url(/images_<?=$id_site?>/2ai/c-8.gif)'></td>
                <TD align="center" valign="middle">
<?php
                    if ($this->chrono) {
                        $this->chrono->marque("etape 1 de getHtml_PhotoProduit($id_prod)");
                    }

                    $url_image = $this->getUrlImageProduit($id_prod);
                    if($this->chrono) {
                        $this->chrono->marque("etape 2 de getHtml_PhotoProduit($id_prod)");
                    }

                    $onClick = "onClick=\"showLightbox(this,document.getElementById('img_" . $id_prod . "').src.replace(/photo-p/,'photo-g')); return false; \"";
?>
                    <img     border=0
                            name="img_<?=$id_prod?>"
                            id="img_<?=$id_prod?>"
                            src='<?=$url_image?>?<?=rand(0,100)?>'
                            style="cursor:pointer"
                            <?=$onClick?>>
                    <div>
                        <?=afficheNewProduct($this->produits[$id_prod]['NewProduct'],$this->l,$this->SITE_ID)?>
                    </div>
<?php
                    if ($this->chrono) {
                        $this->chrono->marque("etape 3 de getHtml_PhotoProduit($id_prod)");
                    }
?>
                </td>
                <td style='background-image: url(/images_<?=$id_site?>/2ai/c-4.gif)'></td>
            </tr>
            <tr>
                <td height="1" width="1" ><img border=0 src='/images_<?=$id_site?>/2ai/c-7.gif' alt=''></td>
                <td style='background-image: url(/images_<?=$id_site?>/2ai/c-6.gif)'></td>
                <td height="1" width="1"><img border=0 src='/images_<?=$id_site?>/2ai/c-5.gif' alt=''></td>
            </tr>
        </table>
<?php
		if ($this->chrono) {
            $this->chrono->marque("fin de getHtml_PhotoProduit($id_prod)");
        }

    }

}

?>
