<!DOCTYPE html>
<html>
	<head>
		<title>&#x3BCPi ModctlChg</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta http-equiv="Expires" content="-1">
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="/content/favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>
	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper" style="padding-top: 1em;padding-bottom: 0em;"">
					<header id="header" class="container" style="margin-bottom: 1em;">

						<!-- Logo -->
							<div id="logo">
								<h1><a href="/"><img src="/content/images/logo_uP-273x80.png" alt="MicroPi" width="273" height="80"></a></h1>
							</div>

						<!-- Nav -->
							<nav id="nav">
								<ul>
									<li class="current"><a href="/content/">Inicio</a></li>
									<li>
										<a href="#">Menu</a>
										<ul>
											<li><a href="/Shared/text/">Books</a></li>
											<li><a href="/Shared/audio/">Audio</a></li>
											<li><a href="/Shared/video/">Video</a></li>
			                					        <li><a href="/Shared/images/">Images</a></li>
											<li><a href="/Shared/software/">Apps</a></li>
											<li><a href="net.php">Net</a></li>
											<li><a href="/content/chat.html">Chat</a></li>
											<li><a href="/content/stats.html">Statistics</a></li>
											<li><a href="/db/contact_data.csv" type="application/octet-stream">ContactData</a></li>
											<li><a href="/content/about.php">About</a></li>
										</ul>
									</li>
									<li><a href="/controls/autoload.php" >Autoload </a> </li>
									<li><a href="/controls/control.php" >Control </a> </li>
									<li><a href="/controls/net.php" >Net </a> </li>
								</ul>
							</nav>

					</header>
		</div>


<?php 

// http://localhost/controls/controls/modctlchg.php?dev_host=bibblebox&wifissid=BibleBBBBox&channel=5&blang=en&submit=

// Get variables from url
$HOST = $_GET["dev_host"];
$SSID = $_GET["wifissid"];
$CHAN = $_GET["channel"];
$PASSPHRASE = $_GET["passphrase"];
// $LANG = $_GET["lang"];



// Write hostname file
$hstn = fopen("/home/pi/conf/etc/hostname", "w");
fwrite($hstn, $HOST);
fclose($hstn);

// Write hostS file
$hsts = fopen("/home/pi/conf/etc/hosts", "w");
$hstscont = <<<EOT
127.0.0.1	localhost.
::1		localhost ip6-localhost ip6-loopback
ff02::1		ip6-allnodes
ff02::2		ip6-allrouters
127.0.1.1	$HOST 
192.168.50.1	$HOST.local www.$HOST.local gowifi.org
EOT;

fwrite($hsts, $hstscont);
fclose($hsts);


// Write hostapdS file

$hapd = fopen("/home/pi/conf/etc/hostapd/hostapd.conf", "w");
if ( $PASSPHRASE != "" ) {
	$WPAMODE = "wpa=2";
	$WPAPASS = "wpa_passphrase=". $PASSPHRASE;
	$WPAKEYMGNT = "wpa_key_mgmt=WPA-PSK"; // or ""
	$WPARSN = "rsn_pairwise=CCMP";
} else {
	$WPAMODE = "#wpa=2";
	$WPAPASS = "#wpa_passphrase=". $PASSPHRASE;
	$WPAKEYMGNT = "#wpa_key_mgmt=WPA-PSK"; // or ""
	$WPARSN = "#rsn_pairwise=CCMP";
}

$hapdcont = <<<EOD
ctrl_interface=/var/run/hostapd
ctrl_interface_group=0
interface=uap0
driver=nl80211
# 2.4GHz band
hw_mode=g
# 802.11n spec enabled
ieee80211n=1
channel=$CHAN

#Accept unless in deny list (0)
macaddr_acl=0

#open system authentication
#auth_algs=1

#If enabled, requires client to know SSID (hidden)
ignore_broadcast_ssid=0

# Friendly Name (required for UPnP)
# Short description for end use. Should be less than 64 characters.
#friendly_name=MicroPi

# Manufacturer URL (optional for UPnP)
#manufacturer_url=http://www.example.com/

# Model Description (recommended for UPnP)
# Long description for end user. Should be less than 128 characters.
#model_description=MicroPi version

# Model URL (optional for UPnP)
#model_url=https://micropi.info

ssid=$SSID
$WPAMODE
$WPAPASS
$WPAKEYMGNT
$WPARSN
#wpa_pairwise=TKIP CCMP

EOD;

fwrite($hapd, $hapdcont);
fclose($hapd);


