#!/bin/bash
#have1q=`grep $1 /home/pi/www/5fish/grn-media/grn-progs-MP3.csv`
#if [ -z "$have1q" ]
#  then
#    break
#  else
#    line=$(grep $1 /home/pi/www/5fish/grn-media/grn-progs-MP3.csv)
#    pscode=${line: -5:6} #get the program number
#    fn=$pscode".json"
#    rm /home/pi/www/5fish/grn-media/set/$fn
#fi
num=$(grep $1 /home/pi/www/5fish/grn-media/grn-progs-MP*.csv |wc -l)
 if [ $num != 0 ]

  then

grep $1 /home/pi/www/5fish/grn-media/grn-progs-MP*.csv >progs2del.txt  #Test if there is a

while read line 
do  
    pscode=${line: -5:6} #get the program number
    fn=$pscode".json"
    if [ -f /home/pi/www/5fish/grn-media/set/$fn ]
      then
       ls /home/pi/www/5fish/grn-media/set/$fn
    fi
done <progs2del.txt
#rm progs2del.txt
fi
php /home/pi/www/controls/mkjson.php

