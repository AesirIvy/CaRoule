<?php
function alert($msg) {
	echo "alert({$msg})";
}

function console_log($data) {
	$output = $data;
	if (is_array($output)) {
		$output = json_encode($output);
	} else if (is_a($data, "mysqli_result")) {
		$output = "";
		foreach ($data as $datum) {
			$output += $datum;
		}
	}
	echo "<script>console.log('{$output}');</script>";
}

function fiscal_power($enginePower) {
	return 0.00018 * $enginePower**2 + 0.0387 * $enginePower + 1.34;
}

function manageProfileDisplay($email, $pp_path, $is_company) {
	$class = $is_company ? "pp" : "pp pp-user";
	$src = $pp_path === "/asset/image/default-pp.svg"
		? $pp_path
		: "/user/{$email}/image/{$pp_path}";
	return [$class, $src];
}

function rpath($path) {
	return $_SERVER['DOCUMENT_ROOT'] . $path;
}

function send_code($email) {
	$_SESSION["code"] = rand(100000, 999999);
	$_SESSION["expire"] = time() + 300;
	$cmd = "{$_SERVER["DOCUMENT_ROOT"]}/send_mail.py auth@caroule.fr";
	$msg = "Veuillez ne jamais partager ce code.";
	return shell_exec("python {$cmd} {$email} \"Code de vérification est {$_SESSION["code"]} \" \"{$msg}\" 2>&1");
}
?>
