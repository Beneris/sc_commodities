<?php

echo '<thead><title>SC Commodities Prices</title><style>body {font-family:araial;}</style></head>';
require dirname(__FILE__).'/function.php';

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
		$proffitts = array();
		foreach ($prices as $p) {
			//print_r($p);
			if (isset($p['code']) && isset($p['price_sell']) && isset($p['name'])) {
				$price_buy = $p['price_buy'];
				$price_sell = $p['price_sell'];
				if (is_numeric($price_sell) && is_numeric($price_buy) && $price_buy > 0 && $price_sell > 0) {
					$proffitt = $price_sell - $price_buy;
					if ($proffitt > 10) {
						$proffitt_formated = format_price($proffitt, 1);
						$key = $proffitt;
						if (array_key_exists($proffitt, $proffitts)) {
							$list = $proffitts[$proffitt];
						}
						else {
							$list = array();
	
						}
						$list[] = array('name' => $p['name'], 'code' => $p['code'], 'proffit_formated' => $proffitt_formated.'k', 'proffitt' => $proffitt, 'buy' => $price_buy, 'sell' => $price_sell);
						$proffitts[$proffitt] = $list;
					}

				}
			}
		}
	//	print_r($proffitts);
		ksort($proffitts);
		$reverse = array_reverse($proffitts);
		//print_r($reverse);
		foreach ($reverse as $r) {
			foreach ($r as $rl) {
				//print_r($rl);
				echo '<p><strong>'.$rl['proffit_formated'].' ['.$rl['code'].'] '.$rl['name'].'</strong> buy: '.$rl['buy'].', sell: '.$rl['sell'].', proffitt '.$rl['proffitt'].'</p>';
			}
		}
	}

}
