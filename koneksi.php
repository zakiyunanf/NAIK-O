<?php
$koneksi = mysqli_connect("localhost","root","","naik_o");
if (!$koneksi) die("Koneksi database gagal!");

function google_maps_directions_url($origin, $destination) {
	return 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode($origin) . '&destination=' . rawurlencode($destination);
}
?>