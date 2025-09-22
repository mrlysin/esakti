<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratModel extends Model
{
    protected $table = 'data_surat';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id',
        'kategori',
        'klasifikasi',
        'sifat',
        'instansi',
        'nomor',
        'hal',
        'file',
        'tanggal',
        'verif',
        'verif_date',
        'verif_by',
        'create_date',
        'create_by',
        'update_date',
        'update_by',
        'disposisi',
        'disposisike',
        'tanggaldispo',
        'diambiloleh',
        'tanggalambil',
        'namaopdluar',
        'nomor_agenda',
        'nomor_agenda_date',
        'foto_pengambil',
        'naikke',
        'nomor_agenda_sek',
        'nomor_agenda_sek_date',
        'disposisi_sek',
        'disposisike_sek',
        'tanggaldispo_sek',
    ];

    function opd()
    {
        return $this->db->table('data_instansi')->where('jenis in (1,5)')->get()->getResultArray();
    }

    function kategori()
    {
        return $this->db->table('data_surat_kategori')->get()->getResultArray();
    }

    function sifat()
    {
        return $this->db->table('data_surat_sifat')->get()->getResultArray();
    }

    function klasifikasi()
    {
        return $this->db->table('data_surat_klasifikasi')->get()->getResultArray();
    }

    function dataSurat($kode)
    {
        $request = service('request');

        $builder = $this->db->table('view_data_surat');
        if ($kode != 'SEMUA') {
            $builder->where('kode', $kode);
        }
        if ($request->getGet('status') != null) {
            $builder->where('verif', decrypt($request->getGet('status')));
        }

        if (session('level') != '5') {
            $builder->where('id_naikke', 2);
        }
        if (session('level') == '3') {
            $builder->where('verif !=', 5);
            $builder->orderBy('no_ag = 0', 'DESC', false);
            $builder->orderBy('CASE WHEN no_ag = 0 THEN create_date END', 'DESC', false);
            $builder->orderBy('no_ag', 'DESC');
        }
        if (session('level') == '4') {
            $builder->where('verif <=', 4);
        }
        return $builder->get()->getResultArray();
        // return $this->db->table('view_data_surat')->get()->getResultArray();
    }

    function dataSuratLimit()
    {
        return $this->db->table('view_data_surat')
            ->limit(10)
            ->get()
            ->getResultArray();
    }

    // function detailSurat($id)
    // {
    //     return $this->db->table('view_data_surat')
    //         ->select('*')
    //         ->where('id', decrypt($id))
    //         ->orderBy('id', 'desc')
    //         ->get()
    //         ->getRowArray();
    // }

    function verifSurat($data)
    {
        $this->db->table('data_surat_verif')->insert($data);
    }

    function updateVerifSurat($id, $data)
    {
        $this->db->table('data_surat')->where('id', $id)->update($data);
    }

    function rekapSurat()
    {
        return $this->db->table('view_rekap_surat')->get()->getRowArray();
    }

    function rekapSuratInstansi()
    {
        return $this->db->table('view_rekap_surat_instansi')->get()->getResultArray();
    }

    function rekapSuratInstansiLimit()
    {
        return $this->db->table('view_rekap_surat_instansi')
            ->where('tahun', date('Y'))
            ->orderBy('total', 'DESC')
            ->limit(5)->get()->getResultArray();
    }

    function rekapSuratBulan($jenis, $tahun)
    {
        $builder = $this->db->table('view_rekap_surat_bulan_jenis_opd');
        $builder->select('tahun, kategori, jenis, sum(januari) as januari, sum(februari) as februari, sum(maret) as maret, sum(april) as april, 
        sum(mei) as mei, sum(juni) as juni, sum(juli) as juli, sum(agustus) as agustus, sum(september) as september, sum(oktober) as oktober, 
        sum(november) as november, sum(desember) as desember');
        if ($tahun != null) {
            $builder->where('tahun', $tahun);
            $builder->groupBy('tahun');
        }

        if ($jenis != null) {
            $builder->where('jenis', decrypt($jenis));
            $builder->groupBy('kategori, jenis');
        } else {
            $builder->groupBy('kategori');
        }
        return $builder->get()->getResultArray();
    }

    function rekapSuratBulanInstansi($id)
    {
        return $this->db->table('view_rekap_surat_bulan_instansi')
            ->where('tahun', date('Y'))
            ->where('instansi', decrypt($id))
            ->get()
            ->getResultArray();
    }

    function rekapSuratHari()
    {
        return $this->db->table('view_rekap_surat_hari')
            ->where('tahun', date('Y'))
            ->where('bulan', date('m'))
            ->get()
            ->getResultArray();
    }

    function rekapSuratHariInstansi($id)
    {
        return $this->db->table('view_rekap_surat_hari_instansi')
            ->where('tahun', date('Y'))
            ->where('bulan', date('m'))
            ->where('instansi', decrypt($id))
            ->get()
            ->getResultArray();
    }

    function rekapSuratHariInstansiAdminKab($id, $tahun, $bulan)
    {
        $builder = $this->db->table('view_rekap_surat_hari_instansi');
        if ($tahun != null) {
            $builder->where('tahun', $tahun);
        }

        if ($bulan != null) {
            $builder->where('bulan', $bulan);
        }

        $builder->where('instansi', decrypt($id));

        return $builder->get()->getResultArray();
    }

    function rekapSuratHariInstansiAdminKabAll($tahun, $bulan)
    {
        $builder = $this->db->table('view_rekap_surat_hari_instansi');
        if ($tahun != null) {
            $builder->where('tahun', $tahun);
        }

        if ($bulan != null) {
            $builder->where('bulan', $bulan);
        }

        return $builder->get()->getResultArray();
    }

    function dataSuratInstansiAll($tahun, $bulan)
    {
        $builder = $this->db->table('view_data_surat');
        $builder->select('id, nomor_agenda, nomor, hal, kategori, tanggal_surat, create_date, verif, verif_date');
        if ($tahun != null) {
            $builder->where('year(create_date)', $tahun);
        }
        if ($bulan != null) {
            $builder->where('month(create_date)', $bulan);
        }
        return $builder->get()->getResultArray();
    }


    function rekapSuratTotal()
    {
        return $this->db->table('view_rekap_surat')
            ->select('surat_masuk, nota_dinas, sk, perbup, proposal, surat_undangan, surat_keluar, kerjasama')
            ->get()->getRowArray();
    }

    function rekapSuratTotalInstansi($id)
    {
        return $this->db->table('view_rekap_surat_instansi')
            ->select('surat_masuk, surat_keluar')
            ->where('id', decrypt($id))
            ->get()
            ->getRowArray();
    }

    function rekapSuratVerif()
    {
        return $this->db->table('view_rekap_surat_verif_semua')->get()->getRowArray();
    }
    //rekap surat verif kategori kode
    function rekapSuratVerifKategoriKode($kode)
    {
        if ($kode != 'SEMUA') {
            $builder = $this->db->table('view_rekap_surat_verif_kategori_kode');
            $builder->where('kode', $kode);
            return $builder->get()->getRowArray();
        } else {
            return $this->rekapSuratVerif();
        }
    }

    function laporanSuratInstansi($jenis, $tahun)
    {
        $builder = $this->db->table('view_rekap_surat_instansi');
        $builder->select('id, nama, alias, jenis, jenis_instansi, tahun, sum(surat_masuk) as surat_masuk, sum(surat_keluar) as surat_keluar,
        sum(status_belum) as status_belum, sum(status_verif) as status_verif, sum(status_ditolak) as status_ditolak, sum(total) as total,
        sum(surat_bulan_ini) as surat_bulan_ini, max(terakhir_masuk) as terakhir_masuk, max(terakhir_keluar) as terakhir_keluar');
        $builder->where('jenis', $jenis);
        if ($tahun != null) {
            $builder->where('tahun', $tahun);
            $builder->groupBy('id');
        } else {
            $builder->groupBy('id');
        }
        $builder->orderBy('total', 'DESC');
        return $builder->get()->getResultArray();
    }

    function detailLaporanInstansi($id)
    {
        return $this->db->table('view_rekap_surat_instansi')
            ->where('id', decrypt($id))
            ->get()->getRowArray();
    }

    function dataSuratInstansi($id, $tahun, $bulan)
    {
        $builder = $this->db->table('view_data_surat');
        $builder->select('id, instansi, alias, nomor, hal, kategori, tanggal_surat, create_date, verif, verif_date');
        if ($tahun != null) {
            $builder->where('year(create_date)', $tahun);
        }
        if ($bulan != null) {
            $builder->where('month(create_date)', $bulan);
        }
        $builder->where('id_instansi', decrypt($id));
        return $builder->get()->getResultArray();
    }

    function rekapSuratVerifInstansi($id)
    {
        return $this->db->table('view_rekap_surat_verif_instansi')
            ->where('instansi', decrypt($id))
            ->get()
            ->getRowArray();
    }

    function dataUser()
    {
        $builder = $this->db->table('view_data_user');
        return $builder->get()->getResultArray();
    }

    function rstPassUser($data, $id)
    {
        $builder = $this->db->table('users');
        $builder->where('id', $id);
        $builder->update($data);
    }

    function dataPanduan()
    {
        $builder = $this->db->table('data_panduan');
        $builder->orderBy('id', 'DESC');
        return $builder->get()->getResultArray();
    }

    function addPanduan($data)
    {
        $this->db->table('data_panduan')->insert($data);
    }

    function getPanduanById($id)
    {
        return $this->db->table('data_panduan')
            ->where('id', $id)
            ->get()
            ->getRowArray();
    }

    function deletePanduan($id)
    {
        $this->db->table('data_panduan')
            ->where('id', $id)
            ->delete();
    }

    function getNomorAgenda($kategori)
    {
        $data =  $this->db->table('data_surat a')
            ->select('max(a.nomor_agenda) as nomor_agenda')
            ->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT')
            ->where('year(a.create_date)', date('Y'))
            ->where('b.kode', $kategori)
            ->get()
            ->getRowArray();

        if ($kategori == '') {
            return "Kategori belum dipilih";
        } else if ($data['nomor_agenda'] == null) {
            return 1;
        } else {
            return $data['nomor_agenda'] + 1;
        }
    }

    function getNomorAgendaSek($kategori)
    {
        $data =  $this->db->table('data_surat a')
            ->select('max(a.nomor_agenda_sek) as nomor_agenda_sek')
            ->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT')
            ->where('year(a.create_date)', date('Y'))
            ->where('b.kode', $kategori)
            ->get()
            ->getRowArray();

        if ($kategori == '') {
            return "Kategori belum dipilih";
        } else if ($data['nomor_agenda_sek'] == null) {
            return 1;
        } else {
            return $data['nomor_agenda_sek'] + 1;
        }
    }

    function getNomorAgendaEdit($kode, $id, $nomoragenda)
    {
        $id = decrypt($id);

        $data =  $this->db->table('data_surat a')
            ->select('max(a.nomor_agenda_sek) as nomor_agenda')
            ->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT')
            ->where('year(a.create_date)', date('Y'))
            ->where('b.kode', $kode)
            ->get()
            ->getRowArray();

        $getDetailSurat = $this->getKodeSuratById($id);

        if ($kode != $getDetailSurat['kode']) {
            if ($data['nomor_agenda'] == null) {
                return 1;
            } else {
                return $data['nomor_agenda'] + 1;
            }
        } else {
            return $nomoragenda;
        }
    }

    private function getKodeSuratById($id)
    {
        $data =  $this->db->table('data_surat a')
            ->select('b.kode, a.nomor_agenda_sek, year(a.create_date) as tahun')
            ->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT')
            ->where('a.id', $id)
            ->get()
            ->getRowArray();
        return $data;
    }

    function getNomorAgendaByKode($id, $nomor)
    {
        $cek = $this->getKodeSuratById($id);

        $data =  $this->db->table('data_surat a')
            ->select('count(*) as jumlah')
            ->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT')
            ->where('year(a.create_date)', $cek['tahun'])
            ->where('b.kode', $cek['kode'])
            ->where('a.nomor_agenda', $nomor)
            ->where('a.id !=', $id)
            ->get()
            ->getRowArray();

        return $data;
    }


    ///NOTE
    // public function updateSurat($data)
    // {
    //     return $this->update($data['id'], [
    //         'diambiloleh' => $data['diambiloleh'],
    //         'tanggalambil' => $data['tanggalambil'],
    //         'foto_pengambil' => $data['foto_pengambil'],
    //         'verif' => $data['verif'],
    //         'updated_by' => $data['updated_by']
    //     ]);
    // }



    //NOTE Menambahkan data pengambil baru ke tabel data_surat_pengambil

    public function addPengambilSurat($data)
    {
        return $this->db->table('data_surat_pengambil')->insert($data);
    }

    //NOTE Mengambil semua riwayat pengambil untuk satu surat

    public function getListPengambilSurat($id_surat)
    {
        return $this->db->table('data_surat_pengambil')
            ->where('id_surat', $id_surat)
            ->orderBy('tanggal_ambil', 'ASC') // Tampilkan yang terbaru dulu
            ->get()
            ->getResultArray();
    }

    //NOTE Fungsi detailSurat perlu dimodifikasi untuk menyertakan list pengambil
    function detailSurat($id_surat_encrypted) // $id disini adalah id surat yang terenkripsi
    {
        $id_surat_decrypted = decrypt($id_surat_encrypted);
        $surat = $this->db->table('view_data_surat') // Asumsi view_data_surat sudah ada dan benar
            ->select('*')
            ->where('id', $id_surat_decrypted)
            // ->orderBy('id', 'desc') // Biasanya detail hanya satu, jadi order by id tidak terlalu krusial
            ->get()
            ->getRowArray();

        if ($surat) {
            // Ambil daftar pengambil untuk surat ini
            $surat['list_pengambil'] = $this->getListPengambilSurat($id_surat_decrypted);
        }
        return $surat;
    }
    /**
     * Mengambil detail satu entri pengambil berdasarkan ID-nya
     */
    public function getDetailPengambilSurat($id_pengambil)
    {
        return $this->db->table('data_surat_pengambil')
            ->where('id', $id_pengambil)
            ->get()
            ->getRowArray();
    }

    /**
     * Menghapus data pengambil berdasarkan ID-nya
     */
    public function deletePengambilSurat($id_pengambil)
    {
        return $this->db->table('data_surat_pengambil')
            ->where('id', $id_pengambil)
            ->delete();
    }

    public function isNomorAgendaExists($nomor_agenda, $kategori, $exclude_id, $kode)
    {
        $getKode = $this->getKode($kategori);
        $builder = $this->db->table('data_surat a');
        $builder->join('data_surat_kategori b', 'b.id=a.kategori', 'LEFT');
        $builder->where('a.nomor_agenda_sek', $nomor_agenda);
        $builder->where('b.kode', $getKode['kode']);
        $builder->where('year(a.create_date)', date('Y'));
        $builder->where('a.id !=', $exclude_id);
        return $builder->countAllResults() > 0;
    }

    private function getKode($id)
    {
        return $this->db->table('data_surat_kategori')
            ->where('id', $id)
            ->get()
            ->getRowArray();
    }

    function getSedian()
    {
        return $this->db->table('sedian')->where('status', 1)->get()->getResultArray();
    }

    function getKodeKategori()
    {
        return $this->db->table('data_surat_kategori')->groupBy('kode')->get()->getResultArray();
    }

    function getLaporan($kategori, $tahun, $bulan)
    {
        $builder = $this->db->table('view_rekap_surat_by_th_bln_kd');
        if ($kategori != null) {
            $builder->where('kode', $kategori);
        }
        if ($tahun != null) {
            $builder->where('tahun', $tahun);
        }
        if ($bulan != null) {
            $builder->where('bulan', $bulan);
        }
        $builder->orderBy('tahun', 'DESC');
        $builder->orderBy('bulan', 'DESC');
        return $builder->get()->getResultArray();
    }
}
