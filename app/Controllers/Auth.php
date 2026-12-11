<?php
namespace App\Controllers;
use App\Models\AdminModel;
class Auth extends BaseController
{
public function index()
{
helper('form');
if (session()->get('isLoggedIn')) {
return redirect()->to('/');
}
return view('auth/login');
}
public function authenticate()
{
helper('form');
$adminModel = model(AdminModel::class);
$username = $this->request->getPost('username');
$password = $this->request->getPost('password');
$admin = $adminModel->where('username', $username)->first();
if ($admin && $admin['password'] == md5($password)) {
session()->set(['admin_id' => $admin['id'], 'username' => $admin['username'], 'isLoggedIn' => true]);
return redirect()->to('/');
}
$data['error'] = 'Invalid username or password.';
return view('auth/login', $data);
}
public function logout()
{
session()->destroy();
return redirect()->to('/login');
}
}
