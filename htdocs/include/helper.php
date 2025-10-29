<?php
function alert($msg) {
	echo "alert({$msg})";
}

function console_log($data) {
	$output = $data;
	if (is_array($output)) {
		$output = implode(",", $output);
	}
	echo "<script>console.log('" . $output . "');</script>";
}

function fiscal_power($enginePower) {
	return 0.00018 * $enginePower**2 + 0.0387 * $enginePower + 1.34;
}

function rpath($path) {
	return $_SERVER['DOCUMENT_ROOT'] . $path;
}
?>