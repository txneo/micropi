#!/bin/bash

#sed -e 's~<div class=message><data class=def>~~' -e 's~</data></div>~~' /home/pi/www/tmp/grn.log >> /home/pi/www/db/$1_clonegrn.log
cat /home/pi/www/tmp/grn.log | tee -a /home/pi/www/db/$1_clonegrn.log

[ ! -f "/home/pi/www/tmp/debug" ] && rm "/home/pi/www/tmp/grn.log"


