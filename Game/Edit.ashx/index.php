<?php
header("Content-Type: text/plain");
$placeId = $_GET["placeId"];
$url = "https://14blox.strangled.net/Game/Edit.ashx?placeId=".$placeId;
$contents = file_get_contents($url);
echo $contents;
?>
