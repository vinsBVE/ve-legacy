#!/bin/bash

cd /home/dirind/www/devy/images_di/photo-vo/

cpt=0

for i in *;do
   idphoto=${i%.*}
   time convert /home/dirind/www/devy/images_di/photo-vo/$i  -resize 200x200  -gamma 1.2  -sharpen +5x1  -background "#FFFFFF" -flatten -strip -profile '/home/dirind/www/www/pdf/icc_profile/RGB.icc' -quality 80 /home/dirind/www/devy/images_di/photo-m/$idphoto.gif
   cpt=$(expr $cpt + 1)
   echo $cpt
done
