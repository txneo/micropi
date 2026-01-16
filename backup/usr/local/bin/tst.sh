#!/bin/bash
 IFS= read -r pwr <"/usr/local/bin/txpower"
echo $pwr
iw dev uap0 set txpower fixed $pwr
iw dev uap0 info
