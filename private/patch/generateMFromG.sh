#!/bin/sh
if [ "$1" != "" ]
then
    SITE=$1
else
	echo "usage generateMFromG.sh (di|ae|ne) (prod|news)"
	exit
fi

if [ "$2" = "prod" ]
then
	#photo
	SRC=photo-g
	TGT=photo-m
else
	if [ "$2" = "news" ]
	then
		#press
		SRC=press-g
		TGT=press-m
	else
		echo "usage generateMFromG.sh (di|ae|ne) (prod|news)"
		exit
	fi
fi

PWD=`pwd`
cd /home/dirind/www/www/images_$SITE/

I=0
for IMG in `ls $SRC`
do
	I=`expr $I + 1`
	if [ -f $TGT/$IMG ]
	then
		true
	else
		if [ -d $TGT/$IMG ]
		then
			true
		else
			echo todo : $SRC/$IMG `ls -ld $SRC/$IMG`
			convert $SRC/$IMG -resize 200x200 $TGT/$IMG && chown apache:apache $TGT/$IMG && chmod 666 $TGT/$IMG
		fi
	fi
	R=`expr $I % 5000`
	if [ $R -eq 0 ]
	then
		echo `date +%H:%M:%S` : $I - $IMG
	fi
done

cd $PWD