$redirp = fopen("/home/pi/www/index.html", "w");
$redir = <<<EOD
<html>
<head><title>Redirect to $HOST</title>
<meta http-equiv="refresh" content="0;url=http://$HOST.local/content/" />
<meta http-equiv='cache-control' content='no-cache, no-store, must-revalidate' />
<meta http-equiv='pragma' content='no-cache' />
<meta http-equiv='expires' content='0' />
</head>	
<body>
Redirect to content
</body>
</html>

EOD;
fwrite($redirp, $redir);
fclose($redirp);


// Generate avahi host file pointed to by a link in /etc/avahi/services

$redirp = fopen("/home/pi/conf/etc/avahi/hosts", "w");
$reserv = <<<EOD
# This file is part of avahi.
# 
# avahi is free software; you can redistribute it and/or modify it
# under the terms of the GNU Lesser General Public License as
# published by the Free Software Foundation; either version 2 of the
# License, or (at your option) any later version.
#
# avahi is distributed in the hope that it will be useful, but WITHOUT
# ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
# or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public
# License for more details.
#
# You should have received a copy of the GNU Lesser General Public
# License along with avahi; if not, write to the Free Software
# Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA 02111-1307
# USA.

# This file contains static ip address <-> host name mappings.  These
# can be useful to publish services on behalf of a non-avahi enabled
# device. Please bear in mind that host names are expected to be
# fully qualified domain names, i.e. ending in .local!

# See avahi.hosts(5) for more information on this configuration file!

# Examples:
# 192.168.0.1 router.local
# 2001::81:1 test.local
# 192.168.50.1 $HOST.local

EOD;
fwrite($redirp, $reserv);
fclose($redirp);


$redcp = fopen("/home/pi/conf/etc/lighttpd/lighttpd_cap_port.conf", "w");
$HTTPSTR = '\$HTTP';
$reserv = <<<EOD
#----------Captive Portal -------------
#\$HTTP["host"] != "$HOST.local" { url.redirect = ( "^/(.*)$" => "http://$HOST.local/" ) }
\$HTTP["host"] == "$HOST.local" {
	server.document-root = "/home/pi/www/" }
EOD;
fwrite($redcp, $reserv);
fclose($redcp);

$jotag = fopen("/home/pi/www/jumpout.html","w");

$jo = <<<EOD
<!DOCTYPE HTML>
<html>
	<head>
		<title>Jumpout</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<!--[if lte IE 8]><script src="assets/js/ie/html5shiv.js"></script><![endif]-->
		<link rel="icon" href="favicon.ico">
		<link rel="stylesheet" href="/content/assets/css/main.css" />
		<!--[if lte IE 8]><link rel="stylesheet" href="assets/css/ie8.css" /><![endif]-->

	</head>
	<body class="homepage">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header-wrapper">
					<header id="header" class="container">

						<!-- Logo -->
							<div id="logo">
								<center><a href="http://$HOST.local" ><img src="http://$HOST.local/content/images/logo.png" width="273" height="80" alt="MicroPi"></a></h1>
							</div>

					</header>
				</div>
		</div>
	</body>
</html>
 
EOD;
fwrite($jotag, $jo);
fclose($jotag);


$redcp = fopen("/home/pi/conf/etc/minidlna.conf", "w");
$reserv = <<<EOD
# This is the configuration file for the MiniDLNA daemon, a DLNA/UPnP-AV media
# server.
#
# Unless otherwise noted, the commented out options show their default value.
#
# On Debian, you can also refer to the minidlna.conf(5) man page for
# documentation about this file.

# Specify the user name or uid to run as (root by default).
# On Debian system command line option (from /etc/default/minidlna) overrides this.
#
user=minidlna

# Path to the directory you want scanned for media files.
#
# This option can be specified more than once if you want multiple directories
# scanned.
#
# If you want to restrict a media_dir to a specific content type, you can
# prepend the directory name with a letter representing the type (A, P or V),
# followed by a comma, as so:
#   * "A" for audio    (eg. media_dir=A,/var/lib/minidlna/music)
#   * "P" for pictures (eg. media_dir=P,/var/lib/minidlna/pictures)
#   * "V" for video    (eg. media_dir=V,/var/lib/minidlna/videos)
#   * "PV" for pictures and video (eg. media_dir=PV,/var/lib/minidlna/digital_camera)
#media_dir=/var/lib/minidlna
media_dir=/home/pi/www/Shared
media_dir=/home/pi/www/data
#media_dir=V,/home/pi/www/Shared/video
#media_dir=A,/home/pi/www/Shared/audio
#media_dir=P,/home/pi/www/Shared/images

