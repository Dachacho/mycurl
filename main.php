<?php

$input = $argv[1];

$parsed_url = parse_url($input);

$scheme = $parsed_url['scheme'];
$domain = $parsed_url['host'];
$path = $parsed_url['path'] ?? '/';
$query = $parsed_url['query'] ?? null;
if ($query)
{
    $query = "?" . $query;
}

print($scheme . "    "  . $domain . "    " . $path . "    " . $query . "\n");

if ($scheme === "http"){
    $port = $parsed_url['port'] ?? 80;
    $fp = fsockopen($domain, $port, $errno, $errstr, 30);
}else{
    $port = $parsed_url['port'] ?? 443;
    $fp = stream_socket_client("ssl://" . $domain . ":" . $port, $errno, $errstr, 30);
}
if (!$fp) {
    echo "$errstr ($errno)<br />\n";
} else {
    $out = "GET " . $path . $query . " " . "HTTP/1.1\r\n";
    $out .= "Host: " . $domain . "\r\n";
    $out .= "User-Agent: mycurl/1.0\r\n";
    $out .= "Connection: Close\r\n\r\n";
    fwrite($fp, $out);
    while (!feof($fp)) {
        echo fgets($fp, 128);
    }
    fclose($fp);
}
