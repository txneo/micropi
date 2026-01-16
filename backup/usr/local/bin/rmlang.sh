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

	find /home/pi/www/Shared/ -xtype l -delete  # Removes any broken link maybe we don't need the rest here

    if [ -L /home/pi/www/Shared/audio/"$2 - $1" ]
       then
         rm /home/pi/www/Shared/audio/"$2 - $1"
    fi

    if [ -L /home/pi/www/Shared/video/"$2 - $1" ]
       then
         rm /home/pi/www/Shared/video/"$2 - $1"
    fi

    if [ -L /home/pi/www/Shared/text/"$2 - $1" ]
       then
         rm /home/pi/www/Shared/text/"$2 - $1"
    fi

    if [ -L /home/pi/www/Shared/software/"$2 - $1" ]
       then
         rm /home/pi/www/Shared/software/"$2 - $1"
    fi

# 3. remove line from db/langlist.csv
#sed -i "$1,$2" db/langlist.csv
    grep -v "$1,$2" /home/pi/www/db/langlist.csv > /home/pi/www/db/langlist.csv.tmp
    mv /home/pi/www/db/langlist.csv.tmp /home/pi/www/db/langlist.csv

# 4. remove line from content/sab.html
    grep -v "$2" /home/pi/www/content/sab.html > /home/pi/www/content/sab.tmp
    mv /home/pi/www/content/sab.tmp /home/pi/www/content/sab.html

#5. Remove old file logs
    rm /home/pi/www/db/$1_*.log

#6. Remove autoload leftovers
    rm -r /home/pi/www/tmp/$1


#7	. Remove language from grn databases and set jsons
num=$(grep $1 /home/pi/www/5fish/grn-media/grn-progs-*.csv |wc -l)

if [ $num != 0 ]

  then
    grep $1 /home/pi/www/5fish/grn-media/grn-progs-*.csv >tmp/progs2del.txt  #Test if there is a
#    while read line 
	while IFS=, read -r iso rod prog prgname
     do  
      pscode=${line: -5:6} #get the program number

#      fn=$pscode".json"
	 fn=$prog"*.json"
#      dircode=${line: -5:2}
      rm /home/pi/www/5fish/grn-media/set/$fn
      dircode=${prog: -5:2}	 
#echo $dircode/$pscode
      rm -R /home/pi/www/5fish/grn-media/Audio_MP3_low/$dircode/$pscode/*
#      rmdir /home/pi/www/5fish/grn-media/Audio_MP3_low/$dircode
      rm -R /home/pi/www/5fish/grn-media/Slideshow_MP4/$dircode/$pscode/*
#      rmdir /home/pi/www/5fish/grn-media/Slideshow_MP4/$dircode
      rm -R /home/pi/www/5fish/grn-media/Slideshow_3GP/$dircode/$pscode/*
     done <tmp/progs2del.txt

   grep -v "$1" /home/pi/www/5fish/grn-media/grn-progs-MP3.csv > /home/pi/www/5fish/grn-media/grn-progs.tmp
   mv /home/pi/www/5fish/grn-media/grn-progs.tmp /home/pi/www/5fish/grn-media/grn-progs-MP3.csv
   grep -v "$1" /home/pi/www/5fish/grn-media/grn-progs-MP4.csv > /home/pi/www/5fish/grn-media/grn-progs1.tmp
   mv /home/pi/www/5fish/grn-media/grn-progs1.tmp /home/pi/www/5fish/grn-media/grn-progs-MP4.csv
   grep -v "$1" /home/pi/www/5fish/grn-media/grn-progs-3GP.csv > /home/pi/www/5fish/grn-media/grn-progs2.tmp
   mv /home/pi/www/5fish/grn-media/grn-progs2.tmp /home/pi/www/5fish/grn-media/grn-progs-3GP.csv
   grep -v "$1" /home/pi/www/5fish/grn-media/grn-progs-VMP4L.csv > /home/pi/www/5fish/grn-media/grn-progs3.tmp
   mv /home/pi/www/5fish/grn-media/grn-progs3.tmp /home/pi/www/5fish/grn-media/grn-progs-VMP4L.csv
   if [ ! -f "/home/pi/www/tmp/debug" ]
     #If not debugging, clean up
     then
      rm /home/pi/www/5fish/grn-media/*.tmp
	 rm /home/pi/www/db/*grnids.csv	
      rm progs2del.txt
   fi
fi

#8. Remove now broken links from grn-media
    find /home/pi/www/5fish/grn-media/ -xtype l -delete

#   else
#      echo "Error: <b> $1 - $2 </b>not found installed. <p> List of installed languages below."
#      echo "<p>"
#      cat /home/pi/www/db/langlist.csv
#      exit 1
#fi



#9. Remove empty directories from 5fish structure
find /home/pi/www/5fish/ -empty -type d -delete
#find /home/pi/www/data/ -empty -type d -delete
#find /home/pi/www/Shared/video/ -xtype l -delete
#find /home/pi/www/Shared/video/ -xtype l -delete

