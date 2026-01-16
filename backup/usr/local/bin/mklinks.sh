#!/bin/bash
# Makes links from CSV database

ls -l $1

while IFS=";" read -r ISO LOC SE
do
#
# Build links if they don't already exist 
#
if [ -d "/home/pi/www/scriptureearth.org/data/$ISO/audio" ]  
 then
   if [ ! -L /home/pi/www/Shared/audio/"$LOC - $ISO" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$ISO/audio /home/pi/www/Shared/audio/"$LOC - $ISO"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$ISO/video" ]  
 then
   if [ ! -L /home/pi/www/Shared/video/"$LOC - $ISO" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$ISO/video /home/pi/www/Shared/video/"$LOC - $ISO"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$ISO/PDF" ]  
 then
   if [ ! -L /home/pi/www/Shared/text/"$LOC - $ISO" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$ISO/PDF /home/pi/www/Shared/text/"$LOC - $ISO"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$ISO/study" ]  
 then
   if [ ! -L /home/pi/www/Shared/software/"$LOC - $ISO" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$ISO/study /home/pi/www/Shared/software/"$LOC - $ISO"
   fi
fi
done<"$1"

