#rm /tmp/wifiscan.txt
# sudo iw wlan0 scan| grep -e "SSID" -e "sig" |sed -r s/[[:blank:]]+SSID:\ // >>/tmp/wifiscan.txt
#sudo iw wlan0 scan| grep -e "SSID:" -e "signal:" |sed -r -e 's/[[:blank:]]+\w+:\ //' -e 's/dBm$/ /' >/tmp/wifiscan.txt
sudo iw wlan0 scan| grep -e "SSID:" -e "signal:" |sed -r -e 's/[[:blank:]]+\w+:\ //' >/tmp/wifiscan.txt
