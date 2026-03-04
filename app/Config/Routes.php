<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Landing::index');
$routes->get('/beranda', 'Landing::beranda');
$routes->get('/login-mahasiswa', 'Auth::loginMahasiswa');
$routes->get('/login-recruiter', 'Auth::loginRecruiter');
$routes->get('register-mahasiswa', 'Auth::registerMahasiswa');
$routes->get('register-recruiter', 'Auth::registerRecruiter');
$routes->post('auth/prosesRegisterMahasiswa', 'Auth::prosesRegisterMahasiswa');
$routes->get('dashboard-mahasiswa', 'Mahasiswa::dashboard');
$routes->post('auth/cekLoginMahasiswa', 'Auth::cekLoginMahasiswa');
$routes->get('mahasiswa/dashboard', 'Mahasiswa::dashboard');
$routes->post('auth/prosesRegisterRecruiter', 'Auth::prosesRegisterRecruiter');
$routes->post('auth/cekLoginRecruiter', 'Auth::cekLoginRecruiter');
$routes->get('recruiter/dashboard', 'Recruiter::dashboard');
$routes->get('/recruiter/profile', 'Recruiter::profile');
$routes->post('/recruiter/profile', 'Recruiter::updateProfile');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('recruiter/lowongan', 'Recruiter::lowongan');
$routes->get('recruiter/lowongan/tambah', 'Recruiter::tambahLowongan');
$routes->post('recruiter/lowongan/simpan', 'Recruiter::simpanLowongan');
$routes->post('recruiter/skill/tambah', 'Recruiter::tambahSkillBaru');
$routes->get('recruiter/lowongan/edit/(:num)', 'Recruiter::editLowongan/$1');
$routes->get('recruiter/lowongan/hapus/(:num)', 'Recruiter::hapusLowongan/$1');
$routes->post('recruiter/lowongan/update/(:num)', 'Recruiter::updateLowongan/$1');
$routes->get('recruiter/pelamar', 'Recruiter::pelamar');
$routes->get('recruiter/pencocokan', 'Recruiter::pencocokan');
$routes->get('recruiter/lowongan/detail/(:num)', 'Recruiter::detailLowongan/$1');
$routes->get('mahasiswa/isi_profil', 'Mahasiswa::isi_profil');
$routes->post('mahasiswa/simpan_profil', 'Mahasiswa::simpan_profil');
$routes->get('mahasiswa/profil', 'Mahasiswa::profil_form');
$routes->get('mahasiswa/profil', 'Mahasiswa::profil');
$routes->post('mahasiswa/tambah_skill', 'Mahasiswa::tambah_skill');
$routes->post('mahasiswa/update_profil', 'Mahasiswa::update_profil');
$routes->get('mahasiswa/rekomendasi', 'Mahasiswa::rekomendasi');
$routes->get('mahasiswa/lowongan', 'Mahasiswa::lowongan');
$routes->get('mahasiswa/lamaran', 'Mahasiswa::lamaran');
$routes->get('mahasiswa/lowongan/(:num)', 'Mahasiswa::detail_lowongan/$1');
$routes->post('mahasiswa/lamar/(:num)', 'Mahasiswa::lamar/$1');
$routes->get('recruiter/pelamar/(:num)/(:num)', 'Recruiter::detailPelamar/$1/$2');
$routes->post('recruiter/update_status_lamaran', 'Recruiter::update_status_lamaran');
$routes->get('auth/google', 'Auth::googleLoginMahasiswa');
$routes->get('auth/google/recruiter', 'Auth::googleLoginRecruiter');

$routes->get('auth/google/callback', 'Auth::googleCallbackMahasiswa');
$routes->get('auth/google/recruiter/callback', 'Auth::googleCallbackRecruiter');
