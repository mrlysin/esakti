<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id',
        'nama',
        'user_name',
        'email',
        'foto',
        'password',
        'level',
        'active'
    ];

    function updateuser($id, $data)
    {
        $this->db->table('users')->where('id', $id)->update($data);
    }

}
