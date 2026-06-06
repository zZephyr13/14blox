<?php
$assetId = null;
if (isset($_GET["assetId"])) {
	$globExtension = glob($assetId . ".*")
	$contents = file_get_contents("Asset/");
} else {
	die("err");
}
?>