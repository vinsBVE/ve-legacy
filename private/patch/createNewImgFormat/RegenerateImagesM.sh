#!/bin/bash
if (( "$#" < "1" ))
then
   echo "Syntax: $0 (di|ne|ae|me)"
   exit
else
   SITE_ID=$1
fi
cd /home/dirind/www/www/pdf/repository_$SITE_ID/
societes=`ls /home/dirind/www/www/pdf/repository_$SITE_ID`
for societe in $societes
do
if [ -d $societe ];
   then
       pdfList=`ls ./$societe/*b.jpg`
       for i in $pdfList
       do
         fn=${i%b.jpg}

         # Si l'image "b" existe et la "p" n'existe pas, on retaille les images "m" et "p".
         if [ -f $fn"b.jpg" -a ! -f $fn"p.jpg" ];
         then
            `convert $fn"b.jpg" -resize x210 -gamma 1.2 -quality 75 $fn"m.jpg"`
            echo "Regenerate "$fn"m.jpg"

            `convert $fn"b.jpg" -resize x130 -gamma 1.2 -quality 75 $fn"p.jpg"`
            echo "Regenerate "$fn"p.jpg"
         fi
       done
   fi
done
