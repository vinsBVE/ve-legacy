<?php

/**
 * restriction d'adresses ip pour les acces aux environnements de dev
 * et a l'admin (private)
 */

//tableau des adresses ip autorisées
$tabAddresseIp = array(
	// LAN Interne
	'10.51.0.', 		// Plateforme de prepro
	'10.52.0.', 		// Client preprod interne
	'10.53.0.', 		// Client preprod externe
	'10.80.30.', 		// LAN FO Agarik
	'10.80.31.', 		// LAN DB Agarik
	'10.80.32.', 		// LAN WK Agarik
	'10.80.50.', 		// IP Interne du proxy
	'10.80.60.', 		// LAN Storage Agarik
	'172.25.9.', 		// Proxy
	'172.16.0.',        // VPN VirtualExpo
	'172.16.10.',       // Lan user
	'172.16.11.',       // Lan dev
	'172.16.13.',       // Lan admin-sys
	'172.16.100.',      // VELO vpn
	'172.16.140.',      // VELO folx stag
	'10.80.100.',       // VESO vpn
	'172.16.30.',       // Preprod

	// WAN / IP externe
	'82.235.225.247', 	// ligne free de secours VE
	'85.31.204.206', 	// Adresse IP WAN VirtualExpo
	'127.0.0.1', 		// Adresse de bouclage
	'221.232.126.102',  // IP CHINE
	
	'41.230.60.109',    // IP Tunisie

);

$tabDynDns = array(
    /*"popfactory.dyndns.org",*/

    /*"popdevsg.dyndns.org"*/
);

?>
