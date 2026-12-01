<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Admin
$route['admin']        = 'administrator/Admin_dashboard_controller/index';
$route['admin/login']  = 'administrator/admin_auth_controller/index';
$route['admin/logout'] = 'administrator/admin_auth_controller/logout';

// Admin kategori
$route['administrator/kategori'] = 'administrator/kategori_controller/index';
$route['administrator/kategori/tambah'] = 'administrator/kategori_controller/tambah_kategori';
$route['administrator/kategori/hapus/(:num)'] = 'administrator/kategori_controller/hapus_kategori/$1';
$route['administrator/kategori/ubah/(:num)'] = 'administrator/kategori_controller/ubah_kategori/$1';

// Alias agar tautan lama pada modul tetap berjalan
$route['admin/kategori'] = 'administrator/kategori_controller/index';
$route['admin/kategori/tambah'] = 'administrator/kategori_controller/tambah_kategori';
$route['admin/kategori/hapus/(:num)'] = 'administrator/kategori_controller/hapus_kategori/$1';
$route['admin/kategori/ubah/(:num)'] = 'administrator/kategori_controller/ubah_kategori/$1';

// Produk (Akses via administrator/)
$route['administrator/produk'] = 'administrator/Produk_controller/index';
$route['administrator/produk/tambah'] = 'administrator/Produk_controller/tambah_produk';
$route['administrator/produk/ubah/(:num)'] = 'administrator/Produk_controller/ubah_produk/$1';
$route['administrator/produk/hapus/(:num)'] = 'administrator/Produk_controller/hapus_produk/$1';

// Alias route produk
$route['administrator/produk'] = 'administrator/Produk_controller/index';
$route['admin/produk/tambah'] = 'administrator/Produk_controller/tambah_produk';
$route['admin/produk/ubah/(:num)'] = 'administrator/Produk_controller/ubah_produk/$1';
$route['admin/produk/hapus/(:num)'] = 'administrator/Produk_controller/hapus_produk/$1';

// Admin ongkir
$route['administrator/ongkir'] = 'administrator/ongkir_controller/index';
$route['administrator/ongkir/tambah'] = 'administrator/ongkir_controller/tambah_ongkir';
$route['administrator/ongkir/hapus/(:num)'] = 'administrator/ongkir_controller/hapus_ongkir/$1';
$route['administrator/ongkir/ubah/(:num)'] = 'administrator/ongkir_controller/ubah_ongkir/$1';

#pelanggan
$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';
$route['profil'] = 'pelanggan_controller/profil';

#ecom
$route['produk'] = 'Produk_controller/detail';
$route['produk/(:num)'] = 'Produk_controller/detail/$1';

#Keranjang
$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah_keranjang';
$route['keranjang/hapus'] = 'keranjang_controller/hapus_produk_keranjang';

#Pesanan
$route['pesanan'] = 'pesanan_controller/index';
$route['pesanan/tambah'] = 'pesanan_controller/tambah_pesanan';