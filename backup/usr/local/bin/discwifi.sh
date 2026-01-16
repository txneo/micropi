# Change WiFi network

grep -v -e wpa-ssid -e wpa-psk -e wireless-essid -e '^[[:space:]]*$' /home/pi/conf/etc/network/interfaces > /tmp/interfaces
#cat /tmp/newwifi >> /tmp/interfaces
echo "\n" >> /tmp/interfaces
cat /tmp/interfaces > /home/pi/conf/etc/network/interfaces
rm /tmp/inferfaces 
#rm /tmp/newwifi
#sudo ifdown wlan0
#sudo ifup wlan0
#touch /tmp/renet