# Set this to merge all media_dir base contents into the root container
# (The default is no.)
#merge_media_dirs=no

# Path to the directory that should hold the database and album art cache.
#db_dir=/var/cache/minidlna

# Path to the directory that should hold the log file.
#log_dir=/var/log

# Type and minimum level of importance of messages to be logged.
#
# The types are "artwork", "database", "general", "http", "inotify",
# "metadata", "scanner", "ssdp" and "tivo".
#
# The levels are "off", "fatal", "error", "warn", "info" or "debug".
# "off" turns of logging entirely, "fatal" is the highest level of importance
# and "debug" the lowest.
#
# The types are comma-separated, followed by an equal sign ("="), followed by a
# level that applies to the preceding types. This can be repeated, separating
# each of these constructs with a comma.
#
# The default is to log all types of messages at the "warn" level.
#log_level=general,artwork,database,inotify,scanner,metadata,http,ssdp,tivo=warn
log_level=general,artwork,database,inotify,scanner,metadata,http,ssdp,tivo=off

# Use a different container as the root of the directory tree presented to
# clients. The possible values are:
#   * "." - standard container
#   * "B" - "Browse Directory"
#   * "M" - "Music"
#   * "P" - "Pictures"
#   * "V" - "Video"
#   * Or, you can specify the ObjectID of your desired root container
#     (eg. 1 for Music/Playlists)
# If you specify "B" and the client device is audio-only then "Music/Folders"
# will be used as root.
#root_container=.
root_container=B

# Network interface(s) to bind to (e.g. eth0), comma delimited.
# This option can be specified more than once.
#network_interface=

# Port number for HTTP traffic (descriptions, SOAP, media transfer).
# This option is mandatory (or it must be specified on the command-line using
# "-p").
port=8200

# URL presented to clients (e.g. http://example.com:80).
#presentation_url=/
presentation_url=http://$HOST.local/Shared

# Name that the DLNA server presents to clients.
# Defaults to "hostname: username".
#friendly_name=
friendly_name=$SSID

# Serial number the server reports to clients.
# Defaults to the MAC address of nework interface.
#serial=

# Model name the server reports to clients.
#
model_name=Windows Media Connect compatible (MiniDLNA)

# Model number the server reports to clients.
# Defaults to the version number of minidlna.
#model_number=

# Automatic discovery of new files in the media_dir directory.
inotify=yes

# List of file names to look for when searching for album art.
# Names should be delimited with a forward slash ("/").
# This option can be specified more than once.
#album_art_names=Cover.jpg/cover.jpg/AlbumArtSmall.jpg/albumartsmall.jpg
#album_art_names=AlbumArt.jpg/albumart.jpg/Album.jpg/album.jpg
#album_art_names=Folder.jpg/folder.jpg/Thumb.jpg/thumb.jpg

# Strictly adhere to DLNA standards.
# This allows server-side downscaling of very large JPEG images, which may
# decrease JPEG serving performance on (at least) Sony DLNA products.
strict_dlna=no

# Support for streaming .jpg and .mp3 files to a TiVo supporting HMO.
#
enable_tivo=yes

# Which method to use for registering in TiVo: 'bonjour' (default) or
# legacy 'beacon'
tivo_discovery=bonjour

# SSDP notify interval, in seconds.
#notify_interval=895
notify_interval=60

# Path to the MiniSSDPd socket, for MiniSSDPd support.
#minissdpdsocket=/run/minissdpd.sock

# Always set SortCriteria to this value, regardless of the SortCriteria
# passed by the client
# e.g. force_sort_criteria=+upnp:class,+upnp:originalTrackNumber,+dc:title
#force_sort_criteria=

# maximum number of simultaneous connections
# note: many clients open several simultaneous connections while streaming
max_connections=50
#max_connections=20

# set this to yes to allow symlinks that point outside user-defined media_dirs.
#wide_links=no
wide_links=yes
EOD;
fwrite($redcp, $reserv);
fclose($redcp);

$redcp = fopen("/home/pi/conf/etc/avahi/avahi-daemon.conf", "w");
$reserv = <<<EOD
# This file is part of avahi.
#
# avahi is free software; you can redistribute it and/or modify it
# under the terms of the GNU Lesser General Public License as
# published by the Free Software Foundation; either version 2 of the
# License, or (at your option) any later version.
#
# avahi is distributed in the hope that it will be useful, but WITHOUT
# ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
# or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public
# License for more details.
#
# You should have received a copy of the GNU Lesser General Public
# License along with avahi; if not, write to the Free Software
# Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA 02111-1307
# USA.

