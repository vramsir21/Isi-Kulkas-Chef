<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard/index';

$route['kategori'] = 'kategori/index';
$route['kategori/tambah'] = 'kategori/tambah';
$route['kategori/simpan'] = 'kategori/simpan';
$route['kategori/edit/(:any)'] = 'kategori/edit/$1';
$route['kategori/update/(:any)'] = 'kategori/update/$1';
$route['kategori/hapus/(:any)'] = 'kategori/hapus/$1';

$route['bahan'] = 'bahan/index';
$route['bahan/tambah'] = 'bahan/tambah';
$route['bahan/simpan'] = 'bahan/simpan';
$route['bahan/detail/(:any)'] = 'bahan/detail/$1';
$route['bahan/edit/(:any)'] = 'bahan/edit/$1';
$route['bahan/update/(:any)'] = 'bahan/update/$1';
$route['bahan/hapus/(:any)'] = 'bahan/hapus/$1';

$route['mutasi'] = 'mutasi/index';
$route['mutasi/tambah'] = 'mutasi/tambah';
$route['mutasi/simpan'] = 'mutasi/simpan';
$route['mutasi/hapus/(:any)'] = 'mutasi/hapus/$1';

$route['belanja'] = 'belanja/index';
$route['belanja/tambah'] = 'belanja/tambah';
$route['belanja/simpan'] = 'belanja/simpan';
$route['belanja/edit/(:any)'] = 'belanja/edit/$1';
$route['belanja/update/(:any)'] = 'belanja/update/$1';
$route['belanja/status/(:any)'] = 'belanja/status/$1';
$route['belanja/hapus/(:any)'] = 'belanja/hapus/$1';
$route['belanja/generate-otomatis'] = 'belanja/generate_otomatis';

$route['resep'] = 'resep/index';
$route['resep/ai-saran'] = 'resep/ai_saran';
$route['resep/tambah-belanja'] = 'resep/tambah_belanja';

$route['export'] = 'export/index';
$route['export/excel'] = 'export/excel';
$route['export/pdf'] = 'export/pdf';
$route['export/belanja-excel'] = 'export/belanja_excel';
$route['export/belanja-pdf'] = 'export/belanja_pdf';

$route['file/serve/(:any)'] = 'file/serve/$1';
