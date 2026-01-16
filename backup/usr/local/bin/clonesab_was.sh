#!/bin/bash

## Get SAB Driectory from SE
#$1 = ISO code of lang 
#runs from www
# Get index file
#wget -v -m -r https://scriptureearth.org/data/$1/sab/$1/ 2>&1  | grep -v "odified \|index" | tee -a db/$1_clonese.log

if [ $# -ne 1 ] 
then
	echo 'ERROR: Takes one argument clonesab.sh $1
$1 = ISO code of lang '

exit
fi

wget -v -nc -r -np https://scriptureearth.org/data/$1/sab/

rm data/$1/sab/index.*

for d in data/$1/sab/*; do
  echo $d 

  if [ -f scriptureearth.org/$d/index.html ]; then
#	first=$(cat scriptureearth.org/data/$1/sab/$1/index.html |grep "location" |sed -e "s|^location.* '||" -e "s|';||")
	first=$(cat $d/index.html |grep "location" |sed -e "s|^location.* '||" -e "s|';||")
#  	echo "Here is where to wget the next line from " $first >>db/$1_clonese.log
  	echo "Here is where to wget the next line from " "https://scriptureearth.org/" $d"/"$first 

#	read stp
	wget -nv -m -r --reject "00e-Escrituras*,index.htm*" https://scriptureearth.org/$d/$first 2>&1 | tee -a db/$1_clonese.log
  else 
	echo "No SAB index.html found" >> db/$1_clonese.log
fi

done
#echo "Stop1 hit return to fcbhaud"
#read stp
fcbhaud.sh $1
#echo "Stop2 hit return to procsab"
#read stp
procsab.sh $1

#######################################################################################################

echo "cloneSAB End" >> db/$1_clonese.log

