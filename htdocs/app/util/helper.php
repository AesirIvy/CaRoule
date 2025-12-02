<?php
function alert($msg) {
	echo "alert({$msg})";
}

function console_log($data) {
	$output = $data;
	if (is_array($output)) {
		$output = json_encode($output);
	}
	echo "<script>console.log('{$output}');</script>";
}

function fiscal_power($enginePower) {
	return 0.00018 * $enginePower**2 + 0.0387 * $enginePower + 1.34;
}

function manageProfileDisplay($email, $pp_path, $is_company) {
	$class = $is_company ? "pp" : "pp pp-user";
	$src = $pp_path === "/asset/image/default_pp.jpg"
		? $pp_path
		: "/user/{$email}/image/{$pp_path}";
	return [$class, $src];
}

function rpath($path) {
	return $_SERVER['DOCUMENT_ROOT'] . $path;
}
?>
