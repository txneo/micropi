#!/bin/bash
# usage: portal on   - turns on captive portal (redirect all DNS requests to 192.168.50.1)
#        portal off  - turns captive portal off (reenalbes outside DNS servers)
service dnsmasq stop

#cd /etc
#	ln -s -f /home/pi/conf/etc/dnsmasq_port.conf dnsmasq.conf

cp /home/pi/conf/etc/dnsmasq_port.conf /home/pi/conf/etc/dnsmasq.conf

service dnsmasq start


