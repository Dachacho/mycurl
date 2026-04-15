<?php

$input = $argv[1];

$parsed_url = parse_url($input);

$scheme = $parsed_url['scheme'];
$domain = $parsed_url['host'];
$path = $parsed_url['path'] ?? '/';
$query = $parsed_url['query'] ?? null;
$method = 'GET';
$headers = [];

if ($query){
    $query = "?" . $query;
}

for($i = 2; $i < count($argv); $i++){
    switch ($argv[$i]){
        case '-X':
            if(!isset($argv[$i + 1])){
                throw new Exception("provide Method");
            }
            $method = $argv[$i + 1];
            break;
        case '-d':
            $body = $argv[$i + 1]; 
            break;
        case '-H':
            if(!isset($argv[$i + 1])){
                throw new Exception("provide Headers");
            }
            $headers[] = $argv[$i + 1];
            break;
        case '-o':
            if(!isset($argv[$i + 1])){
                throw new Exception("provide Headers");
            }
            $filename = $argv[$i + 1];
            break;
    }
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
    $out = $method . " " . $path . $query . " " . "HTTP/1.1\r\n";
    $out .= "Host: " . $domain . "\r\n";
    $out .= "User-Agent: mycurl/1.0\r\n";

    foreach($headers as $header){
        $out .= $header . "\r\n";
    }

    if(isset($body)){
        $out .= "Content-Type: application/json\r\n";
        $out .= "Content-Length: " . strlen($body) . "\r\n" /* bodyimpl */;
    }

    $out .= "Connection: Close\r\n\r\n";

    if(isset($body)){
        $out .= $body;
    }

    fwrite($fp, $out);
    $response = stream_get_contents($fp);
    if (isset($filename)){
        file_put_contents($filename, $response);
    }else{
        echo $response;
    }
    fclose($fp);
}
