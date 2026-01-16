#!/bin/bash

read -r path size used freesp pc mountpt
#echo This is MP: $mountpt	
umount $mountpt
mkfs -t ext4 $path
umount $mountpt

