<?php
/**
CAT20091211 NOTES TEMPORAIRES

 - vérifier en long en large les traductions vides, vides pour la langues, et enfin traduites dans toutes les langues puis TU
*/

include_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCompanyItems/AbstractElementListCompanyItems.class.php');

class ElementListCompanyExhibition extends AbstractElementListCompanyItems {

	public function InitElementFromBDD(){
		$valide = true;

        // Ticket 1617 => on sépare pour que le cache/la partie des pdf des sociétés dégradées online soit fait mais pas celui des comms de presse

		//recuperation des participations aux salons
		// we can show salon...yes. But if no logo it is considered no show.
		$defaultLanguage = 'En';
		$sql ='
			SELECT
				s.id						as _id,
				s.nom 						as _title,
				s.dateDebut					as _dateStart,
				s.dateFin					as _dateEnd,
				s.ville						as _city,
				c.C_'.$this->_language.'	as _country,
				sp.hall						as _hall,
				sp.stand					as _stand,
				sp.idsalonparticipation		as _participationId,
				st.description              as _text,
				st.lienWeb                  as _link
			FROM
				SalonParticipation sp
				INNER JOIN Salon s 			ON s.ID = sp.idSalon
				LEFT JOIN Salon_Trad st     ON st.idSalon = s.ID
				LEFT JOIN common.Country c 		ON s.pays = c.ID
			WHERE
				(s.online= -1 OR s.online= -2)
				AND s.dateFin >= "'.date('Y-m-d').'"
				AND sp.refSociete = "'.$this->_companyId.'"
				AND s.nom != ""
				AND (st.langue = "'.$this->_language.'"
					 OR st.langue = "'.$defaultLanguage.'")
			GROUP BY
				_participationId
			ORDER BY
				s.dateDebut ASC,
				(CASE 	WHEN st.langue = "'.$this->_language.'" THEN 0
						WHEN st.langue = "'.$defaultLanguage.'" THEN 1
				END
				);
		';
		$res = mysql_load_balanced_query($sql);

		$valide = $valide && $res;

		// On hydrate le tableau des salons par le champ "_participationId".
		while($lig = mysql_fetch_assoc($res)){
			$this->_dataList[$lig['_participationId']] = $lig;
		}

		$this->ResValide = $valide;
	}
}
?>
