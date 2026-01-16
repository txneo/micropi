#!/bin/bash
# delete language
# $rmlang.sh $1 $2

# 1. remove lang files from scriptureearth.org/data
# 2. remove links from Shared/audio, video, text, software
# 3. remove line from db/langlist.csv
# 4. remove line from content/sab.html

if [ $# -ne 2 ]
then
	echo 'takes two arguments clonese.sh $1 $2
$1 = ISO code of lang
$2 = "Quoted String for common name of Language"
rmlang.sh zaw "Zapoteco de Mitla"'
exit
fi

#if  grep -q "$1.*$2" /home/pi/www/db/langlist.csv 

#  then

cd /home/pi/www
# 1. remove lang files from scriptureearth.org/data

rm -r scriptureearth.org/data/$1

# 2. remove links from Shared/audio, video, text, software

if [ -L /home/pi/www/Shared/audio/"$2 - $1" ]
 then
    rm /home/pi/www/Shared/audio/"$2 - $1"
fi
# rm Shared/audio/"$2 - $1"
rm /home/pi/www/Shared/video/"$2 - $1"
rm /home/pi/www/Shared/text/"$2 - $1"
rm /home/pi/www/Shared/software/"$2 - $1"
# 3. remove line from db/langlist.csv
#sed -i "$1,$2" db/langlist.csv
grep -v "$1,$2" /home/pi/www/db/langlist.csv > /home/pi/www/db/langlist.csv.tmp
mv /home/pi/www/db/langlist.csv.tmp /home/pi/www/db/langlist.csv

# 4. remove line from content/sab.html
grep -v "$2" /home/pi/www/content/sab.html > /home/pi/www/content/sab.tmp
mv /home/pi/www/content/sab.tmp /home/pi/www/content/sab.html

#5. Remove old file logs
rm /home/pi/www/db/$1_*.log

#   else
#      echo "Combination: $1 - $2 not found. List of installed languages below."
#      echo "<p>"
#      cat /home/pi/www/db/langlist.csv
#      exit 1
#fi

