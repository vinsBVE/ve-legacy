<?php

	//Inclusion des classes
	include_once(Application::getPathBeginning().'/restricted/Items/test/ItemSocieteCollection.class.php');
	include_once(Application::getPathBeginning().'/restricted/Items/test/ItemSociete.class.php');

?>
<pre>
<?php

	/*
	 * CAS1. NOUVEL OBJET
	 *
	 */
//	echo '<br />CAS1 ----------------------------------------<br />';
//	$newSc1 = new ItemSociete();
//
//	$newSc1->setID(62100);
//	$newSc1->setName("POP");
//	$newSc1->setWeb("http://www.popfactory.fr/");
//	$newSc1->setLanguage("Fr");
//	$newSc1->setStatutCom(1);
//	$newSc1->save();
//
//	$newSc1->setName("POPDEV");
//	$newSc1->save();


	/*
	 * CAS2. OBJET UNIQUE
	 */

	echo '<br />CAS2 ----------------------------------------<br />';
	$initData = array(
					'ID' => '62100',
					'Nom' => 'POPDEV',
					'Web' => 'http://www.popfactory.fr/',
					'Langue' => 'Fr',
					'StatutCom' => '1',
					);


	$newSc2 = new ItemSociete($initData);
	$newSc2->setName("the pop-dev");
	$newSc2->save();


	/*
	 * CAS3. COLLECTION D'OBJET
	 */

	echo '<br />CAS3 ----------------------------------------<br />';
	$newScC1 = new ItemSocieteCollection();
	$scList = $newScC1->getSocietesByID(array('ID', 'Nom', 'Web', 'WebTag', 'Langue', 'StatutCom'), array('62100', '36706'));

	foreach ( $scList as $uniqID => $sc ) {

		$name = $sc->getName();
		$statutCom = $sc->getStatutCom();

		echo 'Name: ' . $name . '-->' . $statutCom . '<br \>';

		$sc->setName(mb_strtolower($name, PROJECT_CHARSET));
		$sc->save();
	}

	/*
	 * CAS4. METHODE DE COLLECTION D'OBJET VERSION 1
	 */

	echo '<br />CAS4 ----------------------------------------<br />';
	$newScC2 = new ItemSocieteCollection();
	$updated = $newScC2->putStatutComByID(3, array('62100', '36706'));
	echo 'updated rows: ' . $updated . '<br \>';


	/*
	 * CAS5. METHODE DE COLLECTION D'OBJET VERSION 2
	 */

	echo '<br />CAS5 ----------------------------------------<br />';
	$newScC3 = new ItemSocieteCollection();
	$updated = $newScC3->putSpecialStatutComByID(3, 4, array('62100', '36706'));
	echo 'updated rows: ' . $updated . '<br \>';





?>
</pre>