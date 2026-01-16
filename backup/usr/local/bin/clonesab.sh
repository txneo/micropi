#!/bin/bash

## Get SAB Driectory from SE
# modified to adapt to new SE directory structure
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

for d in scriptureearth.org/data/$1/sab/*; do
  echo "Found Dir :"$d >>db/$1_clonese.log
  if [[ "$d" == *"micropi"* ]]; then
#	echo "Found sub" >>db/$1_clonese.log
  if [ -f $d/index.html ]; then
	first=$(cat $d/index.html |grep "location" |sed -e "s|^location.* '||" -e "s|';||")
 	echo "Here is where to wget the next line from " "https://"$d"/"$first >>db/$1_clonese.log
	wget -nv -m -r --reject "00e-Escrituras*,index.htm*" https://$d/$first 2>&1 | tee -a db/$1_clonese.log	
  else 
	echo "No SAB index.html found" >> db/$1_clonese.log
fi
fi
done
fcbhaud.sh $1
procsab.sh $1

#######################################################################################################

echo "cloneSAB End" >> db/$1_clonese.log

