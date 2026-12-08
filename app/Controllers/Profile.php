<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    /*==========================================
      View Profile
    ==========================================*/
    public function index()
    {
        $userModel = new UserModel();

        $data['user'] = $userModel->find(session()->get('id'));

        return view('profile/index', $data);
    }

    /*==========================================
      Edit Profile Page
    ==========================================*/
    public function edit()
    {
        $userModel = new UserModel();

        $data['user'] = $userModel->find(session()->get('id'));

        return view('profile/edit', $data);
    }

    /*==========================================
      Update Profile
    ==========================================*/
    public function update()
    {
        $userModel = new UserModel();

        $user = $userModel->find(session()->get('id'));

        $profile = $this->request->getFile('profile_picture');

        $imageName = $user['profile_picture'];

        if ($profile && $profile->isValid() && !$profile->hasMoved()) {

            $imageName = $profile->getRandomName();

            $profile->move('uploads/profile', $imageName);
        }

        $userModel->update(session()->get('id'), [

            'fullname' => $this->request->getPost('fullname'),

            'email' => $this->request->getPost('email'),

            'profile_picture' => $imageName

        ]);

        /* Update Session */

        session()->set([

            'fullname' => $this->request->getPost('fullname'),

            'profile_picture' => $imageName

        ]);

        return redirect()
            ->to('/profile')
            ->with('success', 'Profile updated successfully.');
    }

    /*==========================================
      Change Password Page
    ==========================================*/
    public function password()
    {
        return view('profile/change_password');
    }

    /*==========================================
      Save New Password
    ==========================================*/
    public function changePassword()
    {
        $userModel = new UserModel();

        $user = $userModel->find(session()->get('id'));

        $current = $this->request->getPost('current_password');

        $new = $this->request->getPost('new_password');

        $confirm = $this->request->getPost('confirm_password');

        if (!password_verify($current, $user['password'])) {

            return redirect()
                ->back()
                ->with('error', 'Current password is incorrect.');
        }

        if ($new != $confirm) {

            return redirect()
                ->back()
                ->with('error', 'Password confirmation does not match.');
        }

        $userModel->update(session()->get('id'), [

            'password' => password_hash($new, PASSWORD_DEFAULT)

        ]);

        return redirect()
            ->to('/profile')
            ->with('success', 'Password changed successfully.');
    }
}