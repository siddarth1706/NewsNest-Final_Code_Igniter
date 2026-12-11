<?php
namespace App\Controllers;
use App\Models\UserModel;
class User extends BaseController
{
public function register()
{
helper('form');
return view('user/register');
}
public function store()
{
helper('form');
$userModel = model(UserModel::class);
$rules = ['username' => 'required|min_length[3]|is_unique[users.username]', 'email' => 'required|valid_email|is_unique[users.email]', 'password' => 'required|min_length[6]', 'confirm_password' => 'required|matches[password]'];
if (!$this->validate($rules)) {
return view('user/register');
}
$userModel->save(['username' => $this->request->getPost('username'), 'email' => $this->request->getPost('email'), 'password' => md5($this->request->getPost('password'))]);
$data['success'] = 'Account created successfully. Please login.';
return view('user/login', $data);
}
public function login()
{
helper('form');
return view('user/login');
}
public function authenticate()
{
helper('form');
$userModel = model(UserModel::class);
$username = $this->request->getPost('username');
$password = $this->request->getPost('password');
$user = $userModel->where('username', $username)->first();
if ($user && $user['password'] == md5($password)) {
session()->set(['user_id' => $user['id'], 'user_username' => $user['username'], 'userIsLoggedIn' => true]);
return redirect()->to('/');
}
$data['error'] = 'Invalid username or password.';
return view('user/login', $data);
}
public function logout()
{
session()->remove(['user_id', 'user_username', 'userIsLoggedIn']);
return redirect()->to('/');
}
}
