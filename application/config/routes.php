<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login']['get']  = 'auth/index';
$route['login']['post'] = 'auth/login';
$route['logout'] = 'auth/logout';

// Home
$route['home'] = 'home/index';

// Inventaris (Aset)
$route['inventaris'] = 'inventaris/index';
$route['inventaris/tambah'] = 'inventaris/create';
$route['inventaris/simpan'] = 'inventaris/store';
$route['inventaris/edit/(:num)'] = 'inventaris/edit/$1';
$route['inventaris/update/(:num)'] = 'inventaris/update/$1';
$route['inventaris/hapus/(:num)'] = 'inventaris/delete/$1';
//my doing
$route['inventaris/preview-kode/(:num)'] = 'inventaris/preview_kode/$1';
//mine

// Kelola User (admin only)
$route['user'] = 'user/index';
$route['user/tambah'] = 'user/create';
$route['user/simpan'] = 'user/store';
$route['user/edit/(:num)'] = 'user/edit/$1';
$route['user/update/(:num)'] = 'user/update/$1';
$route['user/hapus/(:num)'] = 'user/delete/$1';

// Peminjaman
$route['peminjaman'] = 'peminjaman/index';

$route['peminjaman/peminjam'] = 'peminjaman/peminjam_index';
$route['peminjaman/peminjam/tambah'] = 'peminjaman/peminjam_create';
$route['peminjaman/peminjam/simpan'] = 'peminjaman/peminjam_store';

$route['peminjaman/tambah'] = 'peminjaman/create';
$route['peminjaman/simpan'] = 'peminjaman/store';
$route['peminjaman/detail/(:num)'] = 'peminjaman/detail/$1';
$route['peminjaman/status/(:num)'] = 'peminjaman/update_status/$1';
$route['peminjaman/kembalikan/(:num)'] = 'peminjaman/kembalikan/$1';
$route['peminjaman/surat/(:num)'] = 'peminjaman/surat/$1';
