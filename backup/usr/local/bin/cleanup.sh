#!/bin/bash
# Cleans up se/data/PDF directories
# takes $1 as ISO Code
cd www
ls data/$1/PDF |grep "[4-6][0-9]-...$1-web\.pdf" >/tmp/clean.txt
if [ -f "data/$1/PDF/00-WNT$1-web.pdf" ];
  then
    while read LINE
      do
        rm data/$1/PDF/$LINE
    done < /tmp/clean.txt
  else
    echo "No NT"
fi
rm /tmp/clean.txt
rm -r data/$1/viewer

#delete data/viewer
