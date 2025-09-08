<?php

namespace App\Controllers;
use App\Models\UserModel;

class UserList extends BaseController
{
    protected $userModel;

    public function __construct(){
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userlist = $this->userModel->findAll();

        $totalAdmin = count(array_filter($userlist, fn($user) => $user['role'] == 'admin'));

        $data = [
            'title' => 'User List',
            'userlist' => $userlist,
            'totalAdmin' => $totalAdmin, 
        ];

        return view('admin/userlist/list', $data);
    }
    public function add(){

        $data = [
            'fullname' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'nohp' => $this->request->getPost('nohp'),
            'status' => $this->request->getPost('status'),
            'alamat' => $this->request->getPost('alamat'),
            'role' => $this->request->getPost('role')
        ];

        $this->userModel->insert($data);
        return redirect()->to(base_url('admin/userlist'))->with('alert','tambah_sukses');
    }

    public function update(){

        $id = $this->request->getPost('id');
        $data = [
            'fullname' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'nohp' => $this->request->getPost('nohp'),
            'status' => $this->request->getPost('status'),
            'alamat' => $this->request->getPost('alamat'),
            'role' => $this->request->getPost('role')
        ];

        $this->userModel->update($id,$data);
        return redirect()->to(base_url('admin/userlist'))->with('alert','update_sukses');
    }

    public function hapus($id)
    {
        $this->userModel->delete($id);
        return redirect()->to(base_url('admin/userlist'))->with('alert', 'hapus_sukses');
    }  
    
}
