<?php
$mot_complementaire = array();

/**
 * Cette liste contient l'ensemble des préfixes et des suffixes par langue qu'on peut
 * marrier à des kwrefs pour chacun des sites. On classe ces 'fixes' dans un array à 3 dimensions
 * i.e. Array[SITE][Langue][singulier|pluriel].
 * 
 * Chaque compartiment du tableau contient lui même un array donnant l'info sur le 'fixe'.
 * Cette info est répartie sur 3 index:
 * - 'mot': le texte du 'fixe' avec l'espace avant ou après s'il doit y en avoir un.
 * - 'genre': prefixe ou suffixe
 * - 'levelOne': TRUE|FALSE => Est-ce qu'on peut marrier ce 'fixe' avec un kwref 
 *   ayant un niveau de référencement à 1 dans la table (=null en jargon di). 
 *   Si cet index est à false, on ne fera le mariage
 *   qu'avec les mots ayant le niveau de référencement 0 (-- en jargon di).
 */


// -----------------------------|
//              DI              |
// _____________________________|


//-----------------
// DI-Fr all levels
$mot_complementaire["di"]["Fr"]["singulier"][]  = array("mot"=>" industriel","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["di"]["Fr"]["pluriel"][]  = array("mot"=>" industriels","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["di"]["Fr"]["singulier"][]  = array("mot"=>" industrielle","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["di"]["Fr"]["pluriel"][]  = array("mot"=>" industrielles","genre"=>"suffixe","levelOne" => true);
 
// DI-Fr level -- only
$mot_complementaire["di"]["Fr"]["singulier"][]  = array("mot"=>"fabricant de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["Fr"]["singulier"][]  = array("mot"=>"fabricant d'","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["Fr"]["pluriel"][]  = array("mot"=>"fabricant de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["Fr"]["pluriel"][]  = array("mot"=>"fabricants de ","genre"=>"prefixe","levelOne" => false);
 

//-----------------
// Di-En all levels
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"industrial ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"industrial ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => true);
 
// DI-En level -- only
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"manufacturer of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"manufacturer of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"manufacturers of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"manufacturers of ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"supplier of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"supplier of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>"suppliers of ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>"suppliers of ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" specification","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" specification","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["singulier"][]  = array("mot"=>" specifications","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["En"]["pluriel"][]  = array("mot"=>" specifications","genre"=>"suffixe","levelOne" => false);


//-----------------
// DI-De all levels
$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"Industrie","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"Industrie","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"Industrie ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"Industrie ","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"industrieller ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"industrielle ","genre"=>"prefixe","levelOne" => true);

//DI-De level -- only
$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);

$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);

$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>" Bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>" Bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["singulier"][]  = array("mot"=>"bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["di"]["De"]["pluriel"][]  = array("mot"=>"bauer","genre"=>"suffixe","levelOne" => false);
 

//-----------------
// DI-Es all levels
$mot_complementaire["di"]["Es"]["singulier"][]  = array("mot"=>" industrial","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["di"]["Es"]["pluriel"][]  = array("mot"=>" industriales","genre"=>"suffixe","levelOne" => true);

// DI-Es level -- only
$mot_complementaire["di"]["Es"]["singulier"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["Es"]["pluriel"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["Es"]["pluriel"][]  = array("mot"=>"fabricantes de ","genre"=>"prefixe","levelOne" => false);
 

//-----------------
// DI-It all levels
$mot_complementaire["di"]["It"]["singulier"][]  = array("mot"=>" industriale","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["di"]["It"]["pluriel"][]  = array("mot"=>" industriali","genre"=>"suffixe","levelOne" => true);

// DI-It level -- only
$mot_complementaire["di"]["It"]["singulier"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["It"]["pluriel"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["di"]["It"]["pluriel"][]  = array("mot"=>"fabbricanti di ","genre"=>"prefixe","levelOne" => false);


// -----------------------------|
//              NE              |
// _____________________________|


//-----------------
// NE-Fr all levels
$mot_complementaire["ne"]["Fr"]["singulier"][]  = array("mot"=>" de bateau","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>" de bateaux","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["Fr"]["singulier"][]  = array("mot"=>"bateau ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>"bateaux ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["Fr"]["singulier"][]  = array("mot"=>" de voilier","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>" de voiliers","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["Fr"]["singulier"][]  = array("mot"=>" marine","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["singulier"][]  = array("mot"=>" marin","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>" marines","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>" marins","genre"=>"suffixe","levelOne" => true);
 
// NE-Fr level -- only
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>"fabricant d'","genre"=>"prefixe");
$mot_complementaire["ne"]["Fr"]["pluriel"][]  = array("mot"=>"fabricant de ","genre"=>"prefixe");
 
 
//-----------------
// NE-En all levels
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>"boat ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>"boat ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" for boat","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>" for boats","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" for boats","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>"sailboat ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>"sailboat ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>"marine ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>"marine ","genre"=>"prefixe","levelOne" => true);

// NE-En level -- only
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["singulier"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["En"]["pluriel"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
 

//-----------------
// NE-De all levels
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Boot","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Boots","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"Boot","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"Boots","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Schiff","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Schiffs","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"Schiff","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"Schiffs","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Segelboot","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Segelboot ","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"Marine ","genre"=>"prefixe","levelOne" => true);
 
// NE-De level -- only 
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>" Bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>" Bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["singulier"][]  = array("mot"=>"bauer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ne"]["De"]["pluriel"][]  = array("mot"=>"bauer","genre"=>"suffixe","levelOne" => false);
 

//-----------------
// NE-Es all levels
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" de barco","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]    = array("mot"=>" de barcos","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>"barco ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]    = array("mot"=>"barcos ","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>"embarcación ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]    = array("mot"=>"embarcaciones ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" de velero","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]    = array("mot"=>" de veleros","genre"=>"suffixe","levelOne" => true);

$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" marina","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" marino","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>" marinas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>" marinos","genre"=>"suffixe","levelOne" => true);

$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" náutica","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>" náutico","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>" náuticas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>" náuticos","genre"=>"suffixe","levelOne" => true);
 
// NE-Es level -- only 
$mot_complementaire["ne"]["Es"]["singulier"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ne"]["Es"]["pluriel"][]  = array("mot"=>"fabricantes de ","genre"=>"prefixe","levelOne" => false);
 

//-----------------
// NE-It all levels
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" per barca","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" per barche","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" di barca","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" di barche","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>"barca ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>"barche ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" per imbarcazione","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" per imbarcazioni","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>"imbarcazione ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>"imbarcazioni ","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" marina","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" marino","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" marine","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" marini","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" nautica","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>" nautico","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" nautiche","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>" nautici","genre"=>"suffixe","levelOne" => true);

// NE-It level -- only 
$mot_complementaire["ne"]["It"]["singulier"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ne"]["It"]["pluriel"][]  = array("mot"=>"fabbricanti di ","genre"=>"prefixe","levelOne" => false);


// -----------------------------|
//              AE              |
// _____________________________|

//-----------------
// AE-Fr all levels
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" moderne","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" modernes","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" ancienne","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" ancien","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" rustique","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" rustiques","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" contemporain","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" contemporaine","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" de bâtiment","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" de bâtiment","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" de maison","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" de maison","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" de jardin","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" de jardin","genre"=>"suffixe","levelOne" => true);
 
// AE-Fr level -- only
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" profesionnel","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" profesionnels","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["Fr"]["singulier"][]  = array("mot"=>" profesionnelle","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>" profesionnelles","genre"=>"suffixe","levelOne" => false);

$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>"fabricant d'","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["Fr"]["pluriel"][]  = array("mot"=>"fabricant de ","genre"=>"prefixe","levelOne" => false);


//-----------------
// AE-En all levels
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"design ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"design ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"architectural ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"architectural ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"modern ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"modern ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"rustic ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"rustic ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"contemporary ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"contemporary ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>" furniture","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>" furniture","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"building ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"building ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"home ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"home ","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"garden ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"garden ","genre"=>"prefixe","levelOne" => true);
 
// AE-En level -- only
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"commercial ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"commercial ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["ae"]["En"]["singulier"][]  = array("mot"=>"contract ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["En"]["pluriel"][]  = array("mot"=>"contract ","genre"=>"prefixe","levelOne" => false);
 

//-----------------
// AE-De all levels
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"design ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"design ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"design","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"design","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"designer ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"designer ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"designer","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"designer","genre"=>"prefixe","levelOne" => true);
 
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"modern ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"modern ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"moderne ","genre"=>"prefixe","levelOne" => true);

$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"rustikal ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"rustikal ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>" rustikal","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>" rustikal","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"möbel","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"möbel","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"möbel ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"möbel ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>" möbel","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>" möbel","genre"=>"suffixe","levelOne" => true);

$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"garten ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"garten ","genre"=>"prefixe","levelOne" => true);
 
// AE-De level -- only
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
 
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["ae"]["De"]["singulier"][]  = array("mot"=>"Gewerbe","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["De"]["pluriel"][]  = array("mot"=>"Gewerbe","genre"=>"prefixe","levelOne" => false);
 

//-----------------
// AE-Es all levels
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" moderna","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" modernas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" moderno","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" modernos","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" antigua","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" antiguas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" antiguo","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" antiguos","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" rústica","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" rústicas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" rústico","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" rústicos","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" contemporánea","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" contemporáneas","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" contemporáneo","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" contemporáneos","genre"=>"suffixe","levelOne" => true);

$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" de casa","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" de casa","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" de jardín","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" de jardín","genre"=>"suffixe","levelOne" => true);
 
// AE-Es level -- only
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>"fabricantes de ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["ae"]["Es"]["singulier"][]  = array("mot"=>" profesional","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["Es"]["pluriel"][]  = array("mot"=>" profesionales","genre"=>"suffixe","levelOne" => false);
 

//-----------------
// AE-It all levels
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" design","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" moderno","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" moderni","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" moderna","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" moderne","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" rustico","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" rustici","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" rustica","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" rustiche","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" contemporaneo","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" contemporanei","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" contemporanea","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" contemporanee","genre"=>"suffixe","levelOne" => true);

$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" per casa","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" di casa","genre"=>"suffixe","levelOne" => true);
 
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" da giardino","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" da giardino","genre"=>"suffixe","levelOne" => true);
 
// AE-It level -- only
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>"fabbricanti di ","genre"=>"prefixe","levelOne" => false);
 
$mot_complementaire["ae"]["It"]["singulier"][]  = array("mot"=>" professionale","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["ae"]["It"]["pluriel"][]  = array("mot"=>" professionali","genre"=>"suffixe","levelOne" => false);

// -----------------------------|
//              ME              |
// _____________________________|

//-----------------
// ME-Fr all levels
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" pour hôpitaux","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" pour hôpitaux","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" d'hôpital","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" d'hôpital","genre"=>"suffixe","levelOne" => true);
// ME-Fr level -- only
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" professionnel","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" professionnels","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" professionnelle","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" professionnelles","genre"=>"suffixe","levelOne" => false);

$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" médical","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" médicaux","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>" médicale","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>" médicales","genre"=>"suffixe","levelOne" => false);

$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>"fabricant de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["singulier"][] = array("mot"=>"fabricants de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>"fabricant de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Fr"]["pluriel"][] = array("mot"=>"fabricants de ","genre"=>"prefixe","levelOne" => false);

//-----------------
// ME-En all levels
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>"hospital ","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>"hospital ","genre"=>"prefixe","levelOne" => true);
// ME-En level -- only
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>" manufacturer","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>" manufacturers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>" supplier","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);

$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>" suppliers","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>"professional ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["En"]["singulier"][] = array("mot"=>"medical ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["En"]["pluriel"][] = array("mot"=>"medical ","genre"=>"prefixe","levelOne" => false);

//-----------------
// ME-De all levels
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Krankenhaus-","genre"=>"prefixe","levelOne" => true);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Krankenhaus-","genre"=>"prefixe","levelOne" => true);

// ME-De level -- only
$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>" Hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"hersteller","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Hersteller von ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>"Gewerbe","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Gewerbe","genre"=>"prefixe","levelOne" => false);

$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>"Medizinische ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["singulier"][] = array("mot"=>"Medizinischer ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Medizinische ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["De"]["pluriel"][] = array("mot"=>"Medizinisches ","genre"=>"prefixe","levelOne" => false);

//-----------------
// ME-Es all levels
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>" de hospital","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>" de hospital","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>" para hospitales","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>" para hospitales","genre"=>"suffixe","levelOne" => true);

// ME-Es level -- only
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>"fabricantes de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>"fabricante de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>"fabricantes de ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>" profesional","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>" profesionales","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>" médico","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>" médicos","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["singulier"][] = array("mot"=>" médica","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["Es"]["pluriel"][] = array("mot"=>" médicas","genre"=>"suffixe","levelOne" => false);

//-----------------
// ME-It all levels
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>" per ospedali","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>" per ospedali","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>" da ospedale","genre"=>"suffixe","levelOne" => true);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>" da ospedale","genre"=>"suffixe","levelOne" => true);

// ME-It level -- only
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>"fabbricanti di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>"fabbricante di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>"fabbricanti di ","genre"=>"prefixe","levelOne" => false);
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>" professionale","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>" professionali","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>" medica","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["It"]["singulier"][] = array("mot"=>" medico","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>" mediche","genre"=>"suffixe","levelOne" => false);
$mot_complementaire["me"]["It"]["pluriel"][] = array("mot"=>" medici","genre"=>"suffixe","levelOne" => false);

?>
