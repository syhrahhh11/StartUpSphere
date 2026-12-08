<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    /*=========================================
    Display All Users
    =========================================*/

    public function index()
    {
        $userModel = new UserModel();

        $search = $this->request->getGet('search');

        $role = $this->request->getGet('role');

        $builder = $userModel;

        if(!empty($search))
        {
            $builder->groupStart()
                    ->like('fullname',$search)
                    ->orLike('email',$search)
                    ->groupEnd();
        }

        if(!empty($role))
        {
            $builder->where('role',$role);
        }

        $data['users']=$builder
            ->orderBy('id','DESC')
            ->findAll();

        $data['search']=$search;

        $data['role']=$role;

        return view('users/index',$data);
    }

    /*=========================================
    View User
    =========================================*/

    public function view($id)
    {
        $userModel = new UserModel();

        $data['user']=$userModel->find($id);

        if(!$data['user'])
        {
            return redirect()
                ->to('/users')
                ->with('error','User not found.');
        }

        return view('users/view',$data);
    }

    /*=========================================
    Edit User
    =========================================*/

    public function edit($id)
    {
        $userModel = new UserModel();

        $data['user']=$userModel->find($id);

        return view('users/edit',$data);
    }

    /*=========================================
    Update User
    =========================================*/

    public function update($id)
    {
        $userModel = new UserModel();

        $user = $userModel->find($id);

        if(!$user)
        {
            return redirect()->to('/users');
        }

        $picture = $this->request->getFile('profile_picture');

        $imageName = $user['profile_picture'];

        if($picture && $picture->isValid() && !$picture->hasMoved())
        {
            $imageName = $picture->getRandomName();

            $picture->move('uploads/profile',$imageName);
        }

        $data=[

            'fullname'=>$this->request->getPost('fullname'),

            'email'=>$this->request->getPost('email'),

            'role'=>$this->request->getPost('role'),

            'profile_picture'=>$imageName

        ];

        if($this->request->getPost('password'))
        {
            $data['password']=password_hash(

                $this->request->getPost('password'),

                PASSWORD_DEFAULT

            );
        }

        $userModel->update($id,$data);

        return redirect()

            ->to('/users')

            ->with('success','User updated successfully.');
    }

    /*=========================================
    Delete User
    =========================================*/

    public function delete($id)
    {
        $userModel = new UserModel();

        $userModel->delete($id);

        return redirect()

            ->to('/users')

            ->with('success','User deleted successfully.');
    }
}