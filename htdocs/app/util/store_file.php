<?php
function store_file($type, $file_list) {
	foreach ($_FILES[$type]["tmp_name"] as $key => $tmp_name) {
		if ($_FILES[$type]['error'][$key] !== UPLOAD_ERR_OK) { continue; }
		$file_name = uniqid(more_entropy: true) . '_' . $_FILES[$type]['name'][$key];
		if (move_uploaded_file($tmp_name, rpath("/user/{$_SESSION["UID"]}/{$type}/{$file_name}"))) {
			$file_list[] = $file_name;
		}
	}
	return $file_list;
}
