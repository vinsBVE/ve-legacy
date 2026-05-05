#!/bin/bash

READYDATE=`date +%y%m%d%H%M`
PATHFILE="/vol/vol_shares/Informatique/logavaya"
ORIGLOG="/vol/vol_shares/Informatique/logavaya/$1/logavaya.txt"
AFTERLOG="/vol/vol_shares/Informatique/logavaya/preprod/logavayagood.txt"
READYPHP="/vol/vol_shares/Informatique/logavaya/postprod/readyphp.$READYDATE.csv"
READYPHPR="/vol/vol_shares/Informatique/logavaya/postprod/readyphp.$READYDATE.r.csv"
MAIL="/vol/vol_shares/Informatique/logavaya/preprod/mailavaya"

rm -f $ORIGLOG 
cat /vol/vol_shares/Informatique/logavaya/$1/log* > $ORIGLOG
cp /vol/vol_shares/Informatique/logavaya/$1/*  /vol/vol_shares/Informatique/logavaya/backup/

if [ -f "$AFTERLOG" ]; then

	echo "DELETE OLD LOG A CREAT A NEW ONE"
	echo " " 
	rm -f $AFTERLOG
	grep CMLOGGING $ORIGLOG | grep ',O,' | grep -v VICAIRE | sed 's/\ /\%/g'>> $AFTERLOG
	grep CMLOGGING $ORIGLOG | grep ',I,' | grep -v VICAIRE | sed 's/\ /\%/g'>> $AFTERLOG
	cat $AFTERLOG

else 
	echo "CREATING A NEW LOG FILE"
	echo " "
	grep CMLOGGING $ORIGLOG | grep ',O,' | grep -v VICAIRE |  sed 's/\ /\%/g' >> $AFTERLOG
	grep CMLOGGING $ORIGLOG | grep ',I,' | grep -v VICAIRE | sed 's/\ /\%/g'>> $AFTERLOG
  cat $AFTERLOG
fi

#echo "ville"";""num_1"";""num_2"";""type_appel"";""Jour"";""Heure"";""Numero de destination"";""code_destination"";""pays"";""Duree de l'appel"";""montant"";""Numero source" >> $READYPHP
AVAYAISUP=`cat $ORIGLOG`
if [ -n "$AVAYAISUP" ];
then
	echo "then"
	for I in $(cat $AFTERLOG) ;
	do
	DATE=`echo $I | cut -c34-43`
	TIME=`echo $I | cut -c44-48`
	CALLDUR=`echo $I | cut -d, -f2`
	CALLDURATIONS=`echo $CALLDUR | cut -c7-8 | sed 's/^0\+//'`
	typeset -i CALLDURATIONS
	CALLDURATIONM=`echo $CALLDUR | cut -c4-5 | sed 's/^0\+//'`
	typeset -i CALLDURATIONM
	CALLDURATIONM=`expr $CALLDURATIONM \* 60`
	CALLDURATIONH=`echo $CALLDUR | cut -c1-2 | sed 's/^0\+//'`
	typeset -i CALLDURATIONH                                                             
	CALLDURATIONH=`expr $CALLDURATIONH \* 3600`
	CALLDURATION=10
	typeset -i CALLDURATION
	CALLDURATION=`expr $CALLDURATIONS + $CALLDURATIONM`
	CALLDURATION=`expr $CALLDURATION + $CALLDURATIONH`
	#RINGTIME=`echo $I | cut -d, -f3`
	INTERNALNUM=`echo $I | cut -d, -f4 `
	INTOUT=`echo $I | cut -d, -f5`
	#DIRECTIONNUM=`echo $I | cut -d, -f6`
	DIRECTIONNUMPHASE2=`echo $I | cut -d, -f7`
	#USERVE=`echo $I | cut -d, -f8`
	echo "ville"";""num_1"";""num_2"";"$INTOUT";"$DATE";"$TIME";"$DIRECTIONNUMPHASE2";""code_destination"";""pays"";"$CALLDURATION";""montant"";"$INTERNALNUM >> $READYPHP
	done
else
	echo "Aucun fichier logavaya" > $MAIL
	mail -a "From: sysop@virtual-expo.com" -s "[$(hostname)] LOG AVAYA ARRETER" sysop@virtual-expo.com < $MAIL
fi
php /vol/vol_shares/Informatique/logavaya/insere_to_sql.php  $READYPHP > $READYPHPR
rm -f /vol/vol_shares/Informatique/logavaya/$1/log* 

