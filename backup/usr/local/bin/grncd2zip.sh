#grncd2zip - fetches and installs mp3-lo and mp4 files from GRN given the GRN language code
#               $1   $2          $3         $4
#grncd2zip.sh  iso grncode "Language name"  EN


cd /home/pi/www
#Old way scrape webpage
#	wget -q -nv -O $1grn https://globalrecordings.net/es/language/$1 2>&1 | tee -a db/$1_clonegrn.log
	#grep "<br />GRN Language Number: " $1grn
	#file download is based on the GRN language code displayed on the page drawn by the ISO
#	grncode=$(grep "Número de Idioma GRN: " $1grn |sed -e "s|<br />Número de Idioma GRN: ||")
#	echo "GRN Language Code: " $grncode >> /home/pi/www/db/$1_clonegrn.log

# New way get GRN Code from GRN API
#wget -O $1grn.json https://api.globalrecordings.net/feeds/iso/zaw.json?app=4&v=8&prettyprint
echo "GRN Language Code: " $2 >> /home/pi/www/db/$1_clonegrn.log
mp4a="https://api.s.globalrecordings.net/files/language/mp4/$2.zip"
#	mp4a="https://api.s.globalrecordings.net/files/language/v-mp4-low/$1.zip"
mp3a="https://api.s.globalrecordings.net/files/language/mp3-low/$2.zip"
gpa="https://api.s.globalrecordings.net/files/language/3gp/$2.zip"
################### Get MP3s  
wget -nv -q -O $1mp3.zip $mp3a 2>&1 | tee -a db/$1_clonegrn.log
err1=$?
	#echo "Error Code1: " $err1 

if [ $err1 -eq 0 ]
	#if [ -f $1mp3.zip ]
then {
	#build directories in the SE structure according to the present language
#	    case "$4" in
#	       EN|en)
#	         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Words of Life"
#	       ;;
#	       FR|fr)
#	         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Paroles de Vie"
#	       ;; 
#	      ES|es)
#	         grnpth=/home/pi/www/scriptureearth.org/data/$1/audio/"Palabras de Vida"
#	       ;;
#	    esac
	grnpth="/home/pi/www/scriptureearth.org/data/$1/audio/GRN"
	mkdir --parents "$grnpth"
	#Unzip MP3s into the new directories
	unzip -j -d "$grnpth" $1mp3.zip >> /home/pi/www/db/$1_clonegrn.log
	# add the language unless already listed in the langlist
	grep -qxF "$1,$3,GRN,$2" /home/pi/www/db/langlist.csv  || echo "$1,$3,GRN,$2" >> /home/pi/www/db/langlist.csv
	} else {
	   	echo "$1mp3.zip wget error" >> /home/pi/www/db/$1_clonegrn.log
 	}
fi

#######################################
#Now get the MP4s 

wget -nv -q -O $1mp4.zip $mp4a 2>&1 | tee -a db/$1_clonegrn.log 
err2=$?

if [ -f "/home/pi/www/tmp/debug" ]
  then
echo "Error Code2: " $err2 >> /home/pi/www/db/$1_clonegrn.log 
fi

if [ $err2 -eq 0 ]

#if [ -f $1mp4.zip ]
  then {
	#build directories in the SE structure according to the present language
    case "$4" in
       EN|en)
  #       grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Words of Life"
	 lclng="en"
       ;;
       FR|fr)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Paroles de Vie"
	 lclng="fr"
       ;; 
      ES|es)
#         grnpth=/home/pi/www/scriptureearth.org/data/$1/video/"Palabras de Vida"
	 lclng="es"
       ;;
    esac
    grnpth="/home/pi/www/scriptureearth.org/data/$1/video/GRN"
    mkdir --parents "$grnpth"
    unzip -j -d "$grnpth" $1mp4.zip >> /home/pi/www/db/$1_clonegrn.log

# add the language unless already listed in the langlist
    grep -qxF "$1,$3,GRN" /home/pi/www/db/langlist.csv  || echo "$1,$3,GRN" >> /home/pi/www/db/langlist.csv
  } else {
   echo "$1mp4.zip wget Error" >> /home/pi/www/db/$1_clonegrn.log 
   }
fi
##############################################
#Now get the 3GP video file
wget -nv -q -O $1gp.zip $gpa 2>&1 | tee -a db/$1_clonegrn.log
err3=$?

if [ -f "/home/pi/www/tmp/debug" ]
  then
echo "Error Code3: " $err3 >> /home/pi/www/db/$1_clonegrn.log
fi

if [ $err3 -eq 0 ]

#if [ -f $1mp4.zip ]
  then {
	#build directories in the SE structure according to the present language
    case "$4" in
       EN|en)
	 lclng="en"
       ;;
       FR|fr)
	 lclng="fr"
       ;; 
      ES|es)
	 lclng="es"
       ;;
    esac
    grnpth="/home/pi/www/scriptureearth.org/data/$1/video/GRN"
    mkdir --parents "$grnpth"
    unzip -j -d "$grnpth" $1gp.zip >> /home/pi/www/db/$1_clonegrn.log

# add the language unless already listed in the langlist
    grep -qxF "$1,$3,GRN" /home/pi/www/db/langlist.csv  || echo "$1,$3,GRN" >> /home/pi/www/db/langlist.csv
  } else {
   echo "$1gp.zip Error" >> /home/pi/www/db/$1_clonegrn.log 
   }
fi

#####################################
#Make sure there are symlinks
if [ -d "/home/pi/www/scriptureearth.org/data/$1/audio" ]  
 then
   if [ ! -L /home/pi/www/Shared/audio/"$3 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/audio /home/pi/www/Shared/audio/"$3 - $1"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/video" ]  
 then
   if [ ! -L /home/pi/www/Shared/video/"$3 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/video /home/pi/www/Shared/video/"$3 - $1"
   fi
fi
##############################################
#Unless debugging
if [ ! -f "/home/pi/www/tmp/debug" ]
  then
#Clean Up
  rm $1mp3.zip
  rm $1mp4.zip
  rm $1gp.zip
  rm $1grn
  rm *.json
fi

# add the language unless already listed in the langlist
#grep -qxF "$1,$3,GRN" /home/pi/www/db/langlist.csv  || echo "$1,$3,GRN" >> /home/pi/www/db/langlist.csv

# trim and translate filenames and build 5fish structure for this language
# rengrn.sh ISO 
/usr/local/bin/rengrn.sh $1 $2 "$3" $lclng 




