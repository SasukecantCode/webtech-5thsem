<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $data['title']   = 'Login';
        $data['active']  = 'login';
        $data['message'] = '';

        if ($this->request->is('post')) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $model = new UserModel();
            $user  = $model->where('username', $username)->first();

            if ($user && password_verify($password, $user['password_hash'])) {
                session()->regenerate();
                session()->set('user_id', $user['id']);
                return redirect()->to('/');
            }

            $data['message'] = 'Username or password was not correct.';
        }

        return view('auth/login', $data);
    }

    public function signup()
    {
        $data['title']  = 'Sign up';
        $data['active'] = 'signup';
        $data['errors'] = [];

        if ($this->request->is('post')) {
            $rules = [
                'username'         => 'required|alpha_dash|min_length[3]|max_length[80]|is_unique[users.username]',
                'password'         => 'required|min_length[8]',
                'confirm_password' => 'required|matches[password]',
            ];

            if ($this->validate($rules)) {
                $model = new UserModel();
                $model->insert([
                    'username'      => $this->request->getPost('username'),
                    'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                ]);

                session()->setFlashdata('notice', 'Account created. You can log in now.');
                return redirect()->to('login');
            }

            $data['errors'] = $this->validator->getErrors();
        }

        return view('auth/signup', $data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
