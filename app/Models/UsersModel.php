<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['fname', 'lname', 'username', 'password'];

   public function registerUser($data){
    $this->insert($data);
   }
}
