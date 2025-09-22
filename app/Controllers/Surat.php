<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\SuratModel;
use App\Models\ConfigModel;

class Surat extends ResourceController
{
    use ResponseTrait;

    function kategori()
    {
        $model = new SuratModel();
        $data = $model->orderBy('id', 'DESC')->kategori();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function opd()
    {
        $model = new SuratModel();
        $data = $model->opd();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function sifat()
    {
        $model = new SuratModel();
        $data = $model->orderBy('id', 'ASC')->sifat();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function klasifikasi()
    {
        $model = new SuratModel();
        $data = $model->orderBy('kode', 'ASC')->klasifikasi();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function tahun()
    {
        $model = new SuratModel();
        $data = $model->select('year(create_date) as tahun')->groupBy('year(create_date)')->findAll();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function bulan()
    {
        $bulan = [
            'status' => 200,
            'notif' => 'Success',
            'data' => [
                array('id' => '1', 'bulan' => 'Januari'),
                array('id' => '2', 'bulan' => 'Februari'),
                array('id' => '3', 'bulan' => 'Maret'),
                array('id' => '4', 'bulan' => 'April'),
                array('id' => '5', 'bulan' => 'Mei'),
                array('id' => '6', 'bulan' => 'Juni'),
                array('id' => '7', 'bulan' => 'Juli'),
                array('id' => '8', 'bulan' => 'Agustus'),
                array('id' => '9', 'bulan' => 'September'),
                array('id' => '10', 'bulan' => 'Oktober'),
                array('id' => '11', 'bulan' => 'November'),
                array('id' => '12', 'bulan' => 'Desember'),
            ]
        ];
        return $this->respond($bulan);
    }

    function cekData($nomor, $tanggal, $instansi, $klasifikasi)
    {
        $model = new SuratModel();
        $data = $model->where("nomor='$nomor' and tanggal='$tanggal' and instansi='$instansi' and klasifikasi='$klasifikasi'")->first();
        return $data;
    }

    function addrekapsurat()
    {
        if (session('level') == '3' || session('level') == '5') {
            $instansi = encrypt($this->request->getPost('opd'));
        } else {
            $instansi = $this->request->getPost('instansi');
        }

        $file = $this->request->getFile('file');
        if (!empty($file->getFilename())) {
            $validator = new ConfigModel();
            $validated = $validator->pdfValidate();
            if ($validated['status'] == 'Valid') {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = decrypt($instansi) . '_' . $file->getRandomName();
                    $file->move(ROOTPATH . 'public/uploads/surat/', $newName);

                    $model = new SuratModel();
                    $data = [
                        'kategori' => $this->request->getPost('kategori'),
                        'tanggal' => $this->request->getPost('tanggal'),
                        'nomor' => $this->request->getPost('nomor'),
                        'hal' => $this->request->getPost('perihal'),
                        'naikke' => $this->request->getPost('naikke'),
                        'verif' => 5,
                        'file' => $newName,
                        'nomor_agenda_sek' => $this->request->getPost('nomoragenda'),
                        'nomor_agenda_sek_date' => !empty($this->request->getPost('nomoragenda')) ? date('Y-m-d H:i:s') : null,
                        'instansi' => decrypt($instansi),
                        'namaopdluar' => $this->request->getPost('nmopd'),
                        'create_by' => decrypt($this->request->getPost('uid')),
                    ];
                    $model->insert($data);
                    $id = $model->insertID();
                    $message = array(
                        'status' => 200,
                        'notif' => 'Success',
                        'id' => encrypt($id)
                    );
                } else {
                    $message = array(
                        'status' => 201,
                        'notif' => 'Upload Failed 1'
                    );
                }
            } else {
                $message = array(
                    'status' => 201,
                    'notif' => $validated['status']
                );
            }
        } else {
            $model = new SuratModel();
            $data = [
                'kategori' => $this->request->getPost('kategori'),
                'tanggal' => $this->request->getPost('tanggal'),
                'nomor' => $this->request->getPost('nomor'),
                'hal' => $this->request->getPost('perihal'),
                'naikke' => $this->request->getPost('naikke'),
                'verif' => 5,
                'nomor_agenda' => $this->request->getPost('nomoragenda'),
                'nomor_agenda_date' => !empty($this->request->getPost('nomoragenda')) ? date('Y-m-d H:i:s') : null,
                'instansi' => decrypt($instansi),
                'namaopdluar' => $this->request->getPost('nmopd'),
                'create_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->insert($data);
            $id = $model->insertID();
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => encrypt($id)
            );
        }

        // $log = new VisitorModel();
        // $log->addUserLog($id);

        return $this->respond($message);
    }

    function editrekapsurat()
    {
        try {
            if (session('level') == '3' || session('level') == '5') {
                $instansi = encrypt($this->request->getPost('opd'));
            } else {
                $instansi = $this->request->getPost('instansi');
            }

            // Validasi nomor agenda
            $model = new SuratModel();
            $nomor_agenda = $this->request->getPost('nomoragenda');
            $kategori = $this->request->getPost('kategori');
            $kode = $this->request->getPost('kodeupd');
            $id = decrypt($this->request->getPost('id'));

            // Validasi ID
            if (empty($id)) {
                return $this->respond([
                    'status' => 400,
                    'notif' => 'ID surat tidak valid'
                ]);
            }

            // Cek apakah data surat ada
            $getfile = $model->where('id', $id)->first();
            if (!$getfile) {
                return $this->respond([
                    'status' => 404,
                    'notif' => 'Data surat tidak ditemukan'
                ]);
            }

            // Cek apakah nomor agenda berubah
            $nomor_agenda_changed = ($getfile['nomor_agenda_sek'] !== $nomor_agenda);



            if (!empty($nomor_agenda) || $nomor_agenda != 0) {
                if ($model->isNomorAgendaExists($nomor_agenda, $kategori, $id, $kode)) {
                    return $this->respond([
                        'status' => 400,
                        'notif' => 'Nomor agenda sudah digunakan untuk kategori ini pada tahun ' . date('Y')
                    ]);
                }
            }

            if ($this->request->getPost('opd') == '459') {
                $nmopd = $this->request->getPost('nmopd');
            } else {
                $nmopd = '';
            }

            $file = $this->request->getFile('file');
            $data = [
                'kategori' => $this->request->getPost('kategori'),
                'tanggal' => $this->request->getPost('tanggal'),
                'nomor' => $this->request->getPost('nomor'),
                'hal' => $this->request->getPost('perihal'),
                'naikke' => $this->request->getPost('naikke'),
                'nomor_agenda_sek' => $nomor_agenda,
                'instansi' => decrypt($instansi),
                'namaopdluar' => $nmopd,
                'update_by' => decrypt($this->request->getPost('uid')),
                'update_date' => date('Y-m-d H:i:s'),
            ];

            // Hanya update nomor_agenda_date jika nomor agenda berubah
            if ($nomor_agenda_changed) {
                $data['nomor_agenda_sek_date'] = !empty($nomor_agenda) ? date('Y-m-d H:i:s') : null;
            }

            if (!empty($file->getFilename())) {
                $validator = new ConfigModel();
                $validated = $validator->pdfValidate();
                if ($validated['status'] == 'Valid') {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = decrypt($instansi) . '_' . $file->getRandomName();
                        $file->move(ROOTPATH . 'public/uploads/surat/', $newName);
                        $data['file'] = $newName;

                        if ($getfile['file'] != '' && file_exists(ROOTPATH . 'public/uploads/surat/' . $getfile['file'])) {
                            unlink(ROOTPATH . 'public/uploads/surat/' . $getfile['file']);
                        }
                    } else {
                        return $this->respond([
                            'status' => 201,
                            'notif' => 'Upload Failed'
                        ]);
                    }
                } else {
                    return $this->respond([
                        'status' => 201,
                        'notif' => $validated['status']
                    ]);
                }
            }

            // Pastikan update hanya pada record yang spesifik
            $updated = $model->update($id, $data);

            if ($updated) {
                return $this->respond([
                    'status' => 200,
                    'notif' => 'Success',
                    'id' => $this->request->getPost('id')
                ]);
            } else {
                return $this->respond([
                    'status' => 500,
                    'notif' => 'Gagal mengupdate data'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', '[editrekapsurat] Error: ' . $e->getMessage());
            return $this->respond([
                'status' => 500,
                'notif' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    function tolak()
    {

        if (session('level') != 4) {
            return redirect()->to(base_url('/admin'));
        }

        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 0,
            'keterangan' => $this->request->getPost('keterangan'),
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();
        if ($id) {
            $data_verif = [
                'verif' => 0,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->updateVerifSurat(decrypt($this->request->getPost('id')), $data_verif);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }
        return $this->respond($message);
    }

    function verif()
    {
        if (session('level') != 4) {
            return redirect()->to(base_url('/admin'));
        }

        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 1,
            'keterangan' => $this->request->getPost('keterangan'),
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();
        if ($id) {
            $data_verif = [
                'verif' => 1,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->updateVerifSurat(decrypt($this->request->getPost('id')), $data_verif);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }
        return $this->respond($message);
    }

    function koreksi()
    {
        if (session('level') != 4) {
            return redirect()->to(base_url('/admin'));
        }

        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 4,
            'keterangan' => $this->request->getPost('keterangan'),
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();
        if ($id) {
            $data_verif = [
                'verif' => 4,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->updateVerifSurat(decrypt($this->request->getPost('id')), $data_verif);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }
        return $this->respond($message);
    }

    function disposisi()
    {
        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 2,
            'keterangan' => "Sudah diDisposisi",
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();
        if ($id) {
            if ($this->request->getPost('dispoid') == 1) {
                $data = [
                    'verif' => 2,
                    'verif_date' => date('Y-m-d H:i:s'),
                    'verif_by' => decrypt($this->request->getPost('uid')),
                    'disposisi_sek' => $this->request->getPost('disposisi'),
                    'tanggaldispo_sek' => date('Y-m-d H:i:s'),
                    'disposisike_sek' => implode(' | ', $this->request->getPost('opd')),
                ];
            } else {
                $data = [
                    'verif' => 2,
                    'verif_date' => date('Y-m-d H:i:s'),
                    'verif_by' => decrypt($this->request->getPost('uid')),
                    'disposisi' => $this->request->getPost('disposisi'),
                    'tanggaldispo' => date('Y-m-d H:i:s'),
                    'disposisike' => implode(' | ', $this->request->getPost('opd')),
                ];
            }

            $model->update(decrypt($this->request->getPost('id')), $data);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }
        return $this->respond($message);
    }

    function naiktubupati()
    {
        if (session('level') != 5) {
            return redirect()->to(base_url('/admin'));
        }
        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 6,
            'keterangan' => "Naik ke TU Bupati",
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();
        if ($id) {
            $data = [
                'verif' => 6,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->update(decrypt($this->request->getPost('id')), $data);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }

        return $this->respond($message);
    }

    function naiktabupati()
    {
        if (session('level') != 3) {
            return redirect()->to(base_url('/admin'));
        }

        $model = new SuratModel();
        $data = [
            'id_surat' => decrypt($this->request->getPost('id')),
            'verif' => 0,
            'keterangan' => "Naik ke TA Bupati",
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->verifSurat($data);
        $id = $model->insertID();

        $nomor_agenda_date = null;
        $nomor_agenda = null;
        if ($this->request->getPost('nomoragenda') != '') {
            $nomor_agenda = $this->request->getPost('nomoragenda');
            $nomor_agenda_date = date('Y-m-d H:i:s');
        }
        if ($id) {
            $data = [
                'nomor_agenda' => $nomor_agenda,
                'nomor_agenda_date' => $nomor_agenda_date,
                'verif' => 0,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by' => decrypt($this->request->getPost('uid')),
            ];
            $model->update(decrypt($this->request->getPost('id')), $data);
            $message = array(
                'status' => 200,
                'notif' => 'Success',
                'id' => $this->request->getPost('id')
            );
        } else {
            $message = array(
                'status' => 201,
                'notif' => 'Gagal'
            );
        }

        return $this->respond($message);
    }

    function editnoagenda()
    {
        if (session('level') != 3) {
            return redirect()->to(base_url('/admin'));
        }

        $model = new SuratModel();
        $cek = $model->getNomorAgendaByKode(
            decrypt($this->request->getPost('id')),
            $this->request->getPost('noagenda')
        );
        if ($cek['jumlah'] >= 1) {
            return $this->respond([
                'status' => 400,
                'notif' => 'Nomor agenda sudah digunakan untuk kategori ini.' . $cek['jumlah']
            ]);
        }
        $data = [
            'nomor_agenda' => $this->request->getPost('noagenda'),
            'nomor_agenda_date' => date('Y-m-d H:i:s'),
        ];
        $model->update(decrypt($this->request->getPost('id')), $data);
        $message = array(
            'status' => 200,
            'notif' => 'Success' . $cek['jumlah'],
            'id' => $this->request->getPost('id')
        );
        return $this->respond($message);
    }

    public function hapus_pengambil()
    {
        $model = new SuratModel();
        $id_pengambil_encrypted = $this->request->getPost('id_pengambil'); // ID dari tabel data_surat_pengambil (encrypted)

        if (!$id_pengambil_encrypted) {
            return $this->respond(['status' => 400, 'notif' => 'ID Pengambil tidak valid.'], 400);
        }

        $id_pengambil_decrypted = decrypt($id_pengambil_encrypted);

        // Ambil detail pengambil untuk mendapatkan nama file foto
        $pengambil_detail = $model->getDetailPengambilSurat($id_pengambil_decrypted);

        if (!$pengambil_detail) {
            return $this->respond(['status' => 404, 'notif' => 'Data pengambil tidak ditemukan.'], 404);
        }

        // Hapus entri dari database
        if ($model->deletePengambilSurat($id_pengambil_decrypted)) {
            // Jika berhasil hapus dari DB, hapus file fotonya
            if (!empty($pengambil_detail['foto_pengambil'])) {
                $filePath = FCPATH . 'public/uploads/pengambil/' . $pengambil_detail['foto_pengambil'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Cek apakah masih ada pengambil lain untuk surat ini
            $sisa_pengambil = $model->getListPengambilSurat($pengambil_detail['id_surat']);
            if (empty($sisa_pengambil)) {
                // Jika tidak ada pengambil lagi, mungkin reset status verif surat ke sebelumnya? (Opsional)
                // Misalnya, jika sebelumnya verif = 1 (Sudah di Asman / Turun)
                // $data_update_surat = [
                //     'verif'      => 1, // Atau status default sebelum 'selesai'
                //     // 'verif_date' => null, // atau biarkan tanggal verif terakhir
                //     // 'verif_by'   => null,
                // ];
                // $model->updateVerifSurat($pengambil_detail['id_surat'], $data_update_surat);
                // Logika ini perlu dipikirkan matang-matang sesuai alur bisnis Anda.
                // Untuk saat ini, kita hanya akan membiarkan status verif=3.
            }


            return $this->respond(['status' => 200, 'notif' => 'Data pengambil berhasil dihapus.']);
        } else {
            return $this->respond(['status' => 500, 'notif' => 'Gagal menghapus data pengambil dari database.'], 500);
        }
    }
    ///NOTE
    public function selesai()
    {
        // Debug session level
        log_message('debug', 'Selesai method called. Session level: ' . session('level'));

        if (session('level') != 3 && session('level') != 5) {
            log_message('debug', 'Access denied. Redirecting to admin. Session level: ' . session('level'));
            return redirect()->to(base_url('/admin'));
        }
        $model = new SuratModel();
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'pengambil' => 'required|min_length[3]',
            'id' => 'required', // ID Surat (encrypted)
            'uid' => 'required', // User ID (encrypted)
            'webcam_image' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => 400,
                'notif' => $validation->getErrors()
            ]);
        }

        // Debug received data
        log_message('debug', 'Received data: ' . json_encode([
            'pengambil' => $this->request->getPost('pengambil'),
            'id' => $this->request->getPost('id'),
            'uid' => $this->request->getPost('uid'),
            'webcam_image_length' => strlen($this->request->getPost('webcam_image'))
        ]));

        $id_surat_decrypted = decrypt($this->request->getPost('id'));
        $uid_decrypted = decrypt($this->request->getPost('uid'));
        $pengambil_nama = $this->request->getPost('pengambil');
        $webcamImage = $this->request->getPost('webcam_image');
        $fileName = null;

        // Proses gambar dari base64
        if (preg_match('/^data:image\/(\w+);base64,/', $webcamImage, $type)) {
            $imageData = substr($webcamImage, strpos($webcamImage, ',') + 1);
            $imageType = strtolower($type[1]); // jpg, png, dll
            if (!in_array($imageType, ['jpg', 'jpeg', 'png'])) {
                return $this->response->setJSON([
                    'status' => 400,
                    'notif' => 'Format gambar tidak valid. Gunakan JPG atau PNG.'
                ]);
            }

            $imageData = base64_decode($imageData);
            if ($imageData === false) {
                return $this->response->setJSON([
                    'status' => 400,
                    'notif' => 'Gagal mendekode gambar.'
                ]);
            }

            // Simpan gambar ke folder
            $uploadPath = FCPATH . 'public/uploads/pengambil/'; // Pastikan FCPATH benar
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $fileName = 'pengambil_surat_' . $id_surat_decrypted . '_' . time() . '.' . $imageType;
            $filePath = $uploadPath . $fileName;

            if (!file_put_contents($filePath, $imageData)) {
                return $this->response->setJSON([
                    'status' => 500,
                    'notif' => 'Gagal menyimpan file gambar.'
                ]);
            }
        } else {
            return $this->response->setJSON([
                'status' => 400,
                'notif' => 'Data gambar tidak valid.'
            ]);
        }

        // Data untuk tabel data_surat_pengambil
        $data_pengambil_baru = [
            'id_surat'       => $id_surat_decrypted,
            'nama_pengambil' => $pengambil_nama,
            'tanggal_ambil'  => date('Y-m-d H:i:s'),
            'foto_pengambil' => $fileName, // Nama file yang disimpan
            'create_by'      => $uid_decrypted,
        ];

        $inserted_pengambil_id = $model->addPengambilSurat($data_pengambil_baru);

        if ($inserted_pengambil_id) {
            // Update status verifikasi di tabel data_surat dan log di data_surat_verif
            // Log ke data_surat_verif
            $data_log_verif = [
                'id_surat'   => $id_surat_decrypted,
                'verif'      => 3, // Status "Selesai"
                'keterangan' => "Surat diambil oleh " . $pengambil_nama,
                'create_by'  => $uid_decrypted,
            ];
            $model->verifSurat($data_log_verif); // Pastikan fungsi ini insert ke data_surat_verif

            // Update tabel data_surat utama
            $data_update_surat = [
                'verif'      => 3,
                'verif_date' => date('Y-m-d H:i:s'),
                'verif_by'   => $uid_decrypted,
                // Jika Anda masih ingin menyimpan pengambil TERAKHIR di tabel data_surat:
                // 'diambiloleh' => $pengambil_nama,
                // 'tanggalambil' => date('Y-m-d H:i:s'),
                // 'foto_pengambil' => $fileName, // Ini akan menyebabkan foto lama terhapus jika ada di field ini
            ];
            $model->updateVerifSurat($id_surat_decrypted, $data_update_surat); // Pastikan fungsi ini update ke data_surat

            $message = [
                'status' => 200,
                'notif'  => 'Success, data pengambil telah disimpan.',
                'id'     => $this->request->getPost('id') // ID Surat (encrypted) untuk redirect
            ];
        } else {
            // Hapus file foto jika gagal simpan ke DB
            if ($fileName && file_exists($filePath)) {
                unlink($filePath);
            }
            $message = [
                'status' => 500, // Internal server error
                'notif'  => 'Gagal menyimpan data pengambil ke database.'
            ];
        }

        // Debug response
        log_message('debug', 'Sending response: ' . json_encode($message));

        return $this->respond($message);
    }

    public function delete_surat()
    {
        if (session('level') != 5) {
            return redirect()->to(base_url('/admin'));
        }

        $id = $this->request->getPost('id');
        $model = new SuratModel();
        $data = $model->detailSurat($id);
        if ($data) {
            $model->delete(decrypt($id));
            if ($data['file'] != '' && file_exists(ROOTPATH . 'public/uploads/surat/' . $data['file'])) {
                unlink(ROOTPATH . 'public/uploads/surat/' . $data['file']);
            }
            if ($data['kode'] != '') {
                $kode = $data['kode'];
            } else {
                $kode = 'SEMUA';
            }
            $message = ['status' => 200, 'notif' => 'Success', 'id' => $kode];
        } else {
            $message = ['status' => 404, 'notif' => 'Delete failed'];
        }
        return $this->respond($message);
    }

    function grafikHari()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratHari();
        return $this->respond($data);
    }

    function grafikHariInstansiDashboard()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratHariInstansi(encrypt(session('instansi')));
        return $this->respond($data);
    }

    function grafikHariInstansi()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = date('Y');
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = date('m');
        }
        $model = new SuratModel();
        $data = $model->rekapSuratHariInstansiAdminKab(encrypt(session('instansi')), $tahun, $bulan);
        $array = [
            'jumlah_tanggal' => Jumlah_Hari($bulan, $tahun, 'String'),
            'data' => $data
        ];
        return $this->respond($array);
    }

    function grafikHariInstansiAll()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = date('Y');
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = date('m');
        }
        $model = new SuratModel();
        $data = $model->rekapSuratHariInstansiAdminKabAll($tahun, $bulan);
        $array = [
            'jumlah_tanggal' => Jumlah_Hari($bulan, $tahun, 'String'),
            'data' => $data
        ];
        return $this->respond($array);
    }

    function grafikHariInstansiAdminKab($id = null)
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = date('Y');
        }

        if (@@$this->request->getGet('bulan')) {
            $bulan = $this->request->getGet('bulan');
        } else {
            $bulan = date('m');
        }

        $model = new SuratModel();
        $data = $model->rekapSuratHariInstansiAdminKab($id, $tahun, $bulan);
        $array = [
            'jumlah_tanggal' => Jumlah_Hari($bulan, $tahun, 'String'),
            'data' => $data
        ];

        return $this->respond($array);
    }

    function grafikBulan()
    {
        if (@@$this->request->getGet('tahun')) {
            $tahun = $this->request->getGet('tahun');
        } else {
            $tahun = null;
        }

        if (@@$this->request->getGet('jenis')) {
            $jenis = $this->request->getGet('jenis');
        } else {
            $jenis = null;
        }
        $model = new SuratModel();
        $data = $model->rekapSuratBulan($jenis, $tahun);
        return $this->respond($data);
    }

    function grafikBulanInstansi()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratBulanInstansi(encrypt(session('instansi')));
        return $this->respond($data);
    }

    function grafikTotal()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratTotal();
        return $this->respond($data);
    }

    function grafikTotalInstansi()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratTotalInstansi(encrypt(session('instansi')));
        return $this->respond($data);
    }

    function grafikVerif()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratVerif();
        return $this->respond($data);
    }

    function grafikVerifInstansi()
    {
        $model = new SuratModel();
        $data = $model->rekapSuratVerifInstansi(encrypt(session('instansi')));
        return $this->respond($data);
    }

    function resetPassword($id = null)
    {
        $model = new SuratModel();
        $data = ['password' =>  password_hash(12345678, PASSWORD_DEFAULT)];
        $model->rstPassUser($data, decrypt($id));
        $message = array(
            'status' => 200,
            'notif' => 'Success',
            'url' => base_url('view-admin-data-user')
        );
        return $this->respond($message);
    }

    function addPanduan()
    {

        $model = new SuratModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'file' => $this->request->getPost('video'),
            'create_by' => decrypt($this->request->getPost('uid')),
        ];
        $model->addPanduan($data);
        $id = $model->insertID();
        $message = array(
            'status' => 200,
            'notif' => 'Success',
            'url' => base_url('view-admin-data-panduan')
        );

        return $this->respond($message);
    }

    public function delete_panduan()
    {
        $id = decrypt($this->request->getPost('id'));

        $model = new SuratModel();
        $data = $model->getPanduanById($id);
        if ($data) {
            $model->deletePanduan($id);
            if (file_exists(ROOTPATH . 'public/uploads/panduan/' . $data['file'])) {
                unlink(ROOTPATH . 'public/uploads/panduan/' . $data['file']);
            }
            $message = ['status' => 200, 'notif' => 'Success', 'url' => base_url('view-admin-data-panduan')];
        } else {
            $message = ['status' => 404, 'notif' => 'Delete failed'];
        }

        return $this->respond($message);
    }

    function nomoragenda()
    {
        $model = new SuratModel();
        $data = $model->getNomorAgenda($this->request->getPost('kategori'));
        return $this->respond($data);
    }

    function nomoragendasek()
    {
        $model = new SuratModel();
        $data = $model->getNomorAgendaSek($this->request->getPost('kategori'));
        return $this->respond($data);
    }

    function nomoragendaEdit()
    {
        $model = new SuratModel();
        $data = $model->getNomorAgendaEdit(
            $this->request->getPost('kategori'),
            $this->request->getPost('id'),
            $this->request->getPost('nomoragenda')
        );
        return $this->respond($data);
    }

    function sedian()
    {
        $model = new SuratModel();
        $data = $model->getSedian();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }

    function tes()
    {
        $model = new SuratModel();
        $data = $model->view_tes();
        if ($data) {
            $message = array('status' => 200, 'notif' => "Success", 'data' => $data);
        } else {
            $message = array('status' => 404, 'data' => "Not found");
        }
        return $this->respond($message);
    }
}
