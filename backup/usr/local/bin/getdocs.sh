#!/bin/bash
# Input is the language 
# works for beta site. Must change URL when domain is changed
# Cleanup from lastime

# getdocs "description of Language" 
# The description could be the Eth code, or any other text found on the URI for the page.

# Creates a file of all language pages called litlanglist.txt
wget https://2admexico.wixsite.com/ilvmexico/indice-de-idiomas
grep '<a href="./' indice-de-idiomas |sed -e 's|<a href="|\n|g' |sed -e 's|" target="_self">.*$||g' |grep "^\./" |sed -e 's|\./|https://2admexico.wixsite.com/ilvmexico/|' >litlanglist.txt
rm indice-de-idiomas
#grep "$1" litlanglist.txt >langpg.url
#lang=$(<langpg.url)
# Find the language desired from this list
lang=$(grep "$1" litlanglist.txt)
#langpg wants to be the name of the file that will be downloaded. It is equivalent to langpg.url - "https://"
langpg=$(echo $lang | sed 's|https://2admexico.wixsite.com/ilvmexico/||' )
wget $lang
# Create directory to hold the files
mkdir $1
# Get URIs for downloadable files and put them in a list
sed -e 's|target="_blank"|\n|g' $langpg |sed -e 's|^.*href=|\n|g' |grep "https://www.sil.org" |sed -e 's|^"\(.*\)"|\1|' >./$1/$1list.txt
# don't need the page source anymore
rm $langpg
#Change to directory made for this language
cd $1
# Get the files
while read line; do
  wget $line 
done <$1list.txt


