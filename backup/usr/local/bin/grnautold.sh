#grep -e "mp3" -e "avi" -e "zip" * |grep "http" |sed -e 's/.*http/http/g' |sed -e 's/".*$//'


# grnautold.sh "text_file_from wget of 
#  wget https://www.globalrecordings.net/es/language/zaw
grep -e "mp3" -e "avi" -e "zip" $1 |grep "http" |sed -e 's/.*http/http/g' |sed -e 's/".*$//' | grep zip | sort |uniq
