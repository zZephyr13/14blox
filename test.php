<?php
$ch = curl_init("https://14blox.strangled.net/test");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "foo=bar");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$res = curl_exec($ch);
var_dump(curl_error($ch), $res);
curl_close($ch);
?>
