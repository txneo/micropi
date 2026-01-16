#!/bin/bash
#Turn on TV 
echo "on 0" |cec-client -s -d 1
#and make the MicroPi the active input
echo "as 0.0.0.0" |cec-client -s -d 1
