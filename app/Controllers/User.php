<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;

class User extends ResourceController
{
    use ResponseTrait;

    public function imageValidate()
    {
        $validated = $this->validate([
            'file' => [
                'uploaded[gambar]',
                'is_image[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/gif,image/png]',
                'max_size[gambar,1096]',
            ],
        ]);
        if ($validated) {
            $message = array('status' => "Valid");
        } else {
            $message = array('status' => $this->validator->getError("file"));
        }
        return $message;
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $data = $model->where("user_name", $this->request->getVar('username'))->first();
        if (!$data)
            return $this->respond(['status' => 404, 'notif' => "Failed, Username atau password salah."]);

        $verify = password_verify($this->request->getVar('password'), $data['password']);
        if (!$verify)
            return $this->respond(['status' => 404, 'notif' => "Failed, Username atau password salah."]);

        $ses_data = [
            'id' => $data['id'],
            'instansi' => $data['instansi'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'username' => $data['user_name'],
            'level' => $data['level'],
            'foto' => $data['foto'],
            'active' => $data['active'],
            'logged_in' => TRUE
        ];
        $session->set($ses_data);

        // $log = new VisitorModel();
        // $log->addUserLog($data['id']);

        if ($data['level'] == 1 || $data['level'] == 3 || $data['level'] == 4 || $data['level'] == 5) {
            $url = base_url('admin');
        } else {
            $url = base_url('opd');
        }

        $response = ['status' => 200, 'notif' => "Success", 'url' => $url, 'logged_in' => session()->get('logged_in')];
        return $this->respond($response);
    }

    public function update($id = null)
    {
        $model = new UserModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'user_name' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ];
        $update = $model->update(decrypt($id), $data);
        if ($update) {
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => base_url('view-admin-profile')
            );
        } else {
            $message = array('status' => 404, 'notif' => 'Failed');
        }

        // $log = new VisitorModel();
        // $log->addUserLog(decrypt($id));

        return $this->respond($message);
    }

    public function addimage($id = null)
    {
        $file = $this->request->getFile('gambar');
        $validated = $this->imageValidate();
        $model = new UserModel();
        $getdata = $model->where('id', decrypt($id))->first();
        if ($validated['status'] == 'Valid') {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/users/', $newName);
                $data = [
                    'foto' => $newName
                ];
                $model->updateuser(decrypt($id), $data);

                if (file_exists(ROOTPATH . 'public/uploads/users/' . $getdata['foto'])) {
                    unlink(ROOTPATH . 'public/uploads/users/' . $getdata['foto']);
                }

                $message = array(
                    'status' => 200,
                    'notif' => 'Success',
                    'id' => base_url('view-admin-profile')
                );
            } else {
                $message = array('status' => 404, 'notif' => 'Upload failed');
            }
        } else {
            $message = array('status' => 404, 'notif' => $validated['status']);
        }

        // $log = new VisitorModel();
        // $log->addUserLog(decrypt($id));

        return $this->respond($message);
    }

    public function resetpass($id = null)
    {
        $model = new UserModel();
        $cekdata = $model->where("id", decrypt($id))->first();
        $verify = password_verify($this->request->getVar('oldpassword'), $cekdata['password']);
        if (Pass_Reg($this->request->getVar('password')) != 'Ok') {
            $message = array('status' => 404, 'notif' => 'Password harus tanpa spasi terdiri dari 8 karakter dengan huruf besar, huruf kecil, angka, dan karakter !@#$%, Contoh: Sr1kanD1#! ');
        } else if ($this->request->getVar('password') != $this->request->getVar('re-password')) {
            $message = array('status' => 404, 'notif' => 'Ulangi password tidak sesuai');
        } else if (!$verify) {
            $message = array('status' => 404, 'notif' => 'Password anda tidak sesuai');
        } else {
            $data = [
                'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT)
            ];
            $model->updateuser(decrypt($id), $data);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => base_url('view-admin-profile')
            );
        }

        // $log = new VisitorModel();
        // $log->addUserLog(decrypt($id));

        return $this->respond($message);
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('/view-admin-login'));
    }
}
