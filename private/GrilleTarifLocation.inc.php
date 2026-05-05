<?
// Taux de conversion
$CombienDeDollarsPourUnEuro = 1.17;

// Tarif en Euros : NB par palier / Tarif à l'unité pour ce palier
//	Ex : 	2000,0.6 : Les 2000 premières adresses coutent 0.6 pièce
//			3000,0.5,"2000 - 5000" : Les 3000 suivants (donc, de 2000 à 5000) coutent 0.5 pièce
$Tarif = array(	array(2000,0.5,"1000 - 2000"), 
				array(3000,0.3,"2000 - 5000"), 
				array(5000,0.2,"5000 - 10000"), 
				array(40000,0.1,"10000 - 50000"), 
				array(50000,0.08,"50000 - 100000"), 
				array(1000000,0.05,"&gt; 100000"));
?>
