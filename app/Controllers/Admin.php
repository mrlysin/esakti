<?php

namespace App\Controllers;

//srikandi
use App\Models\SuratModel;
use App\Models\UserModel;

//end srikandi

class Admin extends BaseController
{

    //SECTION - Admin 
    public function index()
    {
        $rekapSurat = new SuratModel();
        $jumlah = $rekapSurat->rekapSurat();
        $instansi = $rekapSurat->rekapSuratInstansiLimit();
        $limit = $rekapSurat->dataSuratLimit();
        $verif = $rekapSurat->rekapSuratVerif();

        $user = new UserModel();
        $cekdata = $user->select('password')->where("id", session('id'))->first();
        $verify = password_verify(12345678, $cekdata['password']);
        if ($verify) {
            $password = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            Password anda masih default, untuk keamanan silahkan ganti password anda. <a href="' . base_url('view-admin-profile') . '">Ganti sekarang</a></div>';
        } else {
            $password = '';
        }

        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Dashboard']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Dashboard', 'li_1' => 'Dashboard', 'li_2' => 'Dashboard']),
            'surat' => $jumlah,
            'instansi' => $instansi,
            'limit' => $limit,
            'verif' => $verif,
            'alert' => ['password' => $password]
        ];

        return view('admin', $data);
    }

    //SECTION - srikandi

    function dashboard_opd()
    {
        $model = new SuratModel();
        $user = new UserModel();
        $cekdata = $user->select('password')->where("id", session('id'))->first();
        $verify = password_verify(12345678, $cekdata['password']);
        if ($verify) {
            $password = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            Password anda masih default, untuk keamanan silahkan ganti password anda. <a href="' . base_url('view-admin-profile') . '">Ganti sekarang</a></div>';
        } else {
            $password = '';
        }
        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Dashboard']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Dashboard', 'li_1' => 'Dashboard', 'li_2' => 'Instansi']),
            'surat' => $model->detailLaporanInstansi(encrypt(session('instansi'))),
            'verif' => $model->rekapSuratVerifInstansi(encrypt(session('instansi'))),
            'alert' => ['password' => $password]
        ];
        return view('/opd', $data);
    }

    function input_data_surat()
    {
        if (session('level') != 5) {
            return redirect()->to(base_url('/admin'));
        }
        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Input data Surat']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Surat', 'li_1' => 'Data Surat', 'li_2' => 'Input']),
        ];
        return view('/admin/form/form-data-surat-input', $data);
    }

    function edit_data_surat($id)
    {
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->detailSurat($id),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Edit data Surat']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Edit data Surat', 'li_1' => 'Data Surat', 'li_2' => 'Edit']),
        ];
        return view('/admin/form/form-data-surat-edit', $data);
    }

    function data_surat($kode = null)
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = null;
        }

        $model = new SuratModel();
        if (session('level') == '2') {
            $surat = $model->dataSuratInstansi(encrypt(session('instansi')), $tahun, $bulan);
        } else {
            $surat = $model->dataSurat($kode);
        }
        $verif = $model->rekapSuratVerifKategoriKode($kode);
        $data = [
            'data_surat' =>  $surat,
            'kode' =>  $kode,
            'verif' =>  $verif,
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Data Surat']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Data Surat', 'li_1' => 'Data', 'li_2' => 'Surat']),
        ];
        return view('/admin/view/view-admin-data-surat', $data);
    }

    function data_surat_all()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = null;
        }

        $model = new SuratModel();
        $surat = $model->dataSuratInstansiAll($tahun, $bulan);

        $data = [
            'data_surat' =>  $surat,
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Data Surat']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Data Surat', 'li_1' => 'Data', 'li_2' => 'Surat']),
        ];
        return view('/admin/view/view-admin-data-surat-all', $data);
    }

    function detail_data_surat($id)
    {
        $model = new SuratModel();
        $data = [
            'detail_surat' => $model->detailSurat($id),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Detail Surat']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Surat', 'li_1' => 'Detail', 'li_2' => 'Surat']),
        ];
        return view('/admin/detail/detail-data-surat', $data);
    }

    function laporan_opd()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->laporanSuratInstansi(1, $tahun),
            'tahun' =>  $tahun,
            'jenis' => encrypt(1),
            'url' => 'view-admin-laporan-opd',
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan OPD ' . $tahun]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan OPD ' . $tahun, 'li_1' => 'Laporan', 'li_2' => 'OPD']),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }

    function laporan_kecamatan()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->laporanSuratInstansi(5, $tahun),
            'tahun' =>  $tahun,
            'jenis' => encrypt(5),
            'url' => 'view-admin-laporan-kecamatan',
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan Kecamatan ' . $tahun]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan Kecamatan ' . $tahun, 'li_1' => 'Laporan', 'li_2' => 'Kecamatan']),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }

    function laporan_desa()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->laporanSuratInstansi(3, $tahun),
            'tahun' =>  $tahun,
            'jenis' => encrypt(3),
            'url' => 'view-admin-laporan-desa',
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan Desa ' . $tahun]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan Desa ' . $tahun, 'li_1' => 'Laporan', 'li_2' => 'Desa']),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }

    function laporan_smp()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->laporanSuratInstansi(2, $tahun),
            'tahun' =>  $tahun,
            'jenis' => encrypt(2),
            'url' => 'view-admin-laporan-smp',
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan SMP ' . $tahun]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan SMP ' . $tahun, 'li_1' => 'Laporan', 'li_2' => 'SMP']),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }

    function laporan_puskesmas()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }
        $model = new SuratModel();
        $data = [
            'data_surat' => $model->laporanSuratInstansi(4, $tahun),
            'tahun' =>  $tahun,
            'jenis' => encrypt(4),
            'url' => 'view-admin-laporan-puskesmas',
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan Puskesmas ' . $tahun]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan Puskesmas ' . $tahun, 'li_1' => 'Laporan', 'li_2' => 'Puskesmas']),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }

    function detail_laporan($id)
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = null;
        }

        $model = new SuratModel();
        $data = [
            'data_surat' => $model->dataSuratInstansi($id, $tahun, $bulan),
            'instansi' => $model->detailLaporanInstansi($id),
            'id' => $id,
            'url' => 'detail-laporan/' . $id,
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan Detail']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan Detail', 'li_1' => 'Laporan', 'li_2' => 'Detail']),
        ];
        return view('/admin/detail/detail-laporan', $data);
    }

    function data_user()
    {
        $model = new SuratModel();
        $data = [
            'data_user' => $model->dataUser(),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Data User']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Data User', 'li_1' => 'Data', 'li_2' => 'User']),
        ];
        return view('/admin/view/view-admin-data-user', $data);
    }

    function panduan()
    {
        $model = new SuratModel();
        $data = [
            'data_user' => $model->dataPanduan(),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Data Panduan']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Data Panduan', 'li_1' => 'Data', 'li_2' => 'Panduan']),
        ];
        return view('/admin/view/view-admin-data-panduan', $data);
    }

    function panduanuser()
    {
        $model = new SuratModel();
        $data = [
            'data_user' => $model->dataPanduan(),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Panduan User']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Panduan User', 'li_1' => 'User', 'li_2' => 'Panduan']),
        ];
        return view('/admin/view/view-admin-data-panduan-user', $data);
    }

    function panduanuserlihat($id = null)
    {
        $model = new SuratModel();
        $data = [
            'data' => $model->getPanduanById(decrypt($id)),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Panduan User']),
            'page_title' => view('layout/backend/page-title', ['title' => 'Panduan User', 'li_1' => 'Panduan', 'li_2' => 'Lihat Panduan']),
        ];
        return view('/admin/view/view-admin-data-panduan-user-lihat', $data);
    }

    //SECTION END - srikandi

    //SECTION - Profile Admin
    public function view_admin_profile()
    {
        $model = new UserModel();
        $user = $model->where('id', session('id'))->first();
        $data = [
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Profile']),
            'page_title' => view('layout/backend/page-title', [
                'title' => 'Profile',
                'li_1' => 'Profile',
                'li_2' => 'Profile Setting'
            ]),
            'user' => $user
        ];
        return view('/admin/view/view-admin-profile', $data);
    }

    //SECTION END - Profile Admin

    //SECTION - Laporan

    function laporan()
    {
        if (@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = date('Y');
        }

        if (@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = null;
        }

        if (@$this->request->getGet('kategori')) {
            $kategori = $this->request->getGet('kategori');
        } else {
            $kategori = null;
        }

        $model = new SuratModel();
        $data = [
            'data_surat' => $model->getLaporan($kategori, $tahun, $bulan),
            'kategori' =>  $model->getKodeKategori(),
            'title_meta' => view('layout/backend/title-meta', ['title' => 'Laporan ' . $kategori]),
            'page_title' => view('layout/backend/page-title', ['title' => 'Laporan ' . $kategori, 'li_1' => 'Laporan', 'li_2' => $kategori]),
        ];
        return view('/admin/view/view-admin-laporan', $data);
    }
}
