<?php
// Ensure the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Capture raw input body exactly as sent by the client
    $rawPostData = file_get_contents('php://input');
    $apiUrl = 'https://14blox.strangled.net/mobileapi/securesignup';

    $ch = curl_init($apiUrl);

    // Set cURL options for a transparent pass-through
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $rawPostData);
    
    // Forward the client's original Content-Type header if it exists, default if not
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : 'application/x-www-form-urlencoded';
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: ' . $contentType
    ]);

    // Force cURL to include the target's response headers in the output string
    curl_setopt($ch, CURLOPT_HEADER, true);

    // Execute the request
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "Proxy Error: " . curl_error($ch);
        curl_close($ch);
        exit;
    }

    // Split headers and body out of the response
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $responseHeaders = substr($response, 0, $headerSize);
    $responseBody = substr($response, $headerSize);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // 1. Set the exact HTTP response code from the backend
    http_response_code($httpCode);

    // 2. Loop through and forward every single header from the upstream server
    $headersArray = explode("\r\n", $responseHeaders);
    foreach ($headersArray as $header) {
        // Skip empty lines and the initial HTTP status line (handled by http_response_code)
        if (!empty($header) && strpos($header, 'HTTP/') !== 0) {
            // Use false to allow multiple headers of the same type (like multiple Set-Cookie)
            header($header, false);
        }
    }

    // 3. Output the raw, untouched response body
    echo $responseBody;

    curl_close($ch);
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    echo "Only POST requests are allowed.";
}
?>
