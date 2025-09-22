<?php

namespace App\Controllers;

class Page extends BaseController
{

    public function view_admin_login()
    {
        if (session()->get('logged_in') == true) {
            // echo "invalid";
            return redirect()->to(base_url('/view-admin-alredylogin'));
        }

        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Login'])
        ];
        return view('/admin/view/view-admin-login', $data);
    }

    public function view_admin_alredylogin()
    {
        if (session()->get('logged_in') != true) {
            // echo "invalid";
            return redirect()->to(base_url('/view-admin-login'));
        }

        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Login'])
        ];
        return view('/admin/view/view-admin-alredylogin', $data);
    }
}
