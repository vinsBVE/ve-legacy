<?php

/*
 * Classe collection d'objets LogActionAnnonceurMetier
 *
 * J'ai du ajouter 'Metier' car il existe déjà une classe LogActionAnnonceur
 *
 * Les classes collection sont responsables de la vie des objets qui les composent.
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/LibDate.class.php");

class LogActionAnnonceurMetierCollection {

	/*
	 * Execute databaseQuery
	 * @param $sql string text of databaseQuery
	 */
	public function databaseQuery($sql) {
		global $SITE_ID;
		$res = mysql_force_balanced_query($sql,"SQLAdmin",$SITE_ID,"SQLREAD");
//		$res = mysql_load_balanced_query($sql);
		return($res);
	}

	/*
	 * Counts how many 'creas' this operator has done on a month/year
	 * @param $operatorsId string operator's id
	 * @param $month int
	 * @param $year int year and month when the creas occured
	 * @return int count on success, string error message on failure
	 */
	public function howManyCreas($operatorsId,$month,$year) {
		global $SITE_ID;

		$sql = "
		      SELECT
		          count(1)
		      FROM
		          $SITE_ID.LogActionAnnonceur
		      WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
		          AND ( TypeElementModifie = 'LOGO_SOC' )
		          AND ( TypeModif = 'Ajout' )
		          AND ( Profil = 'INTERNE' )
		";
		$res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
		if($res===FALSE) {
			return("ERREUR SQL: ".mysql_error());
		} else {
			$row = mysql_fetch_row($res);
			return((int)$row[0]);
		}
	}

    /*
     * Counts how many 'MAJ' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyMAJ($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  IDSociete,
				  SUM( IF( TypeElementModifie = 'LOGO_SOC' AND TypeModif = 'Ajout',1,0) ) as presenceCrea
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie IN ('LOGO_SOC','DEF_PROD','PHOTO_PROD'))
                  AND ( Profil = 'INTERNE' )
			GROUP BY
				IDSociete
			HAVING
				presenceCrea = 0
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            return(mysql_num_rows($res));
        }
    }

    /*
     * Counts how many 'IDPLiens' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyIDPLiens($operatorsId,$month,$year) {
        global $SITE_ID;


        $sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'IDP_LIEN' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'IDPTexte' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyIDPTexte($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'IDP_TEXT' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'PDF' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyPDF($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PDF' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'Videos' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyVideos($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'VIDEO_PROD' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'GIM' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyGIM($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PHOTO_PROD' )
                  AND ( TypeModif = 'Ajout' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'OuAcheter' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyOuAcheter($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'BTN_DEM_OU' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'ContactUs' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyContactUs($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'BTN_DEM_TEL' )
                  AND ( ( TypeModif = 'Ajout' ) OR ( TypeModif = 'Modification' ) )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'URL News' this operator has done on a month/year
     * 'PUB' value in the TypeElementModifie field of the LogActionAnnonceur table
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyURLNews($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PUB' )
                  AND ( TypeModif = 'URL' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'URL Salons' this operator has done on a month/year
     * 'SALON' value in the TypeElementModifie field of the LogActionAnnonceur table
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyURLSalons($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'SALON' )
                  AND ( TypeModif = 'URL' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'IDPLiensImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyIDPLiensImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'IDP_LIEN' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'IDPTexteImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyIDPTexteImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'IDP_TEXT' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'PDFImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyPDFImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PDF' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'VideoImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyVideoImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'VIDEO_PROD' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'GimaImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyGimaImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PHOTO_PROD' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'OuAcheterImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyOuAcheterImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'BTN_DEM_OU' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'ContactUsImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyContactUsImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'BTN_DEM_TEL' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'NewsImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManyNewsImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'PUB' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

    /*
     * Counts how many 'SalonImpossible' this operator has done on a month/year
     * @param $operatorsId string operator's id
     * @param $month int
     * @param $year int year and month when the creas occured
     * @return int count on success, string error message on failure
     */
    public function howManySalonImpossible($operatorsId,$month,$year) {
        global $SITE_ID;

    	$sql = "
              SELECT
                  count(1)
              FROM
                  $SITE_ID.LogActionAnnonceur
              WHERE
		          ( User = '$operatorsId')
					AND DateAction >= '".$year."-".LibDate::addZero($month)."-01' AND DateAction < '".LibDate::getDatePlusOneMonth($year, $month)."' 
                  AND ( TypeElementModifie = 'SALON' )
                  AND ( TypeModif = 'Impossible' )
                  AND ( Profil = 'INTERNE' )
        ";
        $res = LogActionAnnonceurMetierCollection::databaseQuery($sql);
        if($res===FALSE) {
            return("ERREUR SQL: ".mysql_error());
        } else {
            $row = mysql_fetch_row($res);
            return((int)$row[0]);
        }
    }

}


?>
