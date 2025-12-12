<?php
$mysqli = new mysqli('localhost','root','','in05');
if ($mysqli->connect_error) die('DB connection failed: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');
