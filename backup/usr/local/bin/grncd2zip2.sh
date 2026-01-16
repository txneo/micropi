#grncd2zip - fetches and installs mp3-lo and mp4 files from GRN given the GRN language code

#grncd2zip.sh grncode iso "Language name" current_µPi_language(LNG)


cd /home/pi/www

wget -q -nv -O $1grn https://globalrecordings.net/es/language/$1
#grep "<br />GRN Language Number: " $1grn

#file download is based on the GRN language code displayed on the page drawn by the ISO
grncode=$(grep "Número de Idioma GRN: " $1grn |sed -e "s|<br />Número de Idioma GRN: ||")
#echo $grncode
#read prueba
#Define URLs
    mp4a="https://api.s.globalrecordings.net/files/language/mp4/$grncode.zip"
    mp3a="https://api.s.globalrecordings.net/files/language/mp3-low/$grncode.zip"

wget -nv -q -O $1mp3.zip $mp3a
if [ -f $1mp3.zip ]
  then
	#build directories in the SE structure according to the present language
    case "$3" in
       EN)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/GRN
       ;;
       FR)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/GRN
       ;; 
      ES)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/GRN
       ;;
    esac

    mkdir -p "$grnpth"
    unzip -j -d "$grnpth" $1mp3.zip >> /home/pi/www/db/$1_clonegrn.log
  else
   echo "$1mp3.zip Not found" >> /home/pi/www/db/$1_clonegrn.log
fi
rm $1mp3.zip
wget -nv -q -O $1mp4.zip $mp4a
if [ -f $1mp4.zip ]
  then
	#build directories in the SE structure according to the present language
    case "$3" in
       EN)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/GRN
       ;;
       FR)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/GRN
       ;; 
      ES)
         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/GRN
       ;;
    esac

    mkdir -p "$grnpth"
    unzip -j -d "$grnpth" $1mp4.zip >> /home/pi/www/db/$1_clonegrn.log
  else
   echo "$1mp4.zip Not found" >> /home/pi/www/db/$1_clonegrn.log 
fi

# Add links if they are not already there

if [ -d "/home/pi/www/scriptureearth.org/data/$1/audio" ]  
 then
   if [ ! -L /home/pi/www/Shared/audio/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/audio /home/pi/www/Shared/audio/"$2 - $1"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/video" ]  
 then
   if [ ! -L /home/pi/www/Shared/video/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$2 - $1"
   fi
fi

rm $1mp*.zip
rm $1grn
#wget -O $1mp4.zip $mp4a



# add the language unless already listed in the langlist
echo "$1,$2,GRN" >>/home/pi/www/db/langlist.csv
#mksab.sh # make tiles in SAB page
#wget -O 
# grnautold.sh "text_file_from wget of wget https://www.globalrecordings.net/es/language/zaw"
#grep -e "mp3" -e "avi" -e "zip" -e "pdf" $1 |grep "http" |sed -e 's/.*http/http/g' |sed -e 's/".*$//' | grep zip 

#https://api.s.globalrecordings.net/files/language/mp4/2453.zip
