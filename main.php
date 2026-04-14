<?php

$input = $argv[1];

$parsed_url = parse_url($input);

$scheme = $parsed_url['scheme'];
$domain = $parsed_url['host'];
$path = $parsed_url['path'];
$query = $parsed_url['query'];

#OPTIONALS
$port = $parsed_url['port'];


print($scheme . "    "  . $domain . "    " . $path . "    " . $query);

$fp = fsockopen($domain, 80, $errno, $errstr, 30);

if (!$fp) {
    echo "$errstr ($errno)<br />\n";
} else {
    $out = "GET " . $path . " " . "HTTP/1.1\r\n";
    $out .= "Host: " . $domain . "\r\n";
    $out .= "Connection: Close\r\n\r\n";
    fwrite($fp, $out);
    while (!feof($fp)) {
        echo fgets($fp, 128);
    }
    fclose($fp);
}
