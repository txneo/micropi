#!/bin/bash
# Gets contents of language directory from Scripture Earth
# runs fcbhaud.sh if it finds no audio directory indicating that audio is on the FCBH site.
# Sets up SAB by editing its files to point to local audio and places a tile in the sab.html page
#
#
# clonese {Ethnologue_Code} {"Familiar Name for Language"}
# clonese zaw "Zapoteco de Mitla"
# Downloaded data will be in /home/pi/www/scriptureearth.org/data/{Ethnologue_Code}
#Portal needs to be OFF for this to run.
#
if [ $# -ne 4 ] 
then
	echo 'ERROR: Takes four arguments clonese.sh $1 $2 $3 $4
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
$3 = Get Youtube Videos y or n
$4 = get literacy data from ilvmexico.org
clonese.sh zaw "Zapoteco de Mitla" y y'

exit
fi

cd /home/pi/www
echo "Begin Autoload clonese.sh" $1 $2 $3 $4 date >>/home/pi/www/db/$1_clonese.log
# Get everything exept SAB directory
#wget -nv -m -I data/$1 -X data/$1/sab --reject "index.htm*" https://scriptureearth.org/data/$1/ 2>&1 | tee -a db/$1_clonese.log
# Get everything exept SAB and viewer directories 
#wget -nv -m -I data/$1 -X data/$1/sab,data/$1/viewer --reject "index.htm*" --restrict-file-names=nocontrol https://scriptureearth.org/data/$1/ 2>&1  | grep -v "odified \|index" | tee -a db/$1_clonese.log
wget -nv -m -I data/$1 -X data/$1/sab,data/$1/viewer --reject "index.htm*" https://scriptureearth.org/data/$1/ 2>&1 | grep -v "odified \|index" | tee -a db/$1_clonese.log


echo "########################## WGET1 complete HTTP" >> db/$1_clonese.log

# Get SAB directory

clonesab.sh $1

echo "########################## Clone SAB complete" >> db/$1_clonese.log


##sab processing moved to clonesab.sh including fcbh audio fetching


#
# Build links if they don't already exist 
#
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

if [ -d "/home/pi/www/scriptureearth.org/data/$1/PDF" ]  
 then
   if [ ! -L /home/pi/www/Shared/text/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/PDF /home/pi/www/Shared/text/"$2 - $1"
   fi
fi

if [ -d "/home/pi/www/scriptureearth.org/data/$1/study" ]  
 then
   if [ ! -L /home/pi/www/Shared/software/"$2 - $1" ]
     then
       ln -s /home/pi/www/scriptureearth.org/data/$1/study /home/pi/www/Shared/software/"$2 - $1"
   fi
fi

#
# Get Apps from Scritptoria
# https://scriptureearth.org/data/findapkURL.php?ISO=iso
#
echo "########################## Get Apps from Scriptoria" >>/home/pi/www/db/$1_clonese.log
wget -nv -O $1apps1.txt https://scriptureearth.org/data/findapkURL.php?ISO=$1 
sed -e 's|https|\nhttps|g' $1apps1.txt | sed -e 's|</b.*||g' |grep "https" >$1apps.txt
rm $1apps1.txt
# Are there any apps avaialbel like this? 
if test  '$(wc -l '$1apps.txt') -ne 0' 
 then   # Yes, go get them

	if [ ! -d ./scriptureearth.org/data/$1/study ]; then
		mkdir -p ./scriptureearth.org/data/$1/study
		ln -s /home/pi/www/scriptureearth.org/data/$1/study /home/pi/www/Shared/software/"$2 - $1"
	fi
	cd ./scriptureearth.org/data/$1/study
	while read p; do
		#wget -nv -O ./scriptureearth.org/data/$1/study/$1 $p 2>&1 | tee -a db/$1_clonese.log
		wget -nv --content-disposition $p 2>&1 | tee -a /home/pi/www/db/$1_clonese.log
	done </home/pi/www/$1apps.txt
	cd /home/pi/www
 else
     echo "No APKs found on Scriptoria"
fi
rm $1apps.txt

# Get videos off of youtube if the third argument is "y" 
if [ $3 == "y" ]; 
  then
    echo "########################## Get Videos with getytvids.sh" >>/home/pi/www/db/$1_clonese.log
    getytvids.sh $1 >>/home/pi/www/db/$1_clonese.log
#    echo "########################## Get Videos with gtlytvids.sh" >>/home/pi/www/db/$1_clonese.log
#    gtlytvids.sh $1
    echo "########################## Get FCBH Videos " >>/home/pi/www/db/$1_clonese.log
    fcbhfilms.sh $1 $2 >>/home/pi/www/db/$1_clonese.log
fi
# Jesus Film?
echo "########################## Get Jesus Film" >>/home/pi/www/db/$1_clonese.log

getjf.sh $1 >>/home/pi/www/db/$1_clonese.log
# Get docs from ilvmexico.org if the fourth argument is "y" 
if [ $4 == "y" ];
  then
   echo "########################## Get Literacy meterials with getilv.sh" >>/home/pi/www/db/$1_clonese.log
   cloneilv.sh $1
fi 
# keep track of languages loaded on device
echo "$1,$2,SE,    " >> /home/pi/www/db/langlist.csv
DT=$(exec date)
echo  $DT 
chown -R www-data /home/pi/www/*
echo $DT - "clonese.sh complete" >>/home/pi/www/db/$1_clonese.log

