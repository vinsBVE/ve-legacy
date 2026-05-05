#!/bin/sh
if [ "$1" != "" ]
then
        SITE=$1
else
        echo "usage $0 (di|ae|ne)"
        exit
fi

SRC=photo-g
TGT=photo-g.new
PWD=`pwd`
cd /home/dirind/www/www/images_$SITE/

I=0
for IMG in `ls $SRC`
do
        I=`expr $I + 1`
        #if [ $I -eq 10 ]
        #then
        #       exit
        #fi
        #echo `ls -l $SRC/$IMG`
        IDENTIFY=`identify -format "%[fx:w]x%[fx:h]" $SRC/$IMG`
        W=`echo $IDENTIFY | sed -e "s/x[0-9]*//"`
        if [ $W -gt 700 ]
        then
                echo $IMG : w=$W
                convert $SRC/$IMG -resize 700x600 $TGT/$IMG && chown apache:apache $TGT/$IMG && chmod 666 $TGT/$IMG
        else
                H=`echo $IDENTIFY | sed -e "s/[0-9]*x//"`
                if [ $H -gt 600 ]
                then
                        echo $IMG : h=$H
                        convert $SRC/$IMG -resize 700x600 $TGT/$IMG && chown apache:apache $TGT/$IMG && chmod 666 $TGT/$IMG
                fi
        fi
        #echo /images_$SITE/`ls $TGT/$IMG`
        R=`expr $I % 5000`
        if [ $R -eq 0 ]
        then
                #true
                echo `date +%H:%M:%S` : $I - $IMG
        fi
done

cd $PWD