# See avahi-daemon.conf(5) for more information on this configuration
# file!

[server]
#host-name=hosts
#host-name=www.$HOST
host-name=$HOST
domain-name=local
#browse-domains=0pointer.de, zeroconf.org
use-ipv4=yes
#as of 05.12.2021
use-ipv6=no
#allow-interfaces=eth0
#allow-interfaces=uap0,wlan0,usb0
#deny-interfaces=eth1, lo
#check-response-ttl=no
#use-iff-running=no
#enable-dbus=yes
#disallow-other-stacks=no
#allow-point-to-point=no
#cache-entries-max=4096
cache-entries-max=0

#clients-max=4096
#objects-per-client-max=1024
#entries-per-entry-group-max=32
ratelimit-interval-usec=1000000
ratelimit-burst=1000

[wide-area]
enable-wide-area=yes

[publish]
disable-publishing=no
#disable-user-service-publishing=no
#add-service-cookie=no
publish-addresses=yes
publish-hinfo=no
publish-workstation=no
publish-domain=yes

#publish-dns-servers=192.168.50.1
publish-resolv-conf-dns-servers=yes
# changed 04.12.2021
publish-aaaa-on-ipv4=yes
#as of 05.12.2021
publish-a-on-ipv6=no

[reflector]
enable-reflector=no
#enable-reflector=yes
reflect-ipv=no

[rlimits]
#rlimit-as=
rlimit-core=0
rlimit-data=4194304
rlimit-fsize=0
rlimit-nofile=768

#rlimit-stack=4194304
rlimit-stack=8000000
rlimit-nproc=3

EOD;
fwrite($redcp, $reserv);
fclose($redcp);

$PPLEN = strlen($PASSPHRASE);

if (( $PPLEN  > 6 ) || ( $PPLEN == 0 )) { 

// Show what you have done and prompt user to restart
$repage = <<<EOD
<div class="container">
	<div class="lb-content">
		<section id="content">
	<!-- visitor counter -->
			<div id="welcome">
				<div class="container">
					 <div class="6u 12u(medium)">
						<section class="box feature">
						<h2>Controls</h2>

						<form action="shutdown.php" method=get>
						<table>
							<tr> <td> The Hostname has been set to:</td><td> $HOST </td> </tr>
							<tr> <td> The SSID has been set to: </td><td> $SSID </td> </tr>
							<tr> <td> The Channel has been set to: </td><td>$CHAN </td> </tr>
							<tr> <td> The Passphrase has been set to: </td><td>$PASSPHRASE </td> </tr>
							<tr> <td> Reboot to make changes. </td> <td><button class="btn-default" type="submit" name="do_what" value="restart">Reboot</button> </td> </tr>
							<tr><td>Reboot & shutdown take 2 min.</td><td><button class="btn-default" type="submit" name="do_what" value="shutdown">Shutdown</button> </td> </tr>
						</table>
						</form>
						</section>
					</div>			
				</div> <!-- container -->
			</div> <!-- content -->
</div> <!-- container -->
</body>
</html>
EOD;
}
else {

$repage = <<<EOD

<div class="container">
	<div class="lb-content">
		<section id="content">
	<!-- visitor counter -->
			<div id="welcome">
				<div class="container">
					 <div class="6u 12u(medium)">
						<section class="box feature">
						<h2>Controls</h2>

						<form action="net.php" method=get>
						<table>
							<tr> <td> The Hostname has been set to:</td><td> $HOST </td> </tr>
							<tr> <td> The SSID has been set to: </td><td> $SSID </td> </tr>
							<tr> <td> The Channel has been set to: </td><td>$CHAN </td> </tr>
							<tr> <td> The Passphrase has been set to: </td><td><b>$PASSPHRASE</b> This is too short.</td> </tr>
							<tr> <td> Return to previous page to correct. </td> <td><button type='submit' name='Return' onclick='refresh()'>Return</button> </td> </tr>
							</table>
						</form>
						</section>
					</div>			
				</div> <!-- container -->
			</div> <!-- content -->
</div> <!-- container -->
</body>
</html>
<script>
    function refresh(){ 
        setTimeout(window.location.href = "net.php",1000);
    }
</script>
EOD;

}




echo $repage;

?>




