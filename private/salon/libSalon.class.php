<?php

include_once Application::getPathBeginning() . '/private/salon/Salon.class.php';
include_once Application::getPathBeginning() . '/const/salon.const.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibDate.class.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibCountry.class.php';
include_once Application::getPathBeginning() . '/restricted/restricted_auth.fun.php';
include_once Application::getPathBeginning() . '/private/GestionLog.class.php';
include_once Application::getPathBeginning() . '/restricted/helpZone/helpZoneAffichage.class.php';
include_once(Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementCompany.class.php');

/**
 * Classe de librairies de fonction backOffice sur les salons
 */
define("maxsearch", 20); // Limit the pagination to 20 exhibitors per page default, numbers can be change.
define("numPageNo", 3); // Limit the number of pages user can see at one go, currently is 3.

class libSalon
{

    public $objGlobal;
    protected $errorString;
    public $args;
    public $l;
    public $helpzone2;
    public $helpzone3;
    public $bhelpfirst;
    public $totalListeSalon;

    public function __construct()
    {
        global $__GLOB__;
        $this->objGlobal = $__GLOB__;
        $this->args = ($_SERVER['REQUEST_METHOD'] == 'POST') ? $_POST : $_GET;
        $this->l = new GestionLog();
        $this->l->init('/salons/' . date('Y-m-d') . '.txt', 'Weekly', 'a'); //c'est assez important pour un 'Permanent'
        $this->helpzone2 = new helpZoneAffichage("adminsalon", "colonne1", "1px solid red");
        $this->helpzone3 = new helpZoneAffichage("adminsalon", "colonne3", "1px solid red");
        $this->bhelpfirst = true;
    }

    public function getErrorString()
    {
        return $this->errorString;
    }

    ///////////////////////////////////////////////////////////////////////////////////////
    //////////////////////     Gestion des catégories salon   /////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////
    /**
     * Retourne la liste de tous les salons d'une categorie salon
     * @param int idCatSalon Id de la catégorie (champ CatSalon.ID <> Salon.IdCatSalon)
     * @param int $annee Si positionnée, ne retourne que les salon débutant cette année
     * @param boolean $onlyIds So positionné a false (defaut) retourne un tableau d'objets Salon initialisés sinon, retourne un tableau d'ID
     * @return array
     */
    public function getListeSalon($idCatSalon, $annee = FALSE, $onlyIds = FALSE)
    {
        $sqlWhere = array();
        //préparation de la requete
        if ($idCatSalon !== FALSE) {
            $sqlWhere[] = ' idCatSalon=' . $idCatSalon;
        }
        if ($annee !== FALSE) {
            $sqlWhere[] = ' year(dateDebut)=' . (int) $annee;
        }
        if (count($sqlWhere) == 0) {
            $sqlWhere[] = 1;
        }
        $query = 'SELECT c.ID FROM Salon c WHERE ' . implode(' AND ', $sqlWhere) . ' ORDER BY dateDebut DESC';

        $res = mysql_load_balanced_query($query);

        $arrReturn = array();
        //préparation du resultat de la fonction
        while ($row = mysql_fetch_assoc($res)) {
            if (!$onlyIds) {
                $salon = new Salon();
                $salon->init($row['ID']);
                $arrReturn[] = $salon;
            } else {
                $arrReturn[] = $row['ID'];
            }
            unset($salon);
        }
        return $arrReturn;
    }

    /**
     * Retourne la liste de tous les salons online ou juste d'une catégorie de salon si idCatSalon != false
     * @param int idCatSalon Id de la catégorie (champ CatSalon.ID <> Salon.IdCatSalon)
     * @param string $zoneGeo
     * @param string $orderBy
     * @param int $s id société
     * @param bool $like
     * @return array
     */
    public function getListeOnlineSalon($idCatSalon, $zoneGeo, $orderBy = '', $s = FALSE, $like = FALSE, $country = FALSE, $dateDetail = FALSE)
    {
        //initialisation
        $startDate = $dateDetail . '-01';
        $extractDate = explode("-", $dateDetail);
        $endDate = LibDate::getDatePlusOneMonth($extractDate[0], $extractDate[1]);
        $where = $join = array();
        //CAT20090304 demande orale Tino: recherche exacte, puis si aucun résultat: recherche large
        //dans le cas d'une recherche par nom de salon : si on a des résultats pour le like EXACT, on fait une recherche exacte
        if ($like !== FALSE) {
            $query = "	SELECT count(S.ID) as nb
						FROM Salon S
						WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
						  AND S.nom LIKE '%" . trim(addslashes($like)) . "%'
						  AND dateFin >= '" . date('Y-m-d') . "'";
            $res = mysql_load_balanced_query($query);
            $lig = mysql_fetch_assoc($res);
            $rechercheExacte = true;
            if ($lig['nb'] == 0)
                $rechercheExacte = false;
        }

        if ($country !== FALSE) {
            $sql = "	SELECT count(S.ID) as nb
						FROM Salon S
						LEFT JOIN common.Country C ON C.ID=S.pays
						WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
						  AND C.ID = '" . $country . "'
						  AND dateFin >= '" . date('Y-m-d') . "'";
            $res = mysql_load_balanced_query($sql);
            $lig = mysql_fetch_assoc($res);
            $countrySearch = true;
            if ($lig['nb'] == 0)
                $countrySearch = false;
        }

        if ($dateDetail !== FALSE) {
            $sql = "	SELECT count(S.ID) as nb
						FROM Salon S
						LEFT JOIN common.Country C ON C.ID=S.pays
						WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
						  AND dateDebut >= '" . $startDate . "' AND dateDebut < '" . $endDate . "'
						  AND dateFin >= '" . date('Y-m-d') . "'";
            $res = mysql_load_balanced_query($sql);
            $lig = mysql_fetch_assoc($res);
            $dateSearch = TRUE;
            if ($lig['nb'] == 0)
                $dateSearch = false;
        }

        //construction des complements de requete
        if ($idCatSalon !== FALSE) {
            $where[] = ' AND idCatSalon=' . (int) $idCatSalon;
        }

        if ($s !== FALSE) {
            $where[] = ' AND SP.refSociete=' . $s;
            $join[] = 'INNER JOIN SalonParticipation SP ON SP.idSalon = S.ID';
        }

		if (mb_strlen($orderBy, PROJECT_CHARSET) == 0) {
			$orderBy = 'dateDebut ASC';
		}

        if ($like !== false) {
            if ($rechercheExacte) {
                $where[] = " AND S.nom LIKE '%" . addslashes($like) . "%' ";
            } else {
                $where[] = " AND ( S.nom LIKE '%" . implode("%' OR S.nom LIKE '%", explode(" ", addslashes($like))) . "%' )";
            }
        }
        if ($country !== false) {
            $where[] = " AND C.ID = '" . $country . "' ";
        }
        if ($dateDetail !== false) {
            $where[] = " AND S.dateDebut >= '" . $startDate . "' AND dateDebut < '" . $endDate . "' ";
        }
        $join = array_unique($join);
        //requete
        $query = "SELECT S.ID,C.C_" . $this->objGlobal->GetVar('l') . " as NomPays
					FROM Salon S
					LEFT JOIN common.Country C ON C.ID=S.pays
					" . implode('', $join) . "
					WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
					  " . implode(' ', $where) . "
					  AND dateFin >= '" . date('Y-m-d') . "'
					ORDER BY " . $orderBy;
        $this->objGlobal->NoteDebug->Comment('Requète :' . $query);
        $res = mysql_load_balanced_query($query);
        $arrReturn = array();

        while ($row = mysql_fetch_assoc($res)) {
            $salon = new Salon();
            $salon->init($row['ID']);
            $arrReturn[] = $salon;
            unset($salon);
        }

        return $arrReturn;
    }

    /**
     * Recupere la liste des salon en Doublon.
     *
     * @param type $searchParams Les parametres de recherches.
     * @return Array
     */
    private function _getListeSalonDuplicates($searchParams){
        $search = addslashes(str_replace(' ', '%', $searchParams['searchName']));

        if (isset($searchParams['page'])) {
            $start = (($searchParams['page'] - 1) * maxsearch);
        } else {
            $start = 0;
        }

        $getSalonsQuery = "SELECT GROUP_CONCAT(sn.nom) AS duplicates, sa.*,"
                . "C.C_" . $this->objGlobal->GetVar('l') . "
        FROM Salon sa
        LEFT JOIN SalonParticipation sp ON sp.idSalon = sa.ID
        LEFT JOIN common.Country C ON C.ID=sa.pays
        INNER JOIN Salon sn ON sn.ID <> sa.ID
            AND (sn.dateDebut = sa.dateDebut OR sn.dateFin = sa.dateFin)
            AND sn.pays = sa.pays AND sn.online = sa.online
        WHERE
            sa.dateFin >= CURDATE()
        GROUP BY
            sa.ID
        ORDER BY sa.dateDebut DESC";

        $getSalonsResult = mysql_load_balanced_query($getSalonsQuery);

        $arrReturn = array();
        if (FALSE !== $getSalonsResult) {
            while ($row = mysql_fetch_assoc($getSalonsResult)) {
                $salon = new Salon();
                $salon->hydrate($row);

                // separate duplicates (result of GROUP_CONCAT) and save into array
                $duplicates = array_unique(explode(",", $row['duplicates']));
                $name = $row['nom'];
                $names = explode(" ", $name);
                // check every word of an exhibition name if found in another exhibition name (result of GROUP_CONCAT)
                // save to $arrReturn and get out of loop to avoid redundancies of objects
                foreach ($names as $nam) {
                    foreach ($duplicates as $dup) {
                        $dupeWords = explode(" ", $dup);
                        foreach ($dupeWords as $dupew) {
                            if (strtolower($dupew) === strtolower($nam)) {
                                $arrReturn[] = $salon;
                                break 3;
                            }
                        }
                    }
                }
                unset($salon);
            }
        }

        $this->totalListeSalon = count($arrReturn);
        $dupArray = array();
        $n = $start;

        for ($i = 0; $i < maxsearch; $i++) {
            if ($n < $this->totalListeSalon) {
                $dupArray[$i] = $arrReturn[$n];
                $n++;
            }
        }
        return $dupArray;
    }

    public function getListeSalonBySearch($searchParams)
    {
        // Cas de la recherche de doublons.
        if (isset($searchParams['searchDuplicates']) && $searchParams['searchDuplicates'] === '1') {
            return $this->_getListeSalonDuplicates($searchParams);
        }

        $search = addslashes(str_replace(' ', '%', $searchParams['searchName']));
        $addq = array();
        $addJoin = " ";
        $addGroupConcat = " ";

        if (strlen($search) > 0) {
            $addq[] = "sa.nom LIKE '%$search%'";
        }

        if ($searchParams['searchStatus'] !== '99' && !is_null($searchParams['searchStatus'])) {
            // Si le filtre de la recherche est sur les salons "online" ou "Visible en ligne".
            if (TRUE === in_array($searchParams["searchStatus"], array('-1', '-3'))) {
                $addq[] = "sa.dateFin > '" . date('Y-m-d') . "'";
            }

            // Cas particulier pour le filtre sur les salons "Visible en ligne".
            if ($searchParams['searchStatus'] === '-3') {
                $addq[] = "(sa.online=" . SALON_STATUS_ONLINE . " OR sa.online=" . SALON_STATUS_DATEVALIDATING . ")";
            } else {
                $addq[] = "sa.online=" . (int) $searchParams['searchStatus'];
            }
        }

        if (isset($searchParams['searchIdGroup']) && (int)$searchParams['searchIdGroup'] > 0) {
            $addq[] = 'sa.idGroup=' . (int)$searchParams['searchIdGroup'];
        }

        if (isset($searchParams['searchLogoExists'])) {
            $addq[] = 'sa.logoExists=' . (int) $searchParams['searchLogoExists'];
            $addq[] = 'sa.dateFin >= CURDATE()';
        }

        if (isset($searchParams['searchDuplicates']) && $searchParams['searchDuplicates'] === '1') {
            $addGroupConcat = ", sa.nom, GROUP_CONCAT(sn.nom) AS duplicates ";
            $addJoin = " INNER JOIN Salon sn ON sn.ID <> sa.ID
                                AND (sn.dateDebut = sa.dateDebut OR sn.dateFin = sa.dateFin)
                                AND sn.pays = sa.pays AND sn.online = sa.online";
            $addq[] = "sa.dateFin >= CURDATE()"
                        . "AND ( sa.nom LIKE CONCAT('%', sn.nom, '%') "
                        . "OR sn.nom LIKE CONCAT('%',sa.nom, '%')) "
                        . "AND sa.online <> 0";
        }

        if (isset($searchParams['page'])) {
            $start = (($searchParams['page'] - 1) * maxsearch);
        } else {
            $start = 0;
        }

        if (count($addq) === 0) {
            $addq = array('1');
        }

        //paramètre de tri
        switch ($searchParams["triSelon"]) {
            case "alpha_nom_salon_asc":
                $orderBy = "sa.nom ASC";
                break;
            case "date_fin_desc":
                $orderBy = "sa.dateFin DESC";
                break;
            case "date_fin_asc":
                $orderBy = "sa.dateFin ASC";
                break;
            case "nb_exposants_desc":
                $orderBy = "COUNT(sp.idSalon) DESC";
                break;
            case "date_debut_desc":
                $orderBy = "sa.dateDebut DESC";
                break;
            default:
                $orderBy = "sa.dateDebut ASC";
                break;
        }

        // Salons à renouveller.
        if ($searchParams['toRenew']) {
           $query = 'SELECT idGroup, MAX(dateFin)
                                FROM Salon
                                WHERE online <> ' . SALON_STATUS_ABANDON . '
                                GROUP BY idGroup
                                HAVING MAX(dateFin) < CURDATE()';
            $res = mysql_load_balanced_query($query);
            $this->totalListeSalon = mysql_num_rows($res);

            $sql = 'SELECT ID
                        FROM Salon
                        WHERE
                        (idGroup,dateFin)  IN (
                            SELECT idGroup, MAX(dateFin)
                            FROM Salon
                            GROUP BY idGroup
                            HAVING MAX(dateFin) < CURDATE()
                        )
                        AND online <> ' . SALON_STATUS_ABANDON . '
                        LIMIT ' . $start . ',' . maxsearch;
        } else {
            $query = "SELECT
                        sa.ID" . $addGroupConcat . "
                     FROM
                        Salon sa
                     LEFT JOIN SalonParticipation sp ON sp.idSalon = sa.ID ";

            $query .= $addJoin . "
                     WHERE
                        " . implode(' AND ', $addq) . "
                     GROUP BY
                        sa.ID
                     ORDER BY " . $orderBy;

            $res = mysql_load_balanced_query($query);
            $this->totalListeSalon = mysql_num_rows($res);

            $sql = "SELECT
                        sa.ID" . $addGroupConcat . "
                     FROM
                        Salon sa
                     LEFT JOIN SalonParticipation sp ON sp.idSalon = sa.ID ";

            $sql .= $addJoin . "
                     WHERE
                        " . implode(' AND ', $addq) . "
                     GROUP BY
                        sa.ID
                     ORDER BY " . $orderBy . '
                     LIMIT ' . $start . ',' . maxsearch;
        }

        $rs = mysql_load_balanced_query($sql);

        if ($rs === FALSE) {
            die("ERREUR MYSQL: " . mysql_error());
        }

        $arrIds = array();
        while ($row = mysql_fetch_assoc($rs)) {
            $arrIds[] = $row['ID'];
        }

        $getSalonsQuery = "SELECT
                                sa.ID,sa.refFiche,sa.nom,sa.online,sa.zoneGeo,sa.MAJ,sa.dateDebut,sa.dateFin,sa.idCatSalon,sa.pays,sa.ville,sa.idGroup,sa.logoExists,
                                C.C_Fr,C.C_En,C.C_Es,C.C_It,C.C_De
                            FROM Salon sa
                            LEFT JOIN common.Country C ON C.ID=sa.pays
                            LEFT JOIN SalonParticipation sp ON sp.idSalon = sa.ID
                            WHERE sa.ID IN ( " . implode(", ", $arrIds) . " )
                            GROUP BY sa.ID
                            ORDER BY " . $orderBy . ";";

        $getSalonsResult = mysql_load_balanced_query($getSalonsQuery);

        $arrReturn = array();
        if (FALSE !== $getSalonsResult) {
            while ($row = mysql_fetch_assoc($getSalonsResult)) {
                $salon = new Salon();
                $salon->hydrate($row);
                $arrReturn[] = $salon;
                unset($salon);
            }
            unset($salon);
        }

        return $arrReturn;
    }

    /**
     * Affiche la liste des salon d'une categorie salon
     * @param int idCatSalon Id de la catégorie (champ CatSalon.ID <> Salon.IdCatSalon)
     * @return string Code HTML
     */
    public function calculatePage($searchParams)
    {
        $curPage = $searchParams['page'];
        $totalListe = $this->totalListeSalon;
        $pageNeeded = ceil($totalListe / maxsearch);
        $html = '';
        if ($pageNeeded > 1) {
            $url = '<a class="nav" href="/private/salon/adminSalon.php?com=search';
            foreach ($searchParams as $key => $values) {
                $url.='&' . $key . '=' . $values;
            }
            $url.='">';
            $i = $curPage;
            $pages = array();
            for ($r = 1; $r <= numPageNo; $r++) {
                $pages[] = -1;
            }
            //Using modulus I can place the the page position to its rightful place. Number of positions depend on numPageNo
            $p = $i % numPageNo;
            $filled = false;
            for ($k = 1; $k <= numPageNo; $k++) {
                if ($p == 0) {
                    $pages[numPageNo] = $i;
                    break;
                }
                if ($filled) {
                    $pages[$k] = $pages[$k - 1] + 1;
                }
                if ($k == $p) {
                    $pages[$k] = $i;
                    $filled = true;
                }
            }
            $counter = 0;
            for ($k = 1; $k <= numPageNo; $k++) {
                if ($pages[$k] == -1)
                    $counter++;
            }
            for ($r = 0; $r < $counter; $r++) {
                $pages[$r + 1] = $i - ($counter - $r);
            }
            //Calculate previous page by just taking postion 1 to minus one page
            $previousPageNo = $pages[1] - 1;
            $previous = '';
            if ($previousPageNo > 0) {
                $rep = "page=" . $previousPageNo;
                $src = "page=" . $searchParams['page'];
                $pUrl = $url;
                $previous = str_replace($src, $rep, $pUrl) . 'Previous...&nbsp</a>';
            }
            //Calculate next page using postion 3 added with another page
            $nextPageNo = $pages[numPageNo] + 1;
            $next = '';
            if ($nextPageNo <= $pageNeeded) {
                $rep = "page=" . $nextPageNo;
                $src = "page=" . $searchParams['page'];
                $pUrl = $url;
                $next = str_replace($src, $rep, $pUrl) . '...Next</a>';
            }
            $html.='<div class="pages">
    				<span style="color:red;font-weight:bold;">Displaying page ' . $curPage . ' out of ' . $pageNeeded . ' pages</span><br/>' . $previous;

            foreach ($pages as $key => $values) {
                if ($values <= $pageNeeded && $values > 0) {
                    $rep = "page=" . $values;
                    $src = "page=" . $searchParams['page'];
                    $pUrl = $url;
                    if ($values == $curPage) {
                        $pUrl = str_replace($src, $rep, $pUrl) . $values . ' &nbsp</a>';
                        $html.=str_replace('<a', '<a style="color:blue;" ', $pUrl);
                    } else {
                        $html.=str_replace($src, $rep, $pUrl) . $values . ' &nbsp</a>';
                    }
                }
            }
            $html.=$next . '</div>';
        }
        unset($pages);
        return $html;
    }

    public function getHtmlListeSalon($searchParams, &$pageTitle, &$pageSubTitle)
    {
        $codeHtml = '';
        if ($searchParams === FALSE) {
            //initialisation
            //titre
            $pageTitle = 'Gestion des salons de la catégorie "' . $catSalon->{'nom' . $langue} . '"';
            if (!isset($this->args['annee']))
                $annee = date('Y');
            elseif ($this->args['annee'] == 'NC')
                $annee = 0;
            else
                $annee = (int) $this->args['annee'];

            $this->args['annee'] = $annee;
            //sous-titre
            $pageSubTitle = "Voici la liste des salons ";
            if ($annee > 0) {
                $pageSubTitle .= "pour l'année $annee";
            } else {
                $pageSubTitle .= "dont la date de début n'est pas valide";
            }

            $pageSubTitle .= ' (' . count($listeSalon) . ')';
            // Recupere la liste des salons a afficher
            $listeSalon = $this->getListeSalon($idCatSalon, $annee);
            $countListeSalon = count($listeSalon);

            // Mini menu en haut de la liste : nouveau salon + pagination par année
            $codeHtml.= $this->getHtmlMenuListSalon($idCatSalon);
            // Bouton ajouter un salon
            $codeHtml .= '
                <button onclick="document.location.href=\'adminSalon.php?com=addSalon&amp;catSalon=' . $idCatSalon . '\';"
                        style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; margin-bottom: 30px; margin-top:20px; width: 250px;">
                    <img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/contact/plus.png"/>
                    <span style="vertical-align: middle;"> Créer un nouveau salon</span>
                </button>';
            $msgNoResult = 'Aucun salon n\'existe pour cette année.';
        } else {
            $listeSalon = $this->getListeSalonBySearch($searchParams);
            $countListeSalon = count($listeSalon);

            // ticket 3791
            // solution simple on traite l'existance de l'image du salon lors de la récupération des salons.
            // A condition qu'on ai bien 'searchLogoExists' à 0
            if (array_key_exists('searchLogoExists', $searchParams) && (($searchParams['searchLogoExists'] === '0') || ($searchParams['searchLogoExists'] === 0))) {
                $pathG = '/home/dirind/www/' . $this->objGlobal->SITE_NAME() . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-g/W';
                $pathP = '/home/dirind/www/' . $this->objGlobal->SITE_NAME() . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-p/W';
                $pathPP = '/home/dirind/www/' . $this->objGlobal->SITE_NAME() . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-pp/W';
                $ext = '.gif';

                $tabListeId = array();
                foreach ($listeSalon as $idx => $salon) {
                    $ID = $salon->__get('ID');
                    $exists = file_exists($pathG . $ID . $ext) || file_exists($pathP . $ID . $ext) || file_exists($pathPP . $ID . $ext);
                    if ($exists) {
                        unset($listeSalon[$idx]);
                        $tabListeId[] = $ID;
                    }
                }

                if (count($tabListeId) > 0) {
                    $query = 'UPDATE Salon SET logoExists = 1 WHERE ID IN (' . implode(', ', $tabListeId) . ');';
                    mysql_load_balanced_query($query);
                }
            }

            $currentNum = ($searchParams['page']) * maxsearch < $countListeSalon ? $countListeSalon : ($searchParams['page']) * maxsearch;
            $currentNum = $currentNum > $this->totalListeSalon ? $this->totalListeSalon : $currentNum;

            if ($searchParams['toRenew']) {
                $pageTitle = 'Salons à renouveler (' . $currentNum . '/' . $this->totalListeSalon . ')';
            } else {
                $pageTitle = 'Résultat de recherche (' . $currentNum . '/' . $this->totalListeSalon . ')';
            }

            $msgNoResult = 'Aucun salon ne correspond à votre recherche';
        }

        $tabLangue = array('Fr', 'En', 'Es', 'De', 'It');
        foreach ($tabLangue as $langue) {
            ${'urlImgFlag' . $langue} = 'https://' . make_url_site($this->objGlobal->getVar("l"), 'img')
                    . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/flag-' . $langue . '.gif';
        }

        // Bouton ajouter un salon
        $codeHtml .= '
		<button onclick="document.location.href=\'adminSalon.php?com=addSalon&amp;catSalon=' . $idCatSalon . '\';"
				style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; margin: 30px 0; width: 250px;">
			<img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/contact/plus.png"/>
			<span style="vertical-align: middle;"> Créer un nouveau salon</span>
		</button>';

        if (count($listeSalon) == 0) {
            $codeHtml .= '<table class="salon"><tr class="dark"><td>' . $msgNoResult . '</td></tr></table>';
        }

        //**************Calculating the number of page needed********************//
        if ($searchParams == TRUE) {
            $calculatePageHTML = $this->calculatePage($searchParams);
            $codeHtml .= $calculatePageHTML;
        }

        if (!isset($searchParams['page']) || $searchParams['page'] < 1) {
            $searchParams['page'] = 1;
        }

        $firstElement = ($searchParams['page']-1) * maxsearch;
        $lastElement = maxsearch;
        for ($i = 0; $i < $lastElement && $i < $countListeSalon; $i++) {
            $salon = $listeSalon[$i];

            // TrClass
            $trClass = (($flag++ % 2) == 0) ? 'dark' : 'light';
            // OnlineClass
            $onlineClass = 'offline';
            switch ($salon->online) {
                case SALON_STATUS_ONLINE:
                    if (strtotime($salon->dateFin) >= strtotime(date("Y-m-d")))
                        $onlineClass = 'online';
                    break;

                case SALON_STATUS_DATEVALIDATING:
                    if (strtotime($salon->dateFin) > strtotime(date("Y-m-d")))
                        $onlineClass = 'dateValidating';
                    break;

                case SALON_STATUS_ABANDON:
                    $onlineClass = 'abandon';
                    break;
            }

            $linkEdit = '
				<a href="adminSalon.php?com=editSalon&amp;salon=' . $salon->ID . '">
					<img 	src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/loupe.gif"
							border="0"
							alt="editer"/>
				</a>';

            $linkDelete = '
				<img 	src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/corbeille.gif"
						border="0"
						alt="supprimer"
						onclick="if(confirm(\'Etes-vous sûr(e) de vouloir supprimer ce salon ?\nNormalement cette procédure ne doit pas être utilisée, il faut passer le salon en statut abandon. \')){clicPoubelle(' . $salon->ID . ');}"
						style="cursor:pointer;"/>';

            $linkCopy = '
				<a 	onclick="return checkLatest(this.href,' . $salon->idGroup . ',' . $salon->ID . ');"
					href="adminSalon.php?com=copySalon&amp;origin=' . $salon->ID . '">
					<img src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/contact/plus.png"
							border="0"
							alt="nouveau"/>
				</a>';

            $traduction = array('Fr' => 0, 'En' => 0, 'Es' => 0, 'De' => 0, 'It' => 0);
            $strTraduction = '';
            foreach ($tabLangue as $langue) {
                if (mb_strlen($salon->{'lienWeb' . $langue}, PROJECT_CHARSET) > 0)
                    $traduction[$langue] ++;
                if (mb_strlen($salon->{'description' . $langue}, PROJECT_CHARSET) > 0)
                    $traduction[$langue] ++;
                if ($traduction[$langue] > 0)
                    $strTraduction .= '<img src="' . ${'urlImgFlag' . $langue} . '" border="0" alt="langage"/>&nbsp;';
            }

			$nbNom = $this->getHtmlNbSalonsIdentiques($salon, 'nom');
			$nom = str_replace(array('&', '&amp;'), '&amp;', $salon->nom);
			$nbLien = $this->getHtmlNbSalonsIdentiques($salon, 'lienWeb_Trad', $this->objGlobal->getVar('l'));
			$lien = str_replace(array('&', '&amp;'), '&amp;', $salon->lienWeb_Trad[$this->objGlobal->getVar('l')]);
			if (mb_substr_count($lien,"http://", PROJECT_CHARSET) < 1 && ($lien)) {
				$lien = "http://" . $lien;
			}

            if ($lien) {
                $lien = '<a href="' . str_replace(' ', '+', $lien) . '" onclick="test_url(\'' . $lien . '\'); return false" >' . $lien . '</a>' . $nbLien;
            }

            $codeHtml .= '<table class="salon" >
                <col width="10px"/>
                <col width="*" />
                <col width="10px" />
                <tr class="' . $trClass . '" style="height:25px">
                    <td rowspan="2" class="' . $onlineClass . ' bordD" >';
            if (isset($this->helpzone3) && $this->bhelpfirst) {
                $codeHtml .= '<div ' . $this->helpzone3->inTheBalise() . 'style="height:110px;width:7px;position:relative;"' . ' >';
            }
            $codeHtml .= '&nbsp;';
            if (isset($this->helpzone3)) {
                $codeHtml.= '</div >';
            }
            $codeHtml .= '</td>
                    <td class="bord">
                        <div style="float:right; width:100px; text-align:right;">
                            IdSalon :
                            ' . $salon->ID . '
                            <br/>
                            IdGroup :
                            <a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/private/salon/adminSalon.php?com=search&amp;searchIdGroup=' . $salon->idGroup . '">
                                ' . $salon->idGroup . '
                            </a>
                        </div>
                        <div style="float:left; width:100px; text-align:left;">' . $this->getHtmlNbAnnonceursParticipants($salon) . '&nbsp;</div>
                        <span style="font-size:14px; font-weight:bold">' . $nom . ' ' . $nbNom . '</span>
                    </td>
                    <td rowspan="2" class="tdMenuVertical">';
            if (isset($this->helpzone2) && $this->bhelpfirst)
                $codeHtml .= '<div ' . $this->helpzone2->InTheBalise() . 'style="margin:2px;position:relative;"' . ' >';

            $codeHtml .= $linkEdit . '<br/><br/>' . $linkCopy . '<br/><br/>' . $linkDelete;
            if (isset($this->helpzone2))
                $codeHtml.= '</div >';

            $codeHtml.= '</td>
                </tr>
                <tr class="' . $trClass . '">
                    <td style="text-align:left" class="bordD">
                        <div style="text-align:center; padding-bottom:3px;">' . $lien . '</div>
                        <img 	style="float:right"
                                src="/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-p/W' . $salon->ID . '.gif"
                                alt="logo"
                                border="0" />
                        Traduction : ' . $strTraduction . '<br/>
                        Date de début : ' . strftime('%d/%m/%Y', strtotime($salon->dateDebut)) . '<br/>
                        Date de fin : ' . strftime('%d/%m/%Y', strtotime($salon->dateFin)) . '<br/>
                        Ville : ' . $salon->ville . '<br/>
                        Pays : ' . $salon->getNomPays($this->objGlobal->getVar('l')) . '<br/>
                    </td>
                </tr>
            </table>';

            $this->bhelpfirst = FALSE;
        }

        if ($searchParams == TRUE) {
            $codeHtml .= $calculatePageHTML;
        }

        return $codeHtml;
    }

    private function getHtmlNbSalonsIdentiques(Salon $salon, $param, $l = '')
    {
        $html = '';
        $tab = $salon->getSalonsIdentiques('nom', $l);
        if (count($tab) > 1) {
            $nb = count($tab);
            $title = 'Les salons suivants ressemblent à ce ' . $param . ':&#10;';
            $niveauAlert = min(5, ceil($nb));
            foreach ($tab as $s) {
                $title .= '- ' . htmlentities($s->nom, ENT_COMPAT, PROJECT_CHARSET) . ' (' . $s->ID . ')&#10;';
            }

            $html .= '<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/private/salon/adminSalon.php?com=search&amp;searchStatus=99&amp;searchCat=-1&amp;searchName=' . rawurlencode($salon->nom) . '">';
            $html .= '<span title="' . $title . '" class="doub' . $niveauAlert . '"> (' . $nb . ')</span></a>';
        }

        return $html;
    }

    /**
     * Affiche le nombre d'exposant participant au salon passé en parametre
     * @return string code HTML
     */
    private function getHtmlNbAnnonceursParticipants($Salon)
    {
        $nb = count($Salon->getAnnonceursParticipants());
        if ($nb > 0)
            return '<a href="javascript:clicNbExposant(' . $Salon->ID . ')" class="liensNbExposants">' . $nb . ' exposant' . ($nb > 1 ? 's' : '') . '</a>';
        return false;
    }

    /**
     * Vérifie si une catégorie de salon contient des salons ou non (utilisée pour la suppression)
     */
    public function isEmptyCatSalon($idCatSalon)
    {
        $query = "SELECT ID FROM Salon WHERE idCatSalon=" . $idCatSalon . " LIMIT 0, 1";
        $res = mysql_load_balanced_query($query);
        $test = mysql_fetch_array($res);
        return (!is_array($test) || count($test) == 0);
    }

    ///////////////////////////////////////////////////////////////////////////////////////
    //////////////////////      Gestion des salons            /////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////

    /**
     * Met à jour les données d'un Salon en BD : le modifie si $values['ID'] est positionné, le créé sinon
     * @param array Tableau association des données du salon
     * @return bool Succes
     */
    public function saveSalon($values, $getId = FALSE, $isExhibition = FALSE)
    {
        require_once (Application::getPathBeginning() . '/restricted/lib/LibString.class.php');

        if (($_SESSION['fresh'] == $_SESSION['next']) || $isExhibition) {
            $idSalon = (int) $values['salon'];
            $salon = new Salon();
            $salon->init($idSalon);
            $salon->nom = LibString::cleanHtml($values['nomSalon'], 'idp');
            $salon->online = (int) $values['onlineSalon'];
            $salon->idCatSalon = $values['catSalon'];
            $salon->zoneGeo = (int) $values['zonegeoSalon'];
            $salon->dateDebut = $values['debutSalon'];
            $salon->dateFin = $values['finSalon'];
            $salon->ville = LibString::cleanHtml($values['villeSalon'], 'idp');
            $salon->pays = (int) $values['paysSalon'];
            $salon->idGroup = (int) $values['groupSalon'];
            $tabLangue = array('Fr', 'En', 'Es', 'De', 'It');
            foreach ($tabLangue as $langue) {
                $salon->{"lienWeb" . $langue} = $values['lienWeb' . $langue];
                $salon->{"description" . $langue} = $values['description' . $langue];
            }

            if ($getId) {
                if ($salon->save()) {
                    $_SESSION['next'] += 1;
                    return $salon->ID;
                } else {
                    return FALSE;
                }
            } else {
                $_SESSION['next'] += 1;
                return $salon->save();
            }
        } else {
            return FALSE;
        }
    }

    /**
     * Supprime un salon de la base. Le salon doit être offline pour pouvoir être supprimé
     * @param int $idSalon ID du salon a supprimer
     * @return bool Succes
     */
    public function deleteSalon($idSalon)
    {
        $salon = new Salon();
        $salon->init($idSalon);
        if (!$salon->delete()) {
            return false;
        }
        // Suppression des images
        $subDirImg = array('-p', '-pp', '-g', '-vo');
        $baseImgDir = "/home/dirind/www/" . $this->objGlobal->SITE_NAME() . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon';
        foreach ($subDirImg as $subDir) {
            $dir = $baseImgDir . $subDir;
            $dh = opendir($dir);
            if (!$dh) {
                continue;
            }
            while ((($file = readdir($dh)) !== false)) {
                if (preg_match('/W' . $idSalon . '(\..+)/', $file, $match)) {
                    unlink($dir . '/' . $file);
                }
            }
            closedir($dh);
        }
        return true;
    }

    /**
     * Ajoute un nouveau salon vierge en BD
     * @return int ID du nouveau salon créé
     */
    public function addSalon($idCatSalon)
    {
        $salon = new Salon();
        $salon->idCatSalon = $idCatSalon;
        $salon->zoneGeo = SALON_ZONEGEO_PAR_DEFAUT;
        $salon->online = SALON_STATUS_OFFLINE;
        $salon->pays = 0;
        if (!$salon->save())
            return false;
        return $salon->ID;
    }

    /**
     * Créé un nouveau salon en faisant une copie d'un autre
     */
    public function addSalonFromCopy($idOrigin)
    {
        $salon = new Salon();
        $salon->init($idOrigin, TRUE);
        // On réinitialise l'ID, les dates et le statut online
        $salon->ID = 0;
        $salon->nom = addslashes($salon->nom);
        $salon->online = SALON_STATUS_ONLINE;
        $salon->dateDebut = date('Y-m-d', strtotime('+1 Year', strtotime($salon->dateDebut)));
        $salon->dateFin = date('Y-m-d', strtotime('+1 Year', strtotime($salon->dateFin)));
        if (!$salon->save()) {
            return FALSE;
        }

        // Copie des images
        $subDirImg = array('-p', '-pp', '-g', '-vo');
        $baseImgDir = "/home/dirind/www/" . $this->objGlobal->SITE_NAME() . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon';
        $hasPicture = false;
        foreach ($subDirImg as $subDir) {
            $dir = $baseImgDir . $subDir;
            $dh = opendir($dir);
            if (!$dh) {
                continue;
            }
            while ((($file = readdir($dh)) !== false)) {
                if (preg_match('/W' . $idOrigin . '(\..+)/', $file, $match)) {
                    copy($dir . '/' . $file, $dir . '/W' . $salon->ID . $match[1]);
                    $hasPicture = true;
                }
            }
            closedir($dh);
        }
        if ($hasPicture) {
            $sql = "UPDATE Salon SET logoExists = 1 WHERE ID = " . $salon->ID;
            mysql_load_balanced_query($sql);
        }
        return $salon->ID;
    }

    public function getHtmlPanneauAjoutSalon($idSalon, $s, $w, $droit)
    {
        $labelManager = Application::getLabelManager();
        $contextBean = Application::getContextBean();
        $siteBean = $contextBean->getSiteBean();
        global $l;
        $msgErrorDate = $labelManager->translate('bo_message_date_salon_error', $l, $siteBean->getId());
        $html = $this->getHtmlSalonInputsAnnonceur($idSalon) . '
	<div style="margin:10px;">
		<button type="button"
				onclick="ajouteSalon(' . $s . ', \'' . $w . '\', \'' . $droit . '\', \'' . $msgErrorDate . '\');"
				style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; width: 200px;">
			<img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/contact/ok.png"/>
			<span style="vertical-align: middle;">' . Translate(436, $this->objGlobal->getVar("l")) . '</span>
		</button>
		<button type="button"
				onclick="window.close();"
				style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; width: 200px;">
			<img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/cancel.png"/>
				<span style="vertical-align: middle;">' . Translate(686, $this->objGlobal->getVar("l")) . '</span>
		</button>
	</div>';
        return $html;
    }

    /**
     * Affiche le formulaire de creation / modification d'un salon
     * @param int $idSalon ID du salon a editer (false pour un nouveau)
     */
    public function getHtmlSalonInputsAnnonceur($idSalon)
    {
        $labelManager = Application::getLabelManager();
        $contextBean = Application::getContextBean();
        $siteBean = $contextBean->getSiteBean();
        global $l;
        $msgErrorDate = $labelManager->translate('bo_message_date_salon_error', $l, $siteBean->getId());
        $salon = new Salon();
        if (!empty($idSalon) && !$salon->init($idSalon, TRUE)) {
            return FALSE;
        }

        if (!empty($idSalon)) {
            $pageTitle = 'Edition du salon "' . $salon->nom . '"';
        } else {
            $pageTitle = "Création d'un nouveau salon";
            $salon->idCatSalon = $this->args['catSalon'];
        }

        $pageSubTitle = "Modifiez les valeurs puis enregistrez.";
        $html = '
	<table cellpadding="1" style="background-color:#AAAAAA;margin:auto; ">
		<col width="150px" />
		<col width="300px" />
	    <tr>
			<td style="text-align:right;">' . Translate(1604, $this->objGlobal->getVar('l')) . '</td>
			<td>
				<input type="text" id="nomSalon" name="nomSalon" value="" />
            </td>
                <div id="errorDateMessage" style="display:"none";">' . $msgErrorDate .' </div>
		</tr>
		<tr>
			<td style="text-align:right;">' . Translate(1605, $this->objGlobal->getVar('l')) . '</td>
			<td><input type="text" size="40" id="lienWebSalon" name="lienWebSalon" value="' . ($salon->lienWebEn != '' ? $salon->lienWebEn : 'http://') . '"/></td>
		</tr>
		<tr>
			<td style="text-align:right;">' . Translate(1216, $this->objGlobal->getVar('l')) . '</td>
			<td><select name="paysSalon" id="paysSalon">' . LibCountry::getOptionsPays($this->objGlobal->getVar('l'), $salon->pays) . '</select></td>
		</tr>
		<tr>
			<td style="text-align:right;">' . Translate(115, $this->objGlobal->getVar('l')) . '</td>
			<td><input type="text" id="villeSalon" name="villeSalon" value="' . $salon->ville . '"/></td>
		</tr>
		<tr>
			<td style="text-align:right;">' . Translate(1606, $this->objGlobal->getVar('l')) . '</td>
			<td>' . $this->getSelectDate('debutSalon', $salon->dateDebut, 'debutSalon') . '</td>
		</tr>
		<tr>
			<td style="text-align:right;">' . Translate(1607, $this->objGlobal->getVar('l')) . '</td>
			<td>' . $this->getSelectDate('finSalon', $salon->dateFin, 'finSalon') . '</td>
		</tr>
	</table>
';
        return $html;
    }

    /**
     * Affiche le formulaire de creation / modification d'un salon
     * @param int $idSalon ID du salon a editer (false pour un nouveau)
     */
    public function getHtmlSalonEdit($idSalon, &$pageTitle, &$pageSubTitle, $searchParams)
    {
        if (!isset($_SESSION['next'])) {
            $_SESSION['next'] = 1;
        }

        $_SESSION['fresh'] = $_SESSION['next'];
        $salon = new Salon();
        if (!empty($idSalon) && !$salon->init($idSalon, TRUE)) {
            return FALSE;
        }

        if (!empty($idSalon)) {
            $pageTitle = 'Edition du salon "' . $salon->nom . '"';
        } else {
            $pageTitle = "Création d'un nouveau salon";
            $salon->idCatSalon = $this->args['catSalon'];
        }

        $pageSubTitle = "Modifiez les valeurs puis enregistrez.";
        $urlto = 'adminSalon.php?com=search';

        foreach ($searchParams as $key => $values) {
            $urlto .= '&' . $key . '=' . $values;
        }

        $codeHtml = '
        <form id="editform" action="' . $urlto . '" method="POST">
            <input type="hidden" name="salon" value="' . $idSalon . '" />
            <input type="hidden" name="com" value="doeditSalon" />
            <input type="hidden" name="zonegeoSalon" value="8318" />
            <table style="text-align:left; width:90%; border:solid 1px black; margin-bottom:30px" id="tableSalon">';
                $tabLangue = array('Fr', 'En', 'Es', 'De', 'It');
                foreach ($tabLangue as $langue) {
                    ${'urlImgFlag' . $langue} = 'https://' . make_url_site($this->objGlobal->getVar("l"), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/flag-' . $langue . '.gif';
                }

                $trClass = 'light';
                ob_start();
                ?>
                <tr class="light">
                    <td class="editTitle" colspan="2">Nom du salon :</td>
                    <td colspan="2"><input type="text" name="nomSalon" value="<?= $salon->nom; ?>"></td>
                </tr>
                <tr class="dark" style="border-bottom:solid #000000 1px;" >
                    <td class="editTitle" colspan="2">Status online :</td>
                    <td id="status_td" colspan="2"><?= $this->getSelectOnlineStatus($salon->online); ?></td>
                </tr>
                <tr class="light">
                    <td rowspan="4" style="text-align:center; background:#F7F7F7; width:150px; border-right:solid #000000 1px;">
                <?php if (file_exists($this->getSalonImgPath($salon->ID))) { ?>
                            <img id="img_W<?= $salon->ID; ?>" style="cursor:hand" src="<?= $this->getSalonImgPath($salon->ID, 'url'); ?>?<?= rand(1, 1000); ?>" alt="" border="0">
                            <img id="unleurre" style="display:none;" src="<?= 'https://' . make_url_site($this->objGlobal->getVar("l"), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/noimagesalon.png' ?>" alt="" border="0" />
                    <?php
                } else {
                    ?>
                            <img id="img_W<?= $salon->ID; ?>" style="cursor:pointer;display:none;" src="<?= $this->getSalonImgPath($salon->ID, 'sanspanther'); ?>?<?= rand(1,
                                                                                                                                                                1000); ?>" alt="" border="0" />
                            <img id="unleurre" src="<?= 'https://' . make_url_site($this->objGlobal->getVar("l"), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/noimagesalon.png' ?>" alt="" border="0" />
                    <?php
                }
                ?>
                        <br/>
                        <font face="Arial" size="1" color="#0000FF" style="cursor:pointer" onclick="ajouteImageSalon('W<?= $salon->ID ?>');">[Changer le logo]</font>
                        <br/>
                        <br/>
                        <font face="Arial,helvetica,sans-serif" size="2" color="#000000">W<?= $salon->ID; ?></font>
                    </td>
                    	<link rel="stylesheet" type="text/css" href="/lib/jquery/releases/jquery.ui/1.8.17/css/ui-lightness/jquery-ui.css" />
                        <script type="text/javascript" src="/lib/jquery/releases/jquery.ui/1.8.17/jquery-ui.js"></script>
                        <script>
                            $(document).ready(function () {
                            var dateFormat = "yy-mm-dd";
    
                            // Initializer date avec minDate vers today
                            $('input[id$=debutSalon]').datepicker({
                             minDate: new Date(),
                             dateFormat: dateFormat
                            });
    
                            $('input[id$=finSalon]').datepicker({
                             minDate: new Date(),
                             dateFormat: dateFormat
                             });
 
                            });
                        </script>

<tr>
    <td class="editTitle" colspan="2">Date de début :</td>
    <td><?= $this->getSelectDate('debutSalon', $salon->dateDebut, 'debutSalon') ?>
    <div id="error-debutSalon" class="errorMessage"></div>
    </td>
</tr>
<tr class="dark">
    <td class="editTitle" colspan="2">Date de fin :</td>
    <td><?= $this->getSelectDate('finSalon', $salon->dateFin, 'finSalon') ?>   
    <div id="error-finSalon" class="errorMessage"></div>
    </td>
</tr>

                <tr class="light">
                    <td class="editTitle" colspan="2">Ville :</td>
                    <td><input type="text" name="villeSalon" value="<?= $salon->ville; ?>"></td>
                </tr>
                <tr class="dark" style="border-bottom:solid #000000 1px;" >
                    <td class="editTitle" colspan="2">Pays :</td>
                    <td><?= $this->getSelectPays('paysSalon', $salon->pays); ?></td>
                </tr>
                <tr class="light">
                    <td colspan="4" style="padding: 0 3px;" >
                        <?php
                        $margin = "margin: 3px 0;";
                        $codeHtml .= ob_get_clean();
                        foreach ($tabLangue as $langue) {
                            ob_start();
                            ?>
                            <table style="width:100%; border:solid #000000 1px; <?= $margin ?> text-align:left">
                                <tr class="dark">
                                    <td rowspan="3" class="order" style="border-right:solid 1px #000000"><img src="<?= ${'urlImgFlag' . $langue}; ?>" border="0"></td>
                                    <td class="editTitle">Lien Web :</td>
                                    <td><input type="text" id="lienWeb<?= $langue; ?>" name="lienWeb<?= $langue; ?>" value="<?= $salon->{'lienWeb' . $langue}; ?>"> <a href="#" onclick="javascript:test_url(document.getElementById('lienWeb<?= $langue; ?>').value);"><img src="/images_<?= $this->objGlobal->SITE_ID(); ?>/salon/loupe_small.png" alt="Tester url" border="0"></a></td>
                                </tr>
                                <tr class="light">
                                    <td class="editTitle" style="vertical-align:top">Description :</td>
                                    <td><textarea cols="40" rows="4" name="description<?= $langue; ?>"><?= $salon->{'description' . $langue}; ?></textarea></td>
                                </tr>
                            </table>
                            <?php
                            $margin = "margin: 0 0 3px;";
                            $codeHtml .= ob_get_clean();
                        }
                        $codeHtml .= '</td>
                            </tr>
                            <tr class="light" style="border:solid #000000 1px;" >
                                <td class="editTitle" colspan="2">Groupe :</td>
                                <td colspan="2"><input type="text" name="groupSalon" value="' . $salon->idGroup . '"></td>
                            </tr>
                        </table>
                    </form>';

                // JS : appel de la fonction pour coloriser le td du status online
                $codeHtml.= '<script>refreshTdOnlineColor();</script>';
            $codeHtml.= '<button onclick="validateDates(event)" style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; margin-left: 55px; width: 200px;">
                            <img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/contact/ok.png"/> <span style="vertical-align: middle;"> Enregistrer</span></button>';
                $codeHtml.= '<button onclick="document.location.href=\'adminSalon.php?com=listSalon&amp;catSalon=' . $salon->idCatSalon . '\';" style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; margin-left: 55px; width: 200px;">
                            <img style="vertical-align: middle;" alt="" src="https://' . make_url_site($langue, 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/cancel.png"/> <span style="vertical-align: middle;"> Annuler</span></button>';

                return $codeHtml;
            }

            public function getSelectDate($name, $selected, $id = false)
            {
                $str = '
			<input style="width:150px;"	type="text"
					' . ( $id ? 'id ="' . $id . '"' : '' ) . '
					name="' . $name . '"
					value="' . $selected . '"
					maxlength="10"
                    autocomplete="off"
					size="10"/> <em>(' . Translate(1608, $this->objGlobal->getVar('l')) . ')</em>';
                return $str;
            }

            public function getSelectPays($name, $selected)
            {
                $mySelect = LibCountry::getHtmlSelectCountry(array('name' => $name), $selected, true);
                return $mySelect;
            }

            public function getSelectZoneGeo($name, $selected)
            {
                $mySelect = LibCountry::getHtmlSelectCountry(array('name' => $name), $selected, false, false, 0, true, true);
                return $mySelect;
            }

            public function getSelectOnlineStatus($selectedStatus = -1, $name = 'onlineSalon', $addJsRefreshTdColor = true, $addAllStatus = false)
            {
                $return = '
		<select name="' . $name . '"
				style="font-size: 10px; font-weight: bold;"
				' . ($addJsRefreshTdColor ? 'id="onlineSelect" onchange="refreshTdOnlineColor();" onload="refreshTdOnlineColor();"' : '') . '>';
                if ($addAllStatus) {
                    $return.= '<option value="99" style="color:#000000;"' . ( ($selectedStatus == 99 || strlen($selectedStatus) == 0 ) ? ' selected="selected"' : '') . '>* Tous les status *</option>';
                    $return.= '<option value="-3" style="color:#888888;"' . ( ($selectedStatus == -3 ) ? ' selected="selected"' : '') . '>* Visibles en ligne *</option>';
                }

                $return .= '
				<option value="' . SALON_STATUS_ONLINE . '"
						style="color:#55FF55;"
						' . ($selectedStatus == SALON_STATUS_ONLINE ? ' selected="selected"' : '') . '>
					online
				</option>
				<option value="' . SALON_STATUS_DATEVALIDATING . '"
						style="color:#4FC0FF;"
						' . (($selectedStatus == SALON_STATUS_DATEVALIDATING) ? ' selected="selected"' : '') . '>
					date validating
				</option>
				<option value="' . SALON_STATUS_ABANDON . '"
						style="color:#AF6F00;"
						' . (($selectedStatus == SALON_STATUS_ABANDON) ? ' selected="selected"' : '') . '>
					abandon
				</option>
			</select>';

                return $return;
            }

            public function getSelectTri($triSelon)
            {
                return('
	    <select name="triSelon">
	        <option value="" ' . ($triSelon == "" ? 'selected="selected"' : '') . '>---</option>
	        <option value="date_debut_desc" ' . ($triSelon == "date_debut_desc" ? 'selected="selected"' : '') . '>Date de début décroissant</option>
	        <option value="alpha_nom_salon_asc" ' . ($triSelon == "alpha_nom_salon_asc" ? 'selected="selected"' : '') . '>Alphabétique sur nom du salon</option>
	        <option value="date_fin_asc" ' . ($triSelon == "date_fin_asc" ? 'selected="selected"' : '') . '>Date de fin croissant</option>
	        <option value="date_fin_desc" ' . ($triSelon == "date_fin_desc" ? 'selected="selected"' : '') . '>Date de fin décroissant</option>
	        <option value="nb_exposants_desc" ' . ($triSelon == "nb_exposants_desc" ? 'selected="selected"' : '') . '>Nombre d\'exposants associés décroissant</option>
	    </select>');
            }

            public function getSelectSalonActifs($idName = 'salonActif', $idException = false, $style = 'width:600px;')
            {
                $infosAffichees = array('nom', 'ville', 'dateDebut', 'ID');
                $html = '
		<select style="' . $style . '"
				id="' . $idName . '"
				name="' . $idName . '">';
                $tab = Salon::getSalonsActifs(array('nom' => 'asc'));
                //on affiche pas le salon passé en exception
                if ($idException)
                    unset($tab[$idException]);
                //construction des options
                foreach ($tab as $salon) {
                    $infos = array();
                    foreach ($infosAffichees as $i)
                        $infos[] = substr($salon->$i, 0, 50) . (strlen($salon->$i) > 50 ? '(...)' : '');
                    $html.= '<option value="' . $salon->ID . '">' . implode(' &nbsp;-&nbsp; ', $infos) . '</option>';
                }
                $html.='</select>';
                return $html;
            }

            public function getSalonImgPath($idSalon, $pathType = 'path')
            {
                if ($pathType == 'url') {
                    $prefixe = 'https://' . make_url_site($this->objGlobal->getVar('l'), 'img');
                } elseif ($pathType == 'sanspanther') {
                    $prefixe = 'https://' . make_url_site($this->objGlobal->getVar('l'), 'www');
                } else {
                    $prefixe = "/home/dirind/www/" . $this->objGlobal->SITE_NAME();
                }
                return $prefixe . "/images_" . $this->objGlobal->SITE_ID() . "/salon/salon-p/W" . $idSalon . ".gif";
            }

            public function getHtmlMenuListSalon($idCatSalon)
            {
                $query = 'select distinct year(dateDebut) as annee from Salon WHERE idCatSalon=' . (int) $idCatSalon . ' ORDER BY annee DESC';
                $res = mysql_load_balanced_query($query);
                $codeHtml = '<div id="menuListSalon">';
                $codeHtml.= '<span>Afficher les salons pour l\'année : </span><span>';
                while ($row = mysql_fetch_assoc($res)) {
                    if ($this->args['annee'] == $row['annee']) {
                        $class = 'menuListSalonItemSelected';
                    } else {
                        $class = '';
                    }
                    if ($row['annee'] == '0') {
                        $row['annee'] = 'NC';
                    }
                    $codeHtml.= '<button class="' . $class . '" onclick="document.location.href=\'adminSalon.php?com=listSalon&amp;catSalon=' . $idCatSalon . '&annee=' . $row['annee'] . '\';">' . $row['annee'] . '</button>';
                }
                $codeHtml.= '</span></div>';
                return $codeHtml;
            }

            public function getHtmlTableExposants($listeExposants)
            {
                $html = '
		<table class="liste" cellspacing="1" cellpadding="3">
		   	<col width="80px" />
	    	<col width="100px" />
	    	<col width="*" />';

                if (count($listeExposants)) {
                    foreach ($listeExposants as $exposant) {
                        $html.= $this->getHtmlLigneExposant($exposant);
                    }
                } else {
                    $html.='<tr height="480px"><td colspan="3"><b>No results found</b></td></tr>';
                }

                $html.='
		</table>';
                return $html;
            }

            public function getHtmlLigneExposant($exposant)
            {
                $objSociete = $this->objGlobal->createObject("ElementCompany", $exposant['id'], array($exposant['id'], $this->objGlobal->getVar('l')));
                return '
			<tr>
				<td>' . $exposant['id'] . '</td>
				<td>
					<a href="' . $objSociete->getWebsiteUrl() . '" target="_blank">
						<img 	src="/images_' . $this->objGlobal->SITE_ID() . '/logo-pp/L' . $exposant['id'] . '.gif" alt="' . $exposant['nom'] . '"
								border="0"/>
					</a></td>
				<td style="text-align:left;">
					<a href="/r/ExhibitionList.php?s=' . $exposant['id'] . '&amp;w=' . makeW2aiSoc($exposant['w']) . '&droit=COMMERCIAL" target="_blank">
						' . $exposant['nom'] . '
					</a></td></tr>';
            }

            public function getHtmlTableParticipationAuxSalons($listeSalon, $listeParticipation)
            {

                $html = '
		<table id="ListeSalonParticipationTable" cellpadding="1" cellspacing="0">
	    	<col width="120px" />
	    	<col width="80px" />
	    	<col width="230px" />
	    	<col width="160px" />
	    	<col width="65px" />
	    	<col width="105px" />
	    	<col width="110px" />';
                foreach ($listeSalon as $salon) {
                    $html.= $this->getHtmlLigneTableauSalonParticipation($salon, $listeParticipation);
                }
                $html.='
		</table>';
                return $html;
            }

            public function getHtmlSalonParticipationDiv($s, $w, $orderby, $droit)
            {
                $imgOrderAsc = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-up.gif"
				 	alt="up"/>';
                $imgOrderDesc = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-down.gif"
					alt="down"/>';
                $imgOrderAscHighlighted = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-up-a.gif"
					alt="up"/>';
                $imgOrderDescHighlighted = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-down-a.gif"
					alt="down"/>';
                $html = '
		<div class="line" style="height:25px; border-bottom: 1px #000000 solid; padding-top:7px">
			<div class="head" style="width:120px;">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=dateDebut_ASC">
					' . ( ($orderby == 'dateDebut_ASC' || empty($orderby)) ? $imgOrderAscHighlighted : $imgOrderAsc ) . '
				</a>
				' . Translate(1589, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=dateDebut_DESC">					' . ( $orderby == 'dateDebut_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc ) . '
				</a>
			</div>
			<div class="head" style="width:80px;"> </div>
			<div class="head" style="width:230px;">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=nom_ASC">
					' . ($orderby == 'nom_ASC' ? $imgOrderAscHighlighted : $imgOrderAsc) . '
				</a>
				' . Translate(1588, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=nom_DESC">
					' . ($orderby == 'nom_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc) . '
				</a>
			</div>
			<div class="head" style="width:160px;">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=NomPays_ASC">
					' . ( $orderby == 'NomPays_ASC' ? $imgOrderAscHighlighted : $imgOrderAsc ) . '
				</a>
				' . Translate(1216, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . '/r/ExhibitionList.php?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=NomPays_DESC">
					' . ( $orderby == 'NomPays_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc ) . '
				</a>
			</div>
			<div class="head" style="width:65px;"> </div>
			<div class="head" style="width:65px;"> </div>
			<div class="head" style="width:105px;"> </div>
		</div>';
                return $html;
            }

            public function getHtmlLigneTableauSalonParticipation($salon, $listeParticipation)
            {
                $html = '';
                //lien sur le salon
                if ($lienSalon = $salon->getLienWeb($this->objGlobal->getVar('l'))) {
                    $lienSalon = '<a href="' . str_replace(array('&', '&amp;'), '&amp;', $lienSalon) . '" target="_blank">';
                }
                $imgSalon = '
			<img 	style="margin-top:2px"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-pp/W' . $salon->ID . '.gif"
					alt="imageSalon"/>';
                $nomSalon = '<strong>' . htmlentities($salon->nom, ENT_COMPAT, PROJECT_CHARSET) . '</strong>';
                if ($lienSalon) {
                    $imgSalon = $lienSalon . $imgSalon . '</a>';
                    $nomSalon = $lienSalon . $nomSalon . '</a>';
                }
                //rendu html selon participation au salon
                if (!$listeParticipation[$salon->ID]["confirmOK"]) {
                    $html.='
		<!-- LigneTableauSalonParticipation-->
		<tr class="line' . ( isset($listeParticipation[$salon->ID]) ? ' celActiv' : ' passif' ) . '"
			id="lineSalon_' . $salon->ID . '"
			style="text-align:center;background-color:#FFDDDD;">';
                } else {
                    $html.='<!-- LigneTableauSalonParticipation-->
			<tr class="line' . ( isset($listeParticipation[$salon->ID]) ? ' celActiv' : ' passif' ) . '"
			id="lineSalon_' . $salon->ID . '"
			style="text-align:center;">';
                }
                $html.='
			<td class="cell" style="margin:auto; margin-top:5px;">';
                if ($salon->online == SALON_STATUS_ONLINE) {
                    $html.= LibDate::simpleTranslatedDate($salon->dateDebut, $this->objGlobal->getVar('l')) . '<br/>
				  ' . LibDate::simpleTranslatedDate($salon->dateFin, $this->objGlobal->getVar('l'));
                } elseif ($salon->online == SALON_STATUS_DATEVALIDATING) {
                    $html.= LibDate::getApproximatedDate($salon->dateDebut, $this->objGlobal->getVar('l'));
                }
                $html.='</td>
			<td class="cell" style="margin:auto; ">' . $imgSalon . '</td>
			<td class="cell" style="margin-top:5px; font-size:12px; ">' . $nomSalon . '</td>
			<td class="cell"><strong>' . $salon->getNomPays($this->objGlobal->getVar('l')) . '</strong><br/>' . $salon->ville . '</td>
			<td class="cell">';
                if (!$listeParticipation[$salon->ID]["confirmOK"]) {
                    $html.='
				' . Translate(728, $this->objGlobal->getVar('l')) . '
				<input 	id="checkSalonConfirm_' . $salon->ID . '"
						style="border:none"
						onclick="updateConfirm(' . $salon->ID . ');"
						type="checkbox"/></td>';
                }
                $html.= '<td class="cell">
		' . Translate(178, $this->objGlobal->getVar('l')) . '
		<br/>
				<input 	id="checkSalon_' . $salon->ID . '"
						style="border:none"
						onclick="majSalonParticipation(' . $salon->ID . ', false);"
						type="checkbox"/></td>
			<td class="cell" style="text-align:right;  padding-right:3px;">
				' . Translate(1558, $this->objGlobal->getVar('l')) . ' :
				<input 	onblur="majSalonParticipation(' . $salon->ID . ', false);"
						size="3"
						id="hallSalon_' . $salon->ID . '"
						type="text"
						value="' . $listeParticipation[$salon->ID]['hall'] . '"/><br/>
				' . Translate(1559, $this->objGlobal->getVar('l')) . ' :
				<input 	onblur="majSalonParticipation(' . $salon->ID . ', false);"
						size="3"
						id="standSalon_' . $salon->ID . '"
						type="text"
						value="' . $listeParticipation[$salon->ID]['stand'] . '"/>
				<input 	type="hidden"
						id="hiddenSalon_' . $salon->ID . '"
						value="' . ( isset($listeParticipation[$salon->ID]) ? 'on' : 'off' )
                        . '§§' . $listeParticipation[$salon->ID]['hall']
                        . '§§' . $listeParticipation[$salon->ID]['stand'] . '"/></td>
		</tr>
		<!-- LigneTableauSalonParticipation-->';
                return $html;
            }

            public function getHtmlTableSalons($listeSalon, $listeParticipation)
            {
                $html = '
		<table id="ListeSalonParticipationTable" cellpadding="1" cellspacing="0">
	     	<col width="25%" />
			<col width="20%" />
			<col width="20%" />
	    	<col width="15%" />
	    	<col width="20%" />
	    	';
                foreach ($listeSalon as $salon) {
                    $html.= $this->getHtmlLigneTableauSalon($salon, $listeParticipation);
                }
                $html.='
		</table>';
                return $html;
            }

            public function getHtmlSalonDiv($s, $w, $droit, $orderby, $urlPost = '/r/ExhibitionListAdd.php')
            {

                $imgOrderAsc = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-up.gif"
					alt="up"/>';
                $imgOrderDesc = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-down.gif"
					alt="down"/>';
                $imgOrderAscHighlighted = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-up-a.gif"
					alt="up"/>';
                $imgOrderDescHighlighted = '
			<img 	style="cursor:pointer"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/2ai/fleche-down-a.gif"
					alt="down"/>';
                $html = '
		<div class="line" style="height:25px; border-bottom: 1px #000000 solid; padding-top:7px">
			<div class="head" style="width:25%">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=dateDebut_ASC">
					' . ( ($orderby == 'dateDebut_ASC' || empty($orderby)) ? $imgOrderAscHighlighted : $imgOrderAsc ) . '
				</a>
				' . Translate(1589, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=dateDebut_DESC">
					' . ( $orderby == 'dateDebut_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc ) . '
				</a>
			</div>
			<div class="head" style="width:20%;">&nbsp;</div>
			<div class="head" style="width:20%;">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=nom_ASC">
					' . ($orderby == 'nom_ASC' ? $imgOrderAscHighlighted : $imgOrderAsc) . '
				</a>
				' . Translate(1588, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=nom_DESC">
					' . ($orderby == 'nom_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc) . '
				</a>
			</div>
			<div class="head" style="width:15%;">
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=NomPays_ASC">
					' . ( $orderby == 'NomPays_ASC' ? $imgOrderAscHighlighted : $imgOrderAsc ) . '
				</a>
				' . Translate(1216, $this->objGlobal->getVar('l')) . '
				<a href="https://' . make_url_site($this->objGlobal->getVar('l')) . $urlPost . '?s=' . $s . '&amp;w=' . $w . '&amp;droit=' . $droit . '&amp;orderBy=NomPays_DESC">
					' . ( $orderby == 'NomPays_DESC' ? $imgOrderDescHighlighted : $imgOrderDesc ) . '
				</a>
			</div>
			<div class="head" style="width:20%;"> </div>
		</div>';
                return $html;
            }

            public function getHtmlLigneTableauSalon($salon, $listeParticipation)
            {
                $html = '';
                //pitite prération html
                if ($lienSalon = $salon->getLienWeb($this->objGlobal->getVar('l'))) {
                    $lienSalon = str_replace(array('&', '&amp;'), '&amp;', $lienSalon);
                    if (preg_match("/http:\/\/(.*)/", $lienSalon, $token)) {
                        $lienSalon = urlencode($token[1]);
                    }
                    $lienSalon = '<a href="http://' . str_replace("%2F", "/", $lienSalon) . '" target="_blank">';
                }
                $imgSalon = '
			<img 	style="margin-top:2px"
					src="https://' . make_url_site($this->objGlobal->getVar('l'), 'img') . '/images_' . $this->objGlobal->SITE_ID() . '/salon/salon-pp/W' . $salon->ID . '.gif"
					alt="image salon"/>';
                $nomSalon = '<strong>' . ($salon->nom) . '</strong>';
                if ($lienSalon) {
                    $imgSalon = $lienSalon . $imgSalon . '</a>';
                    $nomSalon = $lienSalon . $nomSalon . '</a>';
                }
                //rendu html
                $html.='
		<!-- LigneTableauSalon-->
		<tr class="line' . ( isset($listeParticipation[$salon->ID]) ? ' celActiv' : ' passif' ) . '" id="lineSalon_' . $salon->ID . '" style="text-align:center;">
			<td class="cell" style="margin:auto; margin-top:5px;">';
                if ($salon->online == SALON_STATUS_ONLINE) {
                    $html.= LibDate::simpleTranslatedDate($salon->dateDebut, $this->objGlobal->getVar('l')) . '<br/>
				  ' . LibDate::simpleTranslatedDate($salon->dateFin, $this->objGlobal->getVar('l'));
                } elseif ($salon->online == SALON_STATUS_DATEVALIDATING) {
                    $html.= LibDate::getApproximatedDate($salon->dateDebut, $this->objGlobal->getVar('l'));
                }
                $html.='
			</td>
			<td class="cell" style="margin:auto;width:20%;">' . $imgSalon . '</td>
			<td class="cell" style="margin-top:5px; font-size:12px;">' . $nomSalon . '<br/></td>
			<td class="cell"><strong>' . $salon->getNomPays($this->objGlobal->getVar('l')) . '</strong><br/>' . $salon->ville . '</td>
			<td class="cell" style="text-align:right;padding-right:20px;">
				<label for="checkSalon_' . $salon->ID . '">' . Translate(1590, $this->objGlobal->getVar('l')) . '</label>
				<input 	id="checkSalon_' . $salon->ID . '" name="checkSalon_' . $salon->ID . '" style="border:none" onclick="majSalonParticipation(' . $salon->ID . ', true);" type="checkbox" ' . (isset($listeParticipation[$salon->ID]) ? 'checked="checked"' : '') . '/>
				<input 	type="hidden" id="hallSalon_' . $salon->ID . '" value="' . $listeParticipation[$salon->ID]['hall'] . '"/>
				<input 	type="hidden" id="standSalon_' . $salon->ID . '" value="' . $listeParticipation[$salon->ID]['stand'] . '"/>
				<input 	type="hidden" id="hiddenSalon_' . $salon->ID . '" value="' . ( isset($listeParticipation[$salon->ID]) ? 'on' : 'off' ) . '§§' . $listeParticipation[$salon->ID]['hall'] . '§§' . $listeParticipation[$salon->ID]['stand'] . '"/>
			</td>
		</tr>
		<!-- /LigneTableauSalon-->';
                return $html;
            }

	public function getFormatedNomOld($salon) {
		$returnString= $salon->nom.'<br/>';
		if( $salon->online == SALON_STATUS_DATEVALIDATING ) {
			$returnString.= LibDate::getApproximatedDate( $salon->dateDebut, $this->objGlobal->getVar('l') ).' - ';
		}
		else {
			if( $salon->dateDebut != '0000-00-00') {
				if (mb_substr($salon->dateDebut, 5, 2, PROJECT_CHARSET) == mb_substr($salon->dateFin, 5, 2, PROJECT_CHARSET)) {
					// Debut et fin dans le meme mois
					$jourDebut = mb_substr($salon->dateDebut, 8, 2, PROJECT_CHARSET);
					$jourFin = mb_substr($salon->dateFin, 8, 2, PROJECT_CHARSET);
					$returnString.= $jourDebut;
					if( $jourFin != $jourDebut) {
						$returnString.= '-'.$jourFin;
					}
					$returnString .= ' ';
					$returnString .= LibDate::getTranslatedMonth(mb_substr($salon->dateDebut, 5, 2, PROJECT_CHARSET), $this->objGlobal->getVar('l')) . ' ' . mb_substr($salon->dateDebut, 0, 4, PROJECT_CHARSET) . ' - ';
				}
				else{
					$returnString .= mb_substr($salon->dateDebut, 8, 2, PROJECT_CHARSET) . ' ' . LibDate::getTranslatedMonth(mb_substr($salon->dateDebut, 5, 2, PROJECT_CHARSET), $this->objGlobal->getVar('l'));
					$returnString .= ' - ' . mb_substr($salon->dateFin, 8, 2, PROJECT_CHARSET) . ' ' . LibDate::getTranslatedMonth(mb_substr($salon->dateFin, 5, 2, PROJECT_CHARSET), $this->objGlobal->getVar('l')) . ' ' . mb_substr($salon->dateDebut, 0, 4, PROJECT_CHARSET) . ' - ';
				}
			}
		}

		if (mb_strlen($salon->ville, PROJECT_CHARSET) > 0) {
			$returnString.= $salon->ville.', ';
		}
		if (mb_strlen($salon->pays, PROJECT_CHARSET) > 0) {
			$returnString.= $salon->getNomPays($this->objGlobal->getVar('l')) ;
		}
		return $returnString;
	}

            public function getSalonParticipation($refSociete)
            {
                $refSociete = (int) $refSociete;
                $query = "SELECT * FROM SalonParticipation WHERE RefSociete=" . $refSociete;
                $res = mysql_load_balanced_query($query);
                $returnArr = array();
                while ($row = mysql_fetch_assoc($res)) {
                    $returnArr[$row['idSalon']] = $row;
                }
                return $returnArr;
            }

            public function getSearchParams($_ARGS = FALSE)
            {
                $searchParams = false;
                $pageNo;

                if ($_ARGS !== false && $_ARGS['com'] == 'search') {
                    if (!isset($_ARGS['page'])) {
                        $searchParams['page'] = 1;
                    } else {
                        $searchParams['page'] = $_ARGS['page'];
                    }

                    // Nouvelle recherche
                    if (isset($_ARGS['toRenew'])) {
                        $searchParams['toRenew'] = true;
                    } elseif (isset($_ARGS['searchLogoExists'])) {
                        $searchParams['searchLogoExists'] = $_ARGS['searchLogoExists'];
                    } elseif ($_ARGS['searchDuplicates']) {
                        $searchParams['searchDuplicates'] = $_ARGS['searchDuplicates'];
                    } else {
                        if (isset($_ARGS['searchName']))
                            $searchParams['searchName'] = $_ARGS['searchName'];
                        if (isset($_ARGS['searchCat']))
                            $searchParams['searchCat'] = (int) $_ARGS['searchCat'];
                        if (isset($_ARGS['searchStatus']))
                            $searchParams['searchStatus'] = $_ARGS['searchStatus'];
                        if (isset($_ARGS['searchIdGroup']))
                            $searchParams['searchIdGroup'] = $_ARGS['searchIdGroup'];
                    }
                    //préparation du paramètre de tri
                    if (!isset($_ARGS['triSelon'])) {
                        $searchParams['triSelon'] = "date_debut_desc";
                    } else {
                        $searchParams['triSelon'] = $_ARGS['triSelon'];
                    }
                    $_SESSION['searchParams'] = serialize($searchParams);
                } elseif (isset($_SESSION['searchParams'])) {
                    $searchParams = unserialize(stripslashes($_SESSION['searchParams']));
                }
                return $searchParams;
            }

            public function getListDate($zoneGeo)
            {
                $showDate = array();
                $date = array();
                $dateDetails = array();
                $i = 0;
                $sql = "SELECT DISTINCT date_format( dateDebut, '%Y-%m' ) AS date
				FROM Salon
				WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
				AND dateFin >= '" . date('Y-m-d') . "'
			UNION
				SELECT DISTINCT date_format( dateFin, '%Y-%m' ) AS date
				FROM Salon
				WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
				AND dateFin >= '" . date('Y-m-d') . "'
			ORDER BY `date` ASC

			   ";

                $result = mysql_load_balanced_query($sql);
                while ($rows = mysql_fetch_assoc($result)) {
                    $showDate[] = $rows;
                }

                foreach ($showDate as $showTime) {
                    $startDate = explode("-", $showTime['date']);
                    $detailDate[] = $startDate[0] . '-' . $startDate[1];
                }

                foreach ($detailDate as $value) {
                    $dateDetails[$i]["Value"] = $value;
                    $details = explode("-", $value);
                    $month = LibDate::getTranslatedMonth($details[1], $this->objGlobal->getVar('l'));
                    $dateDetails[$i]["Name"] = $month . ' ' . $details[0];
                    $i++;
                }

                return $dateDetails;
            }

            public function getExhibitionNameList()
            {
                $sql = "SELECT nom
				FROM Salon
				WHERE (online=" . SALON_STATUS_ONLINE . " OR online=" . SALON_STATUS_DATEVALIDATING . ")
				AND dateFin >= '" . date('Y-m-d') . "'
				ORDER BY nom ASC
				";
                $result = mysql_load_balanced_query($sql);
                if ($result === false) {
                    return("ERREUR MYSQL: $sql => " . mysql_error());
                }
                while ($rows = mysql_fetch_assoc($result)) {
                    $returnArr[] = $rows["nom"];
                }
                return $returnArr;
            }

            public function getFooterExhibitionListAdd($textField)
            {
                $html = '
			<script type="text/javascript">
			$().ready(function() {
		';
                //grab a list of exhibition name to be used by the autocompletor, constructs a javascript array with this list
                $exhibitionList = $this->getExhibitionNameList();
                if (is_array($exhibitionList)) {
                    $exhibitionList = array_unique($exhibitionList);
                    $exhibitionList = array_values($exhibitionList);

                    $html .= '
			var myAutocompleteData = ' . json_encode($exhibitionList) . ';
			$("#' . $textField . '").autocomplete( myAutocompleteData ,{selectFirst: false});
			';
                } else {
                    $html .= 'window.alert("' . $exhibitionList . '");';
                }
                $html .= '
			});
			</script>
		';
        return $html;
    }

}
?>