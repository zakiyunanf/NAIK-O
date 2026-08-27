<?php
$koneksi = mysqli_connect("localhost","root","","naik_o");
if (!$koneksi) die("Koneksi database gagal!");

function google_maps_distance($jemput, $tujuan) {
	$apiKey = getenv('GOOGLE_MAPS_API_KEY') ?: ($_SERVER['GOOGLE_MAPS_API_KEY'] ?? ($_ENV['GOOGLE_MAPS_API_KEY'] ?? ''));
	if ($apiKey && function_exists('curl_init')) {
		$url = 'https://maps.googleapis.com/maps/api/distancematrix/json?' . http_build_query([
			'origins' => $jemput,
			'destinations' => $tujuan,
			'key' => $apiKey,
			'language' => 'id'
		]);
		$data = request_json($url);
		$element = $data['rows'][0]['elements'][0] ?? null;
		if (($data['status'] ?? '') === 'OK' && ($element['status'] ?? '') === 'OK') {
			return [
				'meters' => (int) ($element['distance']['value'] ?? 0),
				'text' => $element['distance']['text'] ?? ''
			];
		}
	}

	return openstreetmap_distance($jemput, $tujuan);
}


function request_json($url) {
	$curl = curl_init($url);
	curl_setopt_array($curl, [
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CONNECTTIMEOUT => 5,
		CURLOPT_TIMEOUT => 10,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_USERAGENT => 'NAIK-O/1.0'
	]);
	$response = curl_exec($curl);
	curl_close($curl);

	return $response === false ? [] : (json_decode($response, true) ?: []);
}


function openstreetmap_distance($jemput, $tujuan) {
	$locations = [];
	foreach ([$jemput, $tujuan] as $location) {
		$url = 'https://nominatim.openstreetmap.org/search?' . http_build_query([
			'q' => $location,
			'format' => 'jsonv2',
			'limit' => 1,
			'countrycodes' => 'id'
		]);
		$result = request_json($url);
		$locations[] = $result[0] ?? null;
	}

	if (!$locations[0] || !$locations[1]) {
		return false;
	}

	$routeUrl = sprintf(
		'https://router.project-osrm.org/route/v1/driving/%s,%s;%s,%s?overview=false',
		$locations[0]['lon'], $locations[0]['lat'], $locations[1]['lon'], $locations[1]['lat']
	);
	$route = request_json($routeUrl);
	$meters = (int) ($route['routes'][0]['distance'] ?? 0);
	if (($route['code'] ?? '') !== 'Ok' || $meters < 1) {
		return false;
	}

	$kilometers = $meters / 1000;
	return [
		'meters' => $meters,
		'text' => number_format($kilometers, 1, ',', '.') . ' km'
	];
}

function calculate_trip_price($meters) {
	$kilometers = max(1, (int) ceil($meters / 1000));
	return [
		'kilometers' => $kilometers,
		'price' => 5000 + ($kilometers * 3000)
	];
}
?>