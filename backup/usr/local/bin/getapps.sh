#
# Get Apps?
# https://scriptureearth.org/data/findapkURL.php?ISO=iso

wget -nv -O $1apps1.txt https://scriptureearth.org/data/findapkURL.php?ISO=$1 
sed -e 's|https|\nhttps|g' $1apps1.txt | sed -e 's|</b.*||g' |grep "https" >$1apps.txt
rm $1apps1.txt
# Are there any apps avaialbel like this? 
if test  '$(wc -l '$1apps.txt') -ne 0' 
 then   # Yes, go get them

	if [ ! -d ./scriptureearth.org/data/$1/study ]; then
			mkdir -p ./scriptureearth.org/data/$1/study
	fi

	cd ./scriptureearth.org/data/$1/study
	while read p; do
		#wget -nv -O ./scriptureearth.org/data/$1/study/$1 $p 2>&1 | tee -a db/$1_clonese.log
		wget -nv --content-disposition $p 2>&1 | tee -a /home/pi/www/db/$1_clonese.log
	done </home/pi/www/$1apps.txt
	cd /home/pi/www
fi
rm $1apps.txt



