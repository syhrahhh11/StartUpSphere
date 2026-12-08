<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function saveRegister()
{
    $userModel = new UserModel();

    /*=========================================
      Upload Profile Picture
    =========================================*/

    $profile = $this->request->getFile('profile_picture');

    $profileName = 'default-user.png';

    if ($profile && $profile->isValid() && !$profile->hasMoved()) {

        $profileName = $profile->getRandomName();

        $profile->move('uploads/profile', $profileName);

    }

    /*=========================================
      Save User
    =========================================*/

    $userModel->save([

        'fullname' => $this->request->getPost('fullname'),

        'email' => $this->request->getPost('email'),

        'password' => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        ),

        'role' => $this->request->getPost('role'),

        'profile_picture' => $profileName

    ]);

    return redirect()
            ->to('/login')
            ->with('success','Registration successful.');
    }

    public function authenticate()
    {
        helper('cookie');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
                    ->where('email',$email)
                    ->first();

                    if($user)
                    {
                        if(password_verify(
                $password,
                $user['password']
            ))
            {
                session()->set([

                    'id' => $user['id'],
                    'fullname' => $user['fullname'],
                    'role' => $user['role'],
                    'profile_picture' => $user['profile_picture'],
                    'logged_in' => true

                ]);

                // Remember Me
                if ($this->request->getPost('remember')) {

                    set_cookie(
                        'remember_email',
                        $email,
                        60 * 60 * 24 * 30 // 30 days
                    );

                } else {

                    delete_cookie('remember_email');

                }

                if($user['role']=='admin')
                {
                    return redirect()->to('/admin');
                }

                if($user['role']=='founder')
                {
                    return redirect()->to('/founder');
                }

                if($user['role']=='mentor')
                {
                    return redirect()->to('/mentor');
                }
            }
        }

        return redirect()
                ->back()
                ->with('error','Invalid Login');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}