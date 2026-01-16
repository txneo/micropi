# Change WiFi network
#delete old wifi stuff, if it exists
grep -v -e wpa-ssid -e wpa-psk -e wireless-essid /home/pi/conf/etc/network/interfaces > /tmp/interfaces
#add new wifi stuff
cat /tmp/newwifi >> /tmp/interfaces
#move model file to real file
cat /tmp/interfaces > /home/pi/conf/etc/network/interfaces
#clean up

if  [ ! -f /home/pi/www/tmp/debug ]
  then 
    rm /tmp/interfaces 
    rm /tmp/newwifi
fi
sudo ifdown wlan0
sudo ifup wlan0

#
sed -i -f /tmp/newhosta /home/pi/conf/etc/hostapd/hostapd.conf
#rm /tmp/newhosta

# New for bookworm restart netwrking to connect
#sudo systemctl restart networking
#touch /tmp/renet

