#!/bin/bash

# collect filelist from ilvmexico.org page based on iso code

#

cd /home/pi/www

if [ ! -d /home/pi/www/scriptureearth.org/$1/PDF ] 
then
  mkdir --parents /home/pi/www/scriptureearth.org/data/$1/PDF
fi

wget -O "tmp/html" https://ilvmexico.org/literacyDisplay.php?iso=$1

grep "<div" tmp/html | sed -e 's| href="literacy_data|\nhttps://ilvmexico.org/literacy_data|g'| sed  -e 's|.pdf".*$|.pdf|g' |grep "literacy" |uniq >tmp/$1_outlist


#eliminate print versions and covers 

cat tmp/$1_outlist |grep -v "imprimir\|pasta" >tmp/$1_ilvlist

while read line 
do
echo $line
wget -nv -N -P "data/$1/PDF/" $line 2>&1  | grep -v "odified \|index" | tee -a db/$1_clonese.log
done<tmp/$1_ilvlist

if  [ ! -f /home/pi/www/tmp/debug ] 
  then
	rm /home/pi/www/tmp/$1_outlist
	rm /home/pi/www/tmp/$1_ilvlist
	rm /home/pi/www/tmp/html
fi
	 
