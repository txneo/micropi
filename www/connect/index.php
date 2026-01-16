<?php

http_response_code (307);
//location: http://mpi.local/content
location: "http://$_SERVER['HTTP_HOST']/"
?>
