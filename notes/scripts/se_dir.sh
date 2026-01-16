#!/bin/bash
#builds links to SE directory structure on device
# takes two arguments $1 = ISO code of lang
#                     $2 = Quoted String for readable name of Language"
#~build_lang zaw "Zapoteco de Mitla"

if [ $# -eq 0 ] 
  then
	echo 'takes two arguments se_dir.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
se_dir.sh zaw "Zapoteco de Mitla"'

  exit
fi
if [ $# -gt 2 ]  
  then
	echo 'takes two arguments se_dir.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
se_dir.sh zaw "Zapoteco de Mitla"'
  exit
fi

if [ -d /home/pi/www/scriptureearth.org/data/$1/audio ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/audio /home/pi/www/Shared/audio/"$2 - $1"
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/PDF" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/PDF /home/pi/www/Shared/text/"$2 - $1"
fi
if [ -d "/home/pi/www/scriptureearth.org/data/$1/study" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/study /home/pi/www/Shared/software/"$2 - $1"
fi
if [ -d "/home/pi/www/scriptureearth.org/data/$1/video" ]
 then
 ln -s /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$2 - $1"
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/sab" ]
 then
 # Add a Home button to all of the SAB files
   sed -i -e 's|<div class="navigation-top">$|<div class="navigation-top">  <span class="button"><a href="/content/index.html" title="Inicio">I</a></span>|' ./scriptureearth.org/data/$1/sab/*.html

#if the audio comes from fcbh, fix the SAB files to point to local audio
#sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/ZPGWBTN2DA/..\/audio/' sab/*.html 
   sed -i -e 's/http:\/\/cloud.faithcomesbyhearing.com\/mp3audiobibles2\/[A-Z]*[0-9]*[A-Z]*/..\/audio/' ./scriptureearth.org/data/$1/sab/*.html 

# Add a new tile for this Bible to the SAB page
   FF=$(exec ls data/$1/sab/*.html | head -n1)
#echo $FF
   sed -i -e 's|<div class="row 10%">\s\+$|<div class="row 10%">\n <div class="6u"><a href="/'"$FF"'" class="button icon fa-book">'"$2"'</a></div>|' ./content/sab.html									

fi

