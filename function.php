<?php

function get_page_curl($url) {
    $html = '';
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $html = curl_exec($ch);
    }
    return $html;
}

function prep_for_config($prices = false) {
	$config = array();
	if (is_array($prices) && count($prices)> 0) {

		foreach ($prices as $c) {
			if (isset($c['code']) && isset($c['price_sell']) && isset($c['name'])) {
				$config[$c['code']] = array('name' => $c['name'], 'code' => $c['code'], 'str_name' => '_'.strtolower($c['name']));
			}
		}

		$json = json_encode($config);
		$json = str_replace('"},"', '"},
"', $json);
		print_r($json);


	}
	return $config;
}

function format_price($price = false, $threshold = 800) {
	$formated_price = false;
	if (is_numeric($price) && $price> $threshold) {
		$formated_price = round(($price/1000), 1);
	}
	return $formated_price;
}

function get_mod_time($file) {
    // Convert web link to absolute path
    if ( substr($file, 0, 7) == 'http://' || substr($file, 0, 8) == 'https://' ) {
        $file = str_replace( home_url('/'), ABSPATH, $file );
    }

    if (file_exists($file)) {
        return date("ymd-Hi", filemtime($file));
    }
    else {
        return date('ymd-Hi');
    }
}