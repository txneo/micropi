sed -i "s/pi:$1/pi:$2/" /home/pi/conf/etc/lighttpd/.lighttpdpassword
echo "pi:$2" >/tmp/pipass
