<?php
$query =   'SELECT ID AS lastestID, ville, nom, dateDebut, idGroup 
			FROM Salon 
			WHERE idGroup='.$idGroup.'
			ORDER BY ID DESC';
$res= mysql_load_balanced_query( $query );
if(!$res){
	die('sql_error');
}else{
	$row = mysql_fetch_assoc($res);
	if($row['lastestID']==$idSalon){
		die('1');
	}else{
		die($row['lastestID'].'~'.$row["idGroup"].'~'.$row["nom"].'~'.$row["ville"].'~'.$row["dateDebut"]);
	}
}

