#echo "Are you sure you want to erase all content? Ctrl-C to abort."
#read ans
cd /home/pi
#apt-get clean
rm -r www/data/*
rm errlog/error.log
rm errlog/access.log
rm www/db/*.log
rm www/db/*.csv
rm www/tmp/*
echo "hi" > www/tmp/txpower
rm /home/pi/www/data/*
touch www/db/langlist.csv
rm -r /home/pi/www/Shared/audio/*
rm -r /home/pi/www/Shared/video/*
rm -r /home/pi/www/Shared/text/*
rm -r /home/pi/www/Shared/software/*
rm -r /home/pi/www/Shared/images/*
rm -r /home/pi/www/_h5ai/public/cache/*
rm -r /home/pi/www/content/assets/sabfonts/*
rm -r /home/pi/www/tmp/*
rm /home/pi/Kiosk/qr*
rm /home/pi/Kiosk/videos.txt
rm /home/pi/Kiosk/videosf.txt
rm /home/pi/Kiosk/currkio.txt
rm /home/pi/Kiosk/kio.sh
rm /home/pi/Kiosk/PromoVideos/*.txt
rm /home/pi/Kiosk/PromoVideos/*.m3u
#rm /home/pi/exppart.txt
rm /var/log/*.gz
rm /var/log/*.[0-9]
rm -r /home/pi/www/5fish/grn-media/Audio_MP3_low/*
rm -r /home/pi/www/5fish/grn-media/Audio_MP3/*
rm -r /home/pi/www/5fish/grn-media/Slideshow_MP4/*
rm -r /home/pi/www/5fish/grn-media/Video_low_MP4s/*
rm -r /home/pi/www/5fish/grn-media/Slideshow_3GP/*
rm -r /home/pi/www/5fish/grn-media/set/*
rm -r /home/pi/www/5fish/grn-media/pics/*
rm -r /home/pi/www/5fish/conf.json
rm -r /home/pi/www/5fish/grn-media/*.log
rm -r /home/pi/www/5fish/grn-media/*.csv
touch /home/pi/www/5fish/grn-media/grn-progs-MP4.csv
touch /home/pi/www/5fish/grn-media/grn-progs-MP3.csv
touch /home/pi/www/5fish/grn-media/grn-progs-3GP.csv
touch /home/pi/www/5fish/grn-media/grn-progs-VMP4L.csv
#find /home/pi/www/5fish/grn-media/ -xtype l -delete
find /home/pi/www/ -xtype l -delete
#/usr/bin/timedatectl set-timezone Europe/London
rm -r /var/cache/minidlna/*
rm -r /var/www/.cache/*
/usr/local/bin/fixper.sh
#fix sab.html according to the language

