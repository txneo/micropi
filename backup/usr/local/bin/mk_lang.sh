#!/bin/bash

if [ -d "$1/$1" ] 
  then 
	rm -r "$1/$1"
fi

mkdir $1\/$1
cd $1\/$1
find ~/www/data/$1/audio/ -type f > list.txt
while IFS= read line 
do
	ln -s "$line"
done < ./list.txt

find ~/www/data/$1/PDF/ -type f > list.txt
while IFS= read line 
do
	echo $line
	ln -s "$line"
done < ./list.txt
find ~/www/data/$1/video/ -type f > list.txt
while IFS= read line 
do
	ln -s "$line"
done < ./list.txt
find ~/www/data/$1/study/ -type f > list.txt
while IFS= read line 
do
	ln -s "$line"
done < ./list.txt
rm list.txt
