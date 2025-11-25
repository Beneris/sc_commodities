<?php

echo '<thead><title>SC Commodities Prices</title><style>body {font-family:araial;}</style></head>';
require dirname(__FILE__).'/function.php';
echo '<pre>';

// Paths
$file = 'commodities.json';
$commodities_file = 'https://dev.benedika.net/sc_commodities/'.$file;
$uex_endpoint = 'https://api.uexcorp.space/2.0/commodities';
$config_file = 'https://dev.benedika.net/sc_commodities/config.json';

// Update commodities Prices
$mod_time = get_mod_time($file);
$now = date('ymd-Hi');
if ($mod_time != $now) {
	//echo $now.'!='.$mod_time.' ';

	$latest_commodities = get_page_curl($uex_endpoint);
	//$latest_commodities = get_page_curl($commodities_file);
	//print_r($latest_commodities);
	if (strlen($latest_commodities)> 0) {
		$prices_data = json_decode($latest_commodities, true);
		if (isset($prices_data['data']) && is_array($prices_data['data'])) {
			//print_r($prices_data);
			$prices_json = $latest_commodities;
			$fp = fopen($file, 'w+');
			if ($fp) {
				fwrite($fp, $latest_commodities);
			}
			fclose($fp);
		}
	}
}

else {
	$prices_json = get_page_curl($commodities_file);
}


if (strlen($prices_json)> 0) {

	$prices_data = json_decode($prices_json, true);

	$action = 'get_strings';
	$allowed_actions = array('get_strings', 'update', 'config');
	if (isset($_REQUEST['action']) && in_array($_REQUEST['action'], $allowed_actions)) {
		$action = $_REQUEST['action'];
	}


	if (isset($prices_data['data']) && is_array($prices_data['data'])) {
		$prices = $prices_data['data'];

		if ($action == 'config') {
			$config = prep_for_config($prices);
			//print_r($config);
		}


		$commodities_json = get_page_curl($config_file);
		if (strlen($commodities_json)> 0) {
			$commodities = json_decode($commodities_json, true);
			if (is_array($commodities)) {
				//print_r($commodities);

				foreach ($prices as $p) {
					//print_r($p);
					$key = $p['code'];
					if (isset($p['code']) && isset($p['price_sell']) && isset($p['name']) && isset($commodities[$key])) {
						$selected = $commodities[$p['code']];
						$format_price = format_price($p['price_sell'], 300);
						if ($format_price != false) {
							$price_buy = format_price($p['price_buy'], 1);
							if ($price_buy < 1) {
								$price_buy = 0;
							}
							echo '
'.$selected['str_name'].'='.$p['name'].' ['.$price_buy.'/'.$format_price.'k] ('.$p['code'].')';
						}
						//print_r($selected);
						//print_r($p);
					}
				}
			}
		}
		
	}

}
echo '</pre>';
