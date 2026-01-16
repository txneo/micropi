if [ $# -eq 0 ] 
then
	echo 'takes two arguments clonegrn.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
clonegrn.sh zaw "Zapoteco de Mitla"'

exit
fi
if [ $# -gt 2 ]  
then
	echo 'takes two arguments clonegrn.sh $1 $2
$1 = ISO code of lang 
$2 = "Quoted String for common name of Language"
clonegrn.sh zaw "Zapoteco de Mitla"'
exit
fi

#If we are not running on the pi, don't bother with captive portal stuff

if [ $USER == "pi" ]
then
	#Captive portal must be off for this to work
	if ! grep -Fxq "#address=/#/192.168.50.1" /etc/dnsmasq.conf 
	then
		echo "Disable captive portal with - ~sudo portal.sh off. Don't forget to re-enable after loading."
	exit
	fi

#portal.sh off
cd /home/pi/www
fi

