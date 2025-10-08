<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RegistrationController extends BaseController
{
    public function index()
    {
        return view('auth/register_user_form');
    }
     public function create (){
        $data = 
        [ 
            'fname' => $this->request->getPost('fname'),
            'lname' => $this->request->getPost('lname'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
        ];

        $UsersModel = model('UsersModel');

        $UsersModel->registerUser($data);
     }
}
