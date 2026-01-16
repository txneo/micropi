#!/bin/bash
if [ -d "/home/pi/www/scriptureearth.org/data/$1/audio" ]  
 then
   if [ ! -L /home/pi/www/Shared/audio/"$2 - $1" ]
     then
       ln -s -T /home/pi/www/scriptureearth.org/data/$1/audio/"$2" /home/pi/www/Shared/audio/"$2 - $1"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/video" ]  
 then
   if [ ! -L /home/pi/www/Shared/video/"$2 - $1" ]
     then
#       ln -s -T /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$3 - $1"
       ln -s -T /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$2 - $1"

   fi
fi

