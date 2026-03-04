<?php

namespace App\Controllers;

use Google\Client;
use Google\Service\Oauth2;
use Config\Google;

class Auth extends BaseController
{
    public function loginMahasiswa()
    {
        return view('auth/login_mahasiswa');
    }
public function loginRecruiter()
    {
        return view('auth/login_recruiter');
    }
    public function registerMahasiswa()
    {
        return view('auth/register_mahasiswa');
    }
    public function registerRecruiter()
    {
        return view('auth/register_recruiter');
    }
public function prosesRegisterMahasiswa()
{
    $data = [
        'nama'     => $this->request->getPost('nama'),
        'email'    => $this->request->getPost('email'),
        'domisili' => $this->request->getPost('domisili'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
    ];

    if (!$data['nama'] || !$data['email'] || !$data['domisili'] || !$this->request->getPost('password')) {
        return redirect()->back()->withInput()->with('error', 'Semua field harus diisi.');
    }

    $mahasiswaModel = new \App\Models\MahasiswaModel();
    $mahasiswaModel->insert($data);

    return redirect()->to('/login-mahasiswa')->with('success', 'Berhasil daftar. Silakan login.');
}

public function cekLoginMahasiswa()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $mahasiswaModel = new \App\Models\MahasiswaModel();
    $mahasiswa = $mahasiswaModel->where('email', $email)->first();

    if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
    session()->set([
        'id_mahasiswa' => $mahasiswa['id_mahasiswa'],
        'nama' => $mahasiswa['nama'],
        'email' => $mahasiswa['email'],
        'logged_in' => true
    ]);
    
    session()->setFlashdata('notif', 'Login berhasil. Selamat datang, ' . $mahasiswa['nama'] . '!');
    
    return redirect()->to('/mahasiswa/dashboard');
}

    return redirect()->to('/login-mahasiswa')->with('error', 'Email atau password salah.');
}
public function prosesRegisterRecruiter()
{
    $data = [
        'nama'     => $this->request->getPost('nama'),
        'email'    => $this->request->getPost('email'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
    ];

    $recruiterModel = new \App\Models\RecruiterModel(); // recruiterModel model untuk tabel 'admin'
    $recruiterModel->insert($data);

    return redirect()->to('/login-recruiter')->with('success', 'Berhasil daftar sebagai recruiter.');
}
public function cekLoginRecruiter()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    // Panggil model recruiter (tabel 'admin')
    $recruiterModel = new \App\Models\RecruiterModel();
    $recruiter = $recruiterModel->where('email', $email)->first();

    if ($recruiter && password_verify($password, $recruiter['password'])) {
        // Login sukses, simpan ke session
        session()->set([
            'id_admin' => $recruiter['id_admin'],
            'nama'     => $recruiter['nama'],
           'email' => $recruiter['email'],
            'logged_in' => true
        ]);
        return redirect()->to('/recruiter/dashboard'); 
    } else {
        // Login gagal
        return redirect()->back()->with('error', 'Email atau password salah!');
    }
}
public function logout()
{
session()->destroy();
return redirect()->to(base_url('beranda')); 
}

public function googleLoginMahasiswa()
{
    $client = new Client();
    $client->setClientId('684453079510-ti82jqpipfg8883cspjkjot5q6qi878d.apps.googleusercontent.com');
    $client->setClientSecret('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');
    $client->setRedirectUri(base_url('auth/google/callback'));
    $client->addScope('email');
    $client->addScope('profile');

    return redirect()->to($client->createAuthUrl());
}


public function googleCallbackMahasiswa()
{
    $client = new Client();
    $client->setClientId('684453079510-ti82jqpipfg8883cspjkjot5q6qi878d.apps.googleusercontent.com');
    $client->setClientSecret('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');
    $client->setRedirectUri(base_url('auth/google/callback'));

    $token = $client->fetchAccessTokenWithAuthCode($this->request->getGet('code'));
    $client->setAccessToken($token);

    $oauth = new Oauth2($client);
    $user  = $oauth->userinfo->get();

    $m = new \App\Models\MahasiswaModel();
    $cek = $m->where('email', $user->email)->first();

    if(!$cek){ // user baru
        $m->insert([
            'nama' => $user->name,
            'email'=> $user->email,
            'domisili' => '-',
            'password' => '-'
        ]);
        session()->set([
            'id_mahasiswa'=> $m->insertID(),
            'nama'=> $user->name,
            'email'=> $user->email,
            'logged_in'=> true
        ]);
        return redirect()->to(base_url('mahasiswa/isi_profil'));
    }

    session()->set([
        'id_mahasiswa'=> $cek['id_mahasiswa'],
        'nama' => $cek['nama'],
        'email'=> $cek['email'],
        'logged_in'=>true
    ]);

    return redirect()->to(base_url('mahasiswa/dashboard'));
}


public function googleLoginRecruiter()
{
    $client = new Client();
    $client->setClientId('684453079510-acjq3q6b2aaj2t1v2ktj3rhluitqdgbc.apps.googleusercontent.com');
    $client->setClientSecret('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');
    $client->setRedirectUri(base_url('auth/google/recruiter/callback'));
    $client->addScope('email');
    $client->addScope('profile');
    
    return redirect()->to($client->createAuthUrl());
}


public function googleCallbackRecruiter()
{
    $client = new Client();
    $client->setClientId('684453079510-acjq3q6b2aaj2t1v2ktj3rhluitqdgbc.apps.googleusercontent.com');
    $client->setClientSecret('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');
    $client->setRedirectUri(base_url('auth/google/recruiter/callback'));

    $token = $client->fetchAccessTokenWithAuthCode($this->request->getGet('code'));
    $client->setAccessToken($token);

    $oauth = new Oauth2($client);
    $user  = $oauth->userinfo->get();

    $r = new \App\Models\RecruiterModel();
    $cek = $r->where('email', $user->email)->first();

    if(!$cek){
        $r->insert([
            'nama' => $user->name,
            'email'=> $user->email,
            'password'=>'-'
        ]);
        $cek = $r->where('email',$user->email)->first();
    }

    session()->set([
        'id_admin' => $cek['id_admin'],
        'nama'     => $cek['nama'],
        'email'    => $cek['email'],
        'logged_in'=>true
    ]);

    return redirect()->to(base_url('recruiter/dashboard'));
}
}