if [ $USER == "pi" ]
then
	#Captive portal must be off for this to work
	if ! grep -Fxq "#address=/#/192.168.50.1" /etc/dnsmasq.conf 
	then
		echo "Disable captive portal with - ~sudo portal.sh off. Don't forget to re-enable after loading."
	exit
	fi

#portal.sh off
cd www
pwd
echo "Yes I'm pi.\n"
fi
