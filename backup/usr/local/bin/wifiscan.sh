#rm /tmp/wifiscan.txt
#sudo iw wlan0 scan| grep -e "\sSSID:" -e "signal:" -e "freq:" -e "set: channel" >/home/pi/www/tmp/wifiraw.txt
#cat wifiraw.txt |sed -r -e 's/[[:blank:]]+//' -e 's/dBm$/ /' -e 's/^.[[:blank:]]*DS Parameterchannel //' >/home/pi/www/tmp/wifiscan.txt
#sudo iw wlan0 scan| grep -e "\sSSID:" -e "signal:" -e "freq:" -e "set: channel" |sed -r -e 's/[[:blank:]]+//' -e 's/dBm$/ /' -e 's/^.[[:blank:]]*DS Parameterchannel //' >/home/pi/www/tmp/wifiscan.txt
sudo iw wlan0 scan| grep -e "\sSSID:" -e "signal:" -e "freq:" -e "set: channel" |sed -r -e 's/[[:blank:]]+//' -e 's/dBm$/ /' -e 's/^[[:blank:]]*DS Parameter set: //' >/home/pi/www/tmp/wifiscan.txt
#DS Parameter set: channel 1

