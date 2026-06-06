<?php
function startsWith($string, $startString) {
    $len = strlen($startString);
    return (substr($string, 0, $len) === $startString);
}
$url = $_SERVER["REQUEST_URI"];
$hostServer = "https://14blox.strangled.net";
$queryString = $_SERVER["QUERY_STRING"];
$options = array(
	"http" => array(
		"header" => "User-Agent: 14blox 7m.pl Proxy",
		"method" => "GET",		
	)
);
if (substr( $url, 0, 2 ) === "//") {
	$url = substr($url, 1, strlen($url) - 1);
}
$stream = stream_context_create($options);
$contents = file_get_contents($hostServer . $url, false, $stream);
if ($contents !== false && isset($http_response_header)) {
	$contentType = null;
	foreach ($http_response_header as $header) {
        	if (startsWith($header, "Content-Type: ")) {
			$contentType = $header;
		}
	}
	if ($contentType == null) {
		echo "Invalid content type.";
	} else {
		header($contentType);
		echo $contents;
	}
} else {
	echo "Invalid response.";
}
?>
