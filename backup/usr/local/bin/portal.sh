#!/bin/bash
# usage: portal on   - turns on captive portal (redirect all DNS requests to 192.168.50.1)
#        portal off  - turns captive portal off (reenalbes outside DNS servers)
service dnsmasq stop
case $1 in 
    on)
	cp /home/pi/conf/etc/dnsmasq_port.conf /home/pi/conf/etc/dnsmasq.conf
    ;;
    off)
	cp /home/pi/conf/etc/dnsmasq_noport.conf /home/pi/conf/etc/dnsmasq.conf
    ;;
esac
service dnsmasq start

