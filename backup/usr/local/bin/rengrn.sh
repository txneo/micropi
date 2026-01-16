#!/bin/bash
#             $1    $2        $3          $2
# $rengrn.sh ISO GRNCODE "Common Name" en|fr|es (Language to translate into) GRNcode debug

cd /home/pi/www

case $4 in
       EN|en)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Words of Life"
         translng="en"
       ;;
       FR|fr)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Paroles de Vie"
         translng="fr"
       ;; 
      ES|es)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Palabras de Vida"
         translng="es"
       ;;
esac
  grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/GRN
ls -1 "$grnpth" > $1names3
 
while IFS= read str
do

#  Trim filemane to remove program set name
	stsr="$(echo $str |sed 's/^.*\([A-Z][0-9]\{2,5\}\)/\1/')"
#	echo "Post Sed - $stsr"
	if [ "$translng" != "en" ] # If we're not in english, translate the filenames
	then {
#		ttsr="$(trans -b -e bing -j :$translng $stsr)"
		ttsr="$(trans -b -e google -j :$translng $stsr)"
	echo "$1 $translang From: -$stsr- To -$ttsr-" >> $1grntrans.txt
	} else {
	ttsr=$stsr
	}
	fi
#	echo "Post if - $ttsr"
	mv "$grnpth/$str" "$grnpth/$ttsr" 

#### 5fish structure needs the original filenames

#        prognum="$(echo $ttsr |sed -e 's/^.*\([A-Z][0-9]\{2,5\}\)/\1/' -e 's|[A-Z]\?[0-9]\{3,4\}\s\([[:alpha:][:punct:]]*\s\)*\([0-9]*\)\.mp[3-4]|\2|')"

        prognum="$(echo $ttsr |sed -e 's|.*\s\([0-9]\{5,6\}\)\.mp[3-4]$|\1|')"
        dirnum=${prognum:0:2}

        if [ ! -d "/home/pi/www/5fish/grn-media/Audio_MP3_low/$dirnum/$prognum" ]
          then
	    mkdir --parents "/home/pi/www/5fish/grn-media/Audio_MP3_low/$dirnum/$prognum"
        fi
        if [ ! -L "/home/pi/www/5fish/grn-media/Audio_MP3_low/$dirnum/$prognum/$str" ]  
          then
            ln -s -T "$grnpth/$ttsr" "/home/pi/www/5fish/grn-media/Audio_MP3_low/$dirnum/$prognum/$str"  #build link to modified filename with original, full filename
        fi

echo $1","$2","$prognum >>/home/pi/www/5fish/grn-media/grn-progs-MP3.csv

done <$1names3

sort /home/pi/www/5fish/grn-media/grn-progs-MP3.csv | uniq > /home/pi/www/5fish/grn-media/grn-progs-MP3.tmp
mv /home/pi/www/5fish/grn-media/grn-progs-MP3.tmp /home/pi/www/5fish/grn-media/grn-progs-MP3.csv 
 	

#################################### Now do the MP4 & 3GP file(s)

    case "$4" in
       EN|en)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Words of Life"
       ;;
       FR|fr)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Paroles de Vie"
       ;; 
      ES|es)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Palabras de Vida"
       ;;
    esac
  grnpth=/home/pi/www/scriptureearth.org/data/$1/video/GRN
#ls -1 "$grnpth"/*.mp4 | sed -e "s|'$grnpth'||" > $1names4
ls -w 1 "$grnpth" | grep "mp4" >$1names4
while IFS= read str
do
	stsr="$(echo $str |sed 's/^.*\([A-Z][0-9]\{2,5\}\)/\1/')"
	if [ "$translng" != "en" ] 
	then {
#		ttsr="$(trans -b -e bing -j en:$translng $stsr)"
		ttsr="$(trans -b -e google -j en:$translng $stsr)"
		echo "$1 $translang From: -$stsr- To -$ttsr-" >> $1grntrans.txt

	} else {
	ttsr=$stsr
	}
	fi
	mv "$grnpth/$str" "$grnpth/$ttsr" 

# Here add links to renamed files using origianl names 

        prognum="$(echo $ttsr |sed -e 's|.*\s\([0-9]\{5,6\}\)\.mp4$|\1|')"
        dirnum=${prognum:0:2}

        if [ ! -d "/home/pi/www/5fish/grn-media/Slideshow_MP4/$dirnum/$prognum" ]
          then
	    mkdir --parents "/home/pi/www/5fish/grn-media/Slideshow_MP4/$dirnum/$prognum"
        fi
        if [ ! -L "/home/pi/www/5fish/grn-media/Slideshow_MP4/$dirnum/$prognum/$str" ]
          then
            ln -s -T "$grnpth/$ttsr" "/home/pi/www/5fish/grn-media/Slideshow_MP4/$dirnum/$prognum/$str"
        fi

echo $1","$2","$prognum >>/home/pi/www/5fish/grn-media/grn-progs-MP4.csv

done <$1names4

############################################################
# Same for 3GP files
#ls -1 "$grnpth"/*.3gp | sed -e "s|'$grnpth'||" > $1names3g
ls -w 1 "$grnpth" | grep "3gp" >$1names3g
while IFS= read str
do
	stsr="$(echo $str |sed 's/^.*\([A-Z][0-9]\{2,5\}\)/\1/')"
	if [ "$translng" != "en" ] 
	then {
#		ttsr="$(trans -b -e bing -j en:$translng $stsr)"
		ttsr="$(trans -b -e google -j en:$translng $stsr)"
		echo "$1 $translang From: -$stsr- To -$ttsr-" >> $1grntrans.txt

	} else {

	ttsr=$stsr

	}
	fi
	mv "$grnpth/$str" "$grnpth/$ttsr" 

# Here add links to renamed files using origianl names 

        prognum="$(echo $ttsr |sed -e 's|.*\s\([0-9]\{5,6\}\)\.3gp$|\1|')"
        dirnum=${prognum:0:2}

        if [ ! -d "/home/pi/www/5fish/grn-media/Slideshow_3GP/$dirnum/$prognum" ]
          then
	    mkdir --parents "/home/pi/www/5fish/grn-media/Slideshow_3GP/$dirnum/$prognum"
        fi
        if [ ! -L "/home/pi/www/5fish/grn-media/Slideshow_3GP/$dirnum/$prognum/$str" ]
          then
            ln -s -T "$grnpth/$ttsr" "/home/pi/www/5fish/grn-media/Slideshow_3GP/$dirnum/$prognum/$str"
        fi

echo $1","$2","$prognum >>/home/pi/www/5fish/grn-media/grn-progs-3GP.csv

done <$1names3g

sort /home/pi/www/5fish/grn-media/grn-progs-3GP.csv | uniq > /home/pi/www/5fish/grn-media/grn-progs-3GP.tmp
mv /home/pi/www/5fish/grn-media/grn-progs-3GP.tmp /home/pi/www/5fish/grn-media/grn-progs-3GP.csv 

if [ ! -f "/home/pi/www/tmp/debug" ]
  then
   rm "$1names*.*"
   rm "$1grntrans.txt"
#   rm "$1names3"
fi
##### Get metadata and pictures
/usr/local/bin/getgrnmet.sh $translang

# Here we need to build the JSON structures. 

