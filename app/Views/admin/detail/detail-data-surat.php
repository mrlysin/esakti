<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?= base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />

</head>

<?= $this->include('layout/backend/body') ?>

<!-- Begin page -->
<div id="layout-wrapper">

    <?= $this->include('layout/backend/menu') ?>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <?= $page_title ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div id="notif"></div>
                                <div class="invoice-title">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="mdi mdi-home-city-outline" style="font-size: 1.5rem;"></i>
                                                    <span class="logo-txt ms-2">
                                                        <?php echo $detail_surat['instansi']; ?>
                                                        <?php if (!empty($detail_surat['namaopdluar'])) {
                                                            echo " :: " . $detail_surat['namaopdluar'];
                                                        } ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <button type="button" class="btn 
                                                    <?= $detail_surat['verif'] == 0
                                                        ? 'btn-info'
                                                        : ($detail_surat['verif'] == 1
                                                            ? 'btn-primary'
                                                            : ($detail_surat['verif'] == 2
                                                                ? 'btn-light'
                                                                : ($detail_surat['verif'] == 3
                                                                    ? 'btn-success'
                                                                    : ($detail_surat['verif'] == 4
                                                                        ? 'btn-warning'
                                                                        : ($detail_surat['verif'] == 5
                                                                            ? 'btn-secondary'
                                                                            : ($detail_surat['verif'] == 6
                                                                                ? 'btn-light'
                                                                                : 'btn-danger'))))))
                                                    ?>  waves-effect btn-label waves-light">
                                                    <i class="
                                                        <?= $detail_surat['verif'] == 0
                                                            ? 'mdi mdi-send'
                                                            : ($detail_surat['verif'] == 1
                                                                ? 'mdi mdi-account-check'
                                                                : ($detail_surat['verif'] == 2
                                                                    ? 'mdi mdi-folder-open'
                                                                    : ($detail_surat['verif'] == 3
                                                                        ? 'mdi mdi-checkbox-marked-circle-outline'
                                                                        : ($detail_surat['verif'] == 4
                                                                            ? 'mdi mdi-pencil'
                                                                            : ($detail_surat['verif'] == 5
                                                                                ? 'mdi mdi-upload'
                                                                                : ($detail_surat['verif'] == 6
                                                                                    ? 'mdi mdi-upload-multiple'
                                                                                    : 'mdi mdi-alert'))))))
                                                        ?> label-icon"></i>
                                                    <?= $detail_surat['verif'] == 0
                                                        ? "Sudah Dikirim Ke TA"
                                                        : ($detail_surat['verif'] == 1
                                                            ? "Sudah di Asman / Turun"
                                                            : ($detail_surat['verif'] == 3
                                                                ? "Selesai, Surat sudah diambil"
                                                                : ($detail_surat['verif'] == 2
                                                                    ? "Sudah di Disposisi"
                                                                    : ($detail_surat['verif'] == 4
                                                                        ? "Sedang Dikoreksi"
                                                                        : ($detail_surat['verif'] == 5
                                                                            ? "Di TU Sekda"
                                                                            : ($detail_surat['verif'] == 6
                                                                                ? "Di TU Bupati"
                                                                                : "-"))))))
                                                    ?>
                                                </button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <p class="mb-1">Perihal : <?php echo $detail_surat['hal']; ?></p>
                                            <p class="mb-1">
                                                <i class="mdi mdi-align-vertical-distribute align-middle me-1"></i>

                                                <?php
                                                if (session('level') == 5) {
                                                    if (!empty($detail_surat['nomor_agenda_sek_date'])) {
                                                        echo $detail_surat['nomor_agenda_sek'] .
                                                            ' <small class="text-muted"> (' . date('d-m-Y', strtotime($detail_surat['nomor_agenda_sek_date'])) . ')</small>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                } else {
                                                    if (!empty($detail_surat['nomor_agenda_date'])) {
                                                        echo $detail_surat['nomor_agenda'] .
                                                            ' <small class="text-muted"> (' . date('d-m-Y', strtotime($detail_surat['nomor_agenda_date'])) . ')</small>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                }

                                                ?>
                                            </p>
                                            <p class="mb-1"><i class="mdi mdi-file-document align-middle me-1"></i> <?php echo $detail_surat['kategori']; ?></p>
                                            <p class="mb-1"><i class="mdi mdi-clock-time-eight-outline align-middle me-1"></i> <?php echo HrTglWkt_Indo($detail_surat['create_date']); ?></p>
                                            <p>
                                                <i class="mdi mdi-file-pdf-box align-middle me-1"></i>
                                                <?php echo "";
                                                if ($detail_surat['file'] == '') {
                                                    echo "File not found";
                                                } else {
                                                    echo '<a href="' . base_url('public/uploads/surat/' . $detail_surat['file']) . '" target="_blank" class="text-primary">Lihat file</a>';
                                                } ?>
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <h4 class="float-end font-size-16"><?php echo $detail_surat['nomor']; ?></h4> <br />
                                                <h4 class="float-end font-size-14">Naik ke <?= $detail_surat['naikke'] ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div>
                                            <h5 class="font-size-15">Tanggal Surat</h5>
                                            <p class="mb-1">
                                                <?php if ($detail_surat['tanggal_surat'] == '0000-00-00') {
                                                    echo "-";
                                                } else {
                                                    echo HrTgl_Indo($detail_surat['tanggal_surat']);
                                                }  ?>
                                            </p>
                                        </div>
                                        <div class="mt-4">
                                            <div>
                                                <h5 class="font-size-15">Disposisi Bupati</h5>
                                                <p>
                                                    <?= $detail_surat['disposisi'] ?: 'Belum atau tidak ada disposisi'; ?>
                                                </p>
                                                <h5 class="font-size-15">Disposisi Bupati Kepada</h5>
                                                <p>
                                                    <?= $detail_surat['disposisike'] ?: '-'; ?> <br />
                                                    <small class="text-muted"> Pada : <?= (!empty($detail_surat['tanggaldispo']) && $detail_surat['tanggaldispo'] != '0000-00-00 00:00:00' ? HrTglWkt_Indo($detail_surat['tanggaldispo']) : '-'); ?></small>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div>
                                            <h5 class="font-size-15">Disposisi SEKDA</h5>
                                            <p>
                                                <?= $detail_surat['disposisi_sek'] ?: 'Belum atau tidak ada disposisi'; ?>
                                            </p>
                                            <h5 class="font-size-15">Disposisi SEKDA Kepada</h5>
                                            <p>
                                                <?= $detail_surat['disposisike_sek'] ?: '-'; ?> <br />
                                                <small class="text-muted"> Pada : <?= (!empty($detail_surat['tanggaldispo_sek']) && $detail_surat['tanggaldispo_sek'] != '0000-00-00 00:00:00' ? HrTglWkt_Indo($detail_surat['tanggaldispo_sek']) : '-'); ?></small>
                                            </p>
                                        </div>
                                        <!-- MODIFIED SECTION FOR MULTIPLE TAKERS -->

                                        <style>
                                            .riwayat-pengambil-container {
                                                max-height: 200px;
                                                /* Atur tinggi maksimal sesuai kebutuhan */
                                                overflow-y: auto;
                                                /* Tampilkan scrollbar vertikal jika konten meluap */
                                                padding-right: 10px;
                                                /* Opsional: beri sedikit ruang untuk scrollbar agar tidak menutupi konten */
                                                border: 1px solid #eee;
                                                /* Opsional: untuk visualisasi batas */
                                                border-radius: 0.25rem;
                                                /* Opsional */
                                                padding: 10px;
                                                /* Opsional */
                                            }

                                            /* Styling tambahan untuk item jika diperlukan */
                                            .item-pengambil {
                                                background-color: #f9f9f9;
                                                /* Contoh */
                                            }
                                        </style>
                                        <!-- MODIFIED SECTION FOR MULTIPLE TAKERS -->
                                        <div class="mt-4">
                                            <h5 class="font-size-15">Riwayat Pengambilan</h5>

                                            <?php if (!empty($detail_surat['list_pengambil'])): ?>
                                                <div class="riwayat-pengambil-container"> <!-- Pindahkan div ini ke dalam kondisi if -->
                                                    <?php foreach ($detail_surat['list_pengambil'] as $index_pengambil => $pengambil): ?>
                                                        <div class="mb-2 p-2 border rounded item-pengambil">
                                                            <strong>Pengambil Ke-<?= $index_pengambil + 1 ?>:</strong> <?= esc($pengambil['nama_pengambil']) ?><br>
                                                            <small class="text-muted">Pada: <?= (!empty($pengambil['tanggal_ambil']) && $pengambil['tanggal_ambil'] != '0000-00-00 00:00:00' ? HrTglWkt_Indo($pengambil['tanggal_ambil']) : '-'); ?></small>
                                                            <?php if (!empty($pengambil['foto_pengambil'])): ?>
                                                                | <a href="#" data-bs-toggle="modal" data-bs-target="#lihatFotoPengambil_<?= $pengambil['id'] ?>" class="text-primary">Lihat foto</a>
                                                            <?php else: ?>
                                                                | <span class="text-muted">Foto tidak tersedia</span>
                                                            <?php endif; ?>
                                                            | <button type="button" class="btn btn-link text-danger p-0 ms-2 btn-hapus-pengambil"
                                                                data-id-pengambil="<?= encrypt($pengambil['id']) ?>"
                                                                data-nama-pengambil="<?= esc($pengambil['nama_pengambil']) ?>"
                                                                title="Hapus Pengambil Ini">
                                                                <i class="mdi mdi-trash-can-outline"></i> Hapus
                                                            </button>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <p class="mt-2">Belum ada data pengambilan.</p> <!-- Tampilkan ini jika tidak ada data, di luar container -->
                                            <?php endif; ?>
                                        </div>
                                        <!-- END OF MODIFIED SECTION -->

                                    </div>
                                </div>
                                <hr class="my-2">
                                <div>
                                    <div>
                                        <?php if (session('level') == 5) { ?>
                                            <button type="button" id="btnCetakLembar" title="Cetak" class="btn btn-secondary waves-effect mt-4"><i class="mdi mdi-printer me-1"></i> Cetak</button>
                                            <a href="<?php echo base_url('edit-data-surat/' . encrypt($detail_surat['id'])) ?>" title="Edit" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Edit</a>
                                            <?php if ($detail_surat['verif'] == 1 || $detail_surat['verif'] == 2 || $detail_surat['verif'] == 3) {
                                            } else { ?>
                                                <a data-bs-toggle="modal" data-bs-target="#delete" type="button" title="Hapus" class="btn btn-danger waves-effect mt-4"><i class="mdi mdi-trash-can-outline me-1"></i> Delete</a>
                                            <?php } ?>
                                            <?php if ($detail_surat['id_naikke'] == 2) { ?>
                                                <a data-bs-toggle="modal" data-bs-target="#modalNaikKeTuBupati" type="button" title="Naik Ke TU Bupati" class="btn btn-primary waves-effect mt-4"><i class="mdi mdi-upload me-1"></i> Naik Ke TU Bupati</a>
                                            <?php }
                                            if ($detail_surat['id_naikke'] == 1 || strpos($detail_surat['disposisike'], 'Sekda') !== false) { ?>
                                                <a data-bs-toggle="modal" data-dispo="1" data-bs-target="#dispo" type="button" title="Disposisi" class="dispo btn btn-success waves-effect mt-4"><i class="mdi mdi-account me-1"></i> Disposisi</a>
                                                <a data-bs-toggle="modal" data-bs-target="#selesai" type="button" title="Selesai" class="btn btn-info waves-effect mt-4"><i class="mdi mdi-account-arrow-right me-1"></i> Selesai</a>
                                            <?php }
                                        } elseif (session('level') == 3) { ?>
                                            <!-- <a href="<?php echo base_url('edit-data-surat/' . encrypt($detail_surat['id'])) ?>" title="Edit" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Edit</a>
                                            <a data-bs-toggle="modal" data-bs-target="#delete" type="button" title="Hapus" class="btn btn-danger waves-effect mt-4"><i class="mdi mdi-trash-can-outline me-1"></i> Delete</a> -->
                                            <?php if ($detail_surat['verif'] == 5) {
                                            } else { ?>
                                                <a data-bs-toggle="modal" data-bs-target="#modalEditNoAgenda" type="button" title="Edit No Agenda" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Edit No Agenda</a>
                                                <a data-bs-toggle="modal" data-bs-target="#modalNaikKeTABupati" type="button" title="Naik Ke TA" class="btn btn-success waves-effect mt-4"><i class="mdi mdi-upload me-1"></i> Naik Ke TA</a>
                                                <a data-bs-toggle="modal" data-dispo="2" data-bs-target="#dispo" type="button" title="Disposisi" class="dispo btn btn-primary waves-effect mt-4"><i class="mdi mdi-account me-1"></i> Disposisi</a>
                                                <?php if (strpos($detail_surat['disposisike'], 'Sekda') != true) { ?>
                                                    <a data-bs-toggle="modal" data-bs-target="#selesai" type="button" title="Selesai" class="btn btn-info waves-effect mt-4"><i class="mdi mdi-account-arrow-right me-1"></i> Selesai</a>
                                                    <button type="button" id="btnCetakLembar2" title="Cetak" class="btn btn-secondary waves-effect mt-4"><i class="mdi mdi-printer me-1"></i> Cetak</button>
                                            <?php }
                                            }
                                        } elseif (session('level') == 4 && ($detail_surat['verif'] == 0 || $detail_surat['verif'] == 1 || $detail_surat['verif'] == 4)) { ?>
                                            <a data-bs-toggle="modal" data-bs-target="#koreksi" type="button" title="Koreksi" class="btn btn-warning waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Koreksi</a>
                                            <a data-bs-toggle="modal" data-bs-target="#verif" type="button" title="Verif" class="btn btn-success waves-effect mt-4"><i class="mdi mdi-check me-1"></i> Asman / Turun</a>
                                            <a data-bs-toggle="modal" data-bs-target="#tolak" type="button" title="Tolak" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-close-circle me-1"></i> Batal Asman / Turun</a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card -->

                    </div>
                    <!-- end Col -->

                </div>
                <!-- end row -->

            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <!-- MODAL UNTUK SETIAP FOTO PENGAMBIL -->
        <?php if (!empty($detail_surat['list_pengambil'])): ?>
            <?php foreach ($detail_surat['list_pengambil'] as $pengambil): ?>
                <?php if (!empty($pengambil['foto_pengambil'])): ?>
                    <div class="modal fade" id="lihatFotoPengambil_<?= $pengambil['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="modalFotoPengambilLabel_<?= $pengambil['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title font-size-16" id="modalFotoPengambilLabel_<?= $pengambil['id'] ?>">Foto Pengambil: <?= esc($pengambil['nama_pengambil']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="<?= base_url('public/uploads/pengambil/' . $pengambil['foto_pengambil']) ?>" alt="Foto Pengambil <?= esc($pengambil['nama_pengambil']) ?>" class="img-fluid rounded">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <!-- AKHIR MODAL UNTUK FOTO PENGAMBIL -->

        <!-- MODAL KONFIRMASI HAPUS PENGAMBIL (BARU) -->
        <div class="modal fade" id="modalKonfirmasiHapusPengambil" tabindex="-1" aria-labelledby="modalKonfirmasiHapusPengambilLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalKonfirmasiHapusPengambilLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus data pengambil: <strong id="namaPengambilDiModal"></strong>? Tindakan ini tidak dapat diurungkan.
                        <form id="formHapusPengambil" method="POST">
                            <input type="hidden" name="id_pengambil" id="idPengambilUntukDihapus">
                            <?= csrf_field() ?> <!-- Jika menggunakan CSRF protection CodeIgniter -->
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" id="btnKonfirmasiHapusPengambil">Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- AKHIR MODAL KONFIRMASI HAPUS PENGAMBIL -->


        <div class="modal fade" id="tolak" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formtolak" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Batalkan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin membatalkan Asman / Turun Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sudah dikirim" name="keterangan">
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-danger waves-effect btn-label waves-light">
                                <i class="bx bx-x label-icon"></i> Batal Asman / Turun
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="verif" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formverif" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Asman / Turun</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin Asman / Turun Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sudah di Asman / Turun" name="keterangan">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-success waves-effect btn-label waves-light">
                                <i class="bx bx-check label-icon"></i> Ya
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="koreksi" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formkoreksi" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Koreksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin Mengoreksi Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sedang dikoreksi" name="keterangan">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-warning waves-effect btn-label waves-light">
                                <i class="bx bx-check label-icon"></i> Ya
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formdelete" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin menghapus Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-danger waves-effect btn-label waves-light">
                                <i class="bx bx-trash label-icon"></i> Hapus
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="dispo" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formdispo" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Disposisi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3">
                                    <label for="disposisi" class="form-label">Disposisi</label>
                                    <textarea required class="form-control" name="disposisi"></textarea>
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="text" class="form-control" id="dispoid" name="dispoid">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <label for="opd" class="form-label">Disposisi Kepada</label>
                                    <select class="form-control" name="opd[]" id="opd" multiple required placeholder="Cari opd...">
                                        <option value="">.:Pilih OPD:.</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-primary waves-effect btn-label waves-light">
                                <i class="bx bx-save label-icon"></i> Simpan
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal Selesai (untuk input pengambil baru) tetap sama -->
        <div class="modal fade" id="selesai" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <!-- ... Isi modal selesai (form input nama dan webcam) tidak berubah ... -->
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formselesai" method="post" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Tandai Selesai & Input Pengambil</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3">
                                    <label for="pengambil" class="form-label">Nama Pengambil</label>
                                    <input class="form-control" value="" name="pengambil" id="pengambil" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto Pengambil (via Webcam)</label>
                                    <div class="d-flex justify-content-center align-items-center" style="min-height: 300px;">
                                        <div>
                                            <video id="webcam" autoplay playsinline width="640" height="480" class="border rounded"></video>
                                            <canvas id="canvas" width="640" height="480" style="display:none;"></canvas>
                                        </div>
                                    </div>
                                    <div class="text-center mt-2">
                                        <button type="button" id="capture" class="btn btn-primary btn-sm">Ambil Foto</button>
                                        <button type="button" id="retake" class="btn btn-secondary btn-sm" style="display:none;">Ulangi</button>
                                        <div id="photo-status" class="mt-2" style="display:none;">
                                            <small class="text-success">
                                                <i class="mdi mdi-check-circle"></i> Foto berhasil di-capture
                                            </small>
                                        </div>
                                    </div>
                                    <input type="hidden" name="webcam_image" id="webcam_image">
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpanSelesai" type="submit" class="simpan btn btn-info waves-effect btn-label waves-light">
                                <i class="bx bx-save label-icon"></i> Simpan Pengambil
                            </button>
                            <button type="button" disabled style="display:none;" class="loadingSelesai btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL NAIK KE TU BUPATI -->
        <div class="modal fade" id="modalNaikKeTuBupati" tabindex="-1" aria-labelledby="modalNaikKeTuBupati" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="formNaikKeTuBupati" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Naik Ke TU Bupati</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin naikkan ke TU Bupati.
                            <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                            <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                            <?= csrf_field() ?>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btnKonfirmasiHapusPengambil">Ya, Naikkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalNaikKeTABupati" tabindex="-1" aria-labelledby="modalNaikKeTABupati" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="formNaikKeTABupati" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Naik Ke TA Bupati</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin naikkan ke TA Bupati?
                            <div class="mt-2">
                                <label for="nomoragenda" class="form-label">Nomor Agenda</label>
                                <div class="input-group">
                                    <div class="input-group-text" id="kode">B-<?= $detail_surat['kode'] ?></div>
                                    <input class="form-control" name="nomoragenda" id="nomoragenda">
                                </div>
                            </div>
                            <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                            <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                            <?= csrf_field() ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success" id="btnKonfirmasiHapusPengambil">Ya, Naikkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditNoAgenda" tabindex="-1" aria-labelledby="modalEditNoAgenda" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="formEditNoAgenda" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Nomor Agenda</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <label for="nomoragenda" class="form-label">Nomor Agenda</label>
                                <div class="input-group">
                                    <div class="input-group-text" id="kode">B-<?= $detail_surat['kode'] . '-' . date('Y', strtotime($detail_surat['create_date'])) . '-' ?></div>
                                    <input class="form-control" name="noagenda" value="<?= $detail_surat['no_ag'] ?>" id="noagenda" required>
                                </div>
                            </div>
                            <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                            <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                            <?= csrf_field() ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btnKonfirmasiHapusPengambil">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- AKHIR MODAL NAIK KE TU BUPATI -->

        <!-- end modal -->
        <?= $this->include('layout/backend/footer') ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<!--ckeditor js-->
<script src="<?php echo base_url('public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<!-- email editor init -->
<script src="<?php echo base_url('public/backend/assets/js/pages/email-editor.init.js') ?>"></script>

<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>
<!-- choices js -->
<script src="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<!-- init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/form-advanced.init.js') ?>"></script>
<!-- Sweet Alerts js -->
<!-- pdfmake -->
<script src="<?php echo base_url('public/backend/assets/libs/pdfmake/build/pdfmake.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/pdfmake/build/vfs_fonts.js'); ?>"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const captureButton = document.getElementById('capture');
        const retakeButton = document.getElementById('retake');
        const webcamImageInput = document.getElementById('webcam_image');
        let stream = null;

        // Fungsi untuk memulai webcam
        async function startWebcam() {
            try {
                // Hentikan stream yang sudah ada
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }

                // Minta akses webcam dengan konfigurasi optimal
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: {
                            ideal: 640
                        },
                        height: {
                            ideal: 480
                        },
                        facingMode: 'user'
                    }
                });

                video.srcObject = stream;

                // Tunggu video siap
                video.onloadedmetadata = function() {
                    console.log('Webcam siap digunakan');
                    captureButton.style.display = 'block';
                    retakeButton.style.display = 'none';
                };

                // Handle error video
                video.onerror = function() {
                    console.error('Error loading video stream');
                    alert('Gagal memuat video stream. Coba refresh halaman.');
                };

            } catch (err) {
                console.error('Error accessing webcam:', err);
                let errorMessage = 'Gagal mengakses webcam. ';

                if (err.name === 'NotAllowedError') {
                    errorMessage += 'Izin akses webcam ditolak.';
                } else if (err.name === 'NotFoundError') {
                    errorMessage += 'Webcam tidak ditemukan.';
                } else if (err.name === 'NotReadableError') {
                    errorMessage += 'Webcam sedang digunakan aplikasi lain.';
                } else {
                    errorMessage += 'Pastikan webcam tersedia dan izin diberikan.';
                }

                alert(errorMessage);
                captureButton.style.display = 'none';
            }
        }

        // Fungsi untuk menghentikan webcam
        function stopWebcam() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
        }

        // Mulai webcam saat modal dibuka
        $('#selesai').on('shown.bs.modal', function() {
            startWebcam();
        });

        // Hentikan webcam saat modal ditutup
        $('#selesai').on('hidden.bs.modal', function() {
            stopWebcam();
            webcamImageInput.value = '';
            video.style.display = 'none';
            canvas.style.display = 'inline-block';
            captureButton.style.display = 'block';
            retakeButton.style.display = 'none';
            document.getElementById('photo-status').style.display = 'none';
        });

        // Tangkap gambar dari webcam
        captureButton.addEventListener('click', function() {
            try {
                // Pastikan video sudah siap
                if (video.readyState !== video.HAVE_ENOUGH_DATA) {
                    alert('Video belum siap. Tunggu sebentar dan coba lagi.');
                    return;
                }

                // Capture gambar ke canvas
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                // Konversi ke base64 dengan kualitas yang wajar
                const imageData = canvas.toDataURL('image/jpeg', 0.8); // 80% kualitas

                // Validasi ukuran file (max 2MB)
                const sizeInBytes = (imageData.length * 3) / 4; // Estimasi ukuran
                const sizeInMB = sizeInBytes / (1024 * 1024);

                if (sizeInMB > 2) {
                    alert('Foto terlalu besar. Coba ambil foto dengan resolusi lebih kecil.');
                    return;
                }

                // Simpan data gambar
                webcamImageInput.value = imageData;

                // Update UI
                video.style.display = 'none';
                canvas.style.display = 'block';
                captureButton.style.display = 'none';
                retakeButton.style.display = 'block';

                // Tampilkan status foto
                document.getElementById('photo-status').style.display = 'block';

                // Tampilkan konfirmasi
                console.log('Foto berhasil di-capture. Ukuran:', sizeInMB.toFixed(2), 'MB');

            } catch (error) {
                console.error('Error capturing photo:', error);
                alert('Gagal mengambil foto. Coba lagi.');
            }
        });

        // Ambil ulang gambar
        retakeButton.addEventListener('click', function() {
            try {
                // Hentikan webcam yang sedang berjalan
                stopWebcam();

                // Reset form input
                webcamImageInput.value = '';

                // Update UI
                video.style.display = 'block';
                canvas.style.display = 'none';
                captureButton.style.display = 'block';
                retakeButton.style.display = 'none';
                document.getElementById('photo-status').style.display = 'none';

                // Mulai webcam lagi
                startWebcam();
            } catch (error) {
                console.error('Error retaking photo:', error);
                alert('Gagal memulai ulang webcam. Coba lagi.');
            }
        });

        // Kirim form dengan AJAX
        $("form#formselesai").submit(function(e) {
            e.preventDefault();

            // Validasi sebelum submit
            const pengambilNama = $('#pengambil').val().trim();
            const webcamImage = $('#webcam_image').val();

            if (!pengambilNama) {
                alert('Nama pengambil harus diisi.');
                $('#pengambil').focus();
                return;
            }

            if (!webcamImage) {
                alert('Foto pengambil harus diambil terlebih dahulu.');
                return;
            }

            // Validasi format base64
            if (!webcamImage.startsWith('data:image/')) {
                alert('Data foto tidak valid. Silakan ambil foto ulang.');
                return;
            }

            var formData = new FormData(this);
            $.ajax({
                url: "<?= base_url('surat/selesai') ?>",
                type: 'POST',
                dataType: 'Json',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loadingSelesai").show();
                    $(".simpan").hide();
                    // Disable form elements
                    $('#pengambil').prop('disabled', true);
                    $('#capture').prop('disabled', true);
                    $('#retake').prop('disabled', true);
                },
                success: function(result) {
                    console.log('AJAX Success Response:', result);

                    // Cek apakah response adalah JSON atau HTML
                    if (typeof result === 'string' || result.readyState) {
                        console.error('Received HTML response instead of JSON:', result);
                        $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Server mengembalikan response yang tidak valid. <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        $(".loadingSelesai").hide();
                        $(".simpan").show();
                        $('#pengambil').prop('disabled', false);
                        $('#capture').prop('disabled', false);
                        $('#retake').prop('disabled', false);
                        return;
                    }

                    if (result['status'] == 200) {
                        $("#selesai").modal('hide');
                        $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        setTimeout(function() {
                            window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                        }, 1500);
                    } else {
                        $(".loadingSelesai").hide();
                        $(".simpan").show();
                        // Re-enable form elements
                        $('#pengambil').prop('disabled', false);
                        $('#capture').prop('disabled', false);
                        $('#retake').prop('disabled', false);
                        $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error Details:', {
                        xhr: xhr,
                        status: status,
                        error: error,
                        responseText: xhr.responseText
                    });

                    $(".loadingSelesai").hide();
                    $(".simpan").show();
                    // Re-enable form elements
                    $('#pengambil').prop('disabled', false);
                    $('#capture').prop('disabled', false);
                    $('#retake').prop('disabled', false);

                    let errorMessage = 'Koneksi ERROR';
                    if (xhr.status === 0) {
                        errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet.';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Endpoint tidak ditemukan.';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Server error. Periksa log server.';
                    } else if (xhr.status === 403) {
                        errorMessage = 'Akses ditolak. Periksa session login.';
                    }

                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + errorMessage + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        });
    });
</script>

<script>
    $('.dispo').click(function() {
        $("#dispoid").val($(this).data('dispo'));
    });

    $("form#formtolak").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/tolak') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];

                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#tolak").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formverif").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/verif') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#verif").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formkoreksi").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/koreksi') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#koreksi").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#koreksi").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#koreksi").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formdispo").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/disposisi') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                // console.log(result);
                // alert(result);
                if (result['status'] == 200) {
                    $("#dispo").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#dispo").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#dispo").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formdelete").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/delete_surat') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#delete").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location.href = '<?= base_url('view-admin-data-surat/SEMUA') ?>';
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#delete").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#delete").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formNaikKeTuBupati").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/naiktubupati') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#modalNaikKeTuBupati").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location.href = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#modalNaikKeTuBupati").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#modalNaikKeTuBupati").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $.ajax({
        type: 'POST',
        url: "<?php echo base_url('surat/nomoragenda') ?>",
        dataType: 'Json',
        data: {
            kategori: '<?= $detail_surat['kode'] ?>',
        },
        success: function(data) {
            $('#nomoragenda').val(data);
        }
    });

    $("form#formNaikKeTABupati").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/naiktabupati') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#modalNaikKeTABupati").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location.href = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#modalNaikKeTABupati").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#modalNaikKeTABupati").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formEditNoAgenda").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/editnoagenda') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#modalEditNoAgenda").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location.href = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#modalEditNoAgenda").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#modalEditNoAgenda").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Choices.js
        var klasifikasiSelect = new Choices('#opd', {
            searchEnabled: true,
            searchPlaceholderValue: "Cari opd...",
            itemSelectText: 'Pilih',
            noResultsText: 'Tidak ada hasil yang ditemukan',
            removeItemButton: true,
            placeholder: true,
            placeholderValue: 'Cari opd...'
        });

        // AJAX request untuk mengambil data
        $.ajax({
            type: 'get',
            url: "<?php echo base_url('surat/opd') ?>",
            dataType: 'json',
            success: function(data) {
                var choices = [];
                data['data'].forEach(function(item) {
                    choices.push({
                        value: item.nama, // Nilai yang akan dikirim
                        label: item.nama // Teks yang ditampilkan
                    });
                });
                klasifikasiSelect.setChoices(choices, 'value', 'label', true);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching OPD data:', error);
            }
        });

        // Tampilkan teks pilihan secara realtime
        klasifikasiSelect.passedElement.element.addEventListener('change', function() {
            var selectedItems = klasifikasiSelect.getValue(); // Ambil semua item yang dipilih
            var selectedLabels = selectedItems.map(item => item.label); // Ambil teks (label)
            var displayText = selectedLabels.length > 0 ?
                "Pilihan: " + selectedLabels.join(', ') :
                "Belum ada OPD yang dipilih";
            document.getElementById('selected-opd').textContent = displayText;
        });
    });
</script>

<script>
    $(document).ready(function() { // Atau gunakan event listener DOMContentLoaded
        // ... (script AJAX Anda yang lain seperti formselesai, formtolak, dll.) ...

        // Handler untuk tombol hapus pengambil
        $('.btn-hapus-pengambil').on('click', function() {
            const idPengambil = $(this).data('id-pengambil');
            const namaPengambil = $(this).data('nama-pengambil');

            $('#idPengambilUntukDihapus').val(idPengambil);
            $('#namaPengambilDiModal').text(namaPengambil);
            $('#modalKonfirmasiHapusPengambil').modal('show');
        });

        // Handler untuk tombol konfirmasi di modal hapus pengambil
        $('#btnKonfirmasiHapusPengambil').on('click', function() {
            const form = $('#formHapusPengambil');
            const formData = form.serialize(); // Mengambil data dari form, termasuk CSRF token jika ada

            // Simpan tombol ini untuk menonaktifkan dan mengaktifkan kembali
            var $thisButton = $(this);
            var originalButtonText = $thisButton.html();
            $thisButton.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Menghapus...');


            $.ajax({
                url: "<?= base_url('surat/hapus_pengambil') ?>", // Sesuaikan URL jika perlu
                type: 'POST',
                data: formData, // Kirim data form (id_pengambil dan CSRF)
                dataType: 'json',
                success: function(response) {
                    $('#modalKonfirmasiHapusPengambil').modal('hide');
                    if (response.status === 200) {
                        $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.notif + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        // Refresh halaman setelah beberapa saat untuk melihat perubahan
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + (response.notif || 'Gagal menghapus data.') + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $('#modalKonfirmasiHapusPengambil').modal('hide');
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Terjadi kesalahan: ' + textStatus + ' - ' + errorThrown + '. <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    console.error("AJAX Error:", jqXHR, textStatus, errorThrown);
                },
                complete: function() {
                    // Kembalikan tombol ke keadaan semula
                    $thisButton.prop('disabled', false).html(originalButtonText);
                }
            });
        });

        // CETAK LEMBAR DISPOSISI
        function cetakLembarDisposisi() {
            try {
                // Ambil data dari PHP variables yang sudah dirender di halaman
                var instansi = "<?= addslashes($detail_surat['instansi']) ?>";
                var opdLuar = "<?= addslashes($detail_surat['namaopdluar'] ?? '') ?>";
                var nomor = "<?= addslashes($detail_surat['nomor']) ?>";
                var tanggalSurat = "<?= ($detail_surat['tanggal_surat'] == '0000-00-00' ? '-' : HrTgl_Indo($detail_surat['tanggal_surat'])) ?>";
                var hal = "<?= addslashes($detail_surat['hal']) ?>";
                var diterimaTgl = "<?= HrTglWkt_Indo($detail_surat['create_date']) ?>";
                var noAgenda = "<?= addslashes($detail_surat['nomor_agenda_sek'] ?? '-') ?>";
                var disposisiI = "<?= addslashes($detail_surat['disposisi'] ?? '') ?>";
                var disposisiKepadaI = "<?= addslashes($detail_surat['disposisike'] ?? '-') ?>";
                var tglDispoI = "<?= (!empty($detail_surat['tanggaldispo']) && $detail_surat['tanggaldispo'] != '0000-00-00 00:00:00' ? HrTglWkt_Indo($detail_surat['tanggaldispo']) : '-') ?>";
                var adaSekda = <?= (strpos($detail_surat['disposisike'], 'Sekda') !== false) ? 'true' : 'false' ?>;
                var disposisiII = "<?= addslashes($detail_surat['disposisi_sek'] ?? '') ?>";
                var disposisiKepadaII = "<?= addslashes($detail_surat['disposisike_sek'] ?? '-') ?>";
                var tglDispoII = "<?= (!empty($detail_surat['tanggaldispo_sek']) && $detail_surat['tanggaldispo_sek'] != '0000-00-00 00:00:00' ? HrTglWkt_Indo($detail_surat['tanggaldispo_sek']) : '-') ?>";

                // Siapkan logo sebagai image URL publik
                var logoUrl = "<?= base_url('public/backend/assets/images/kendal.png') ?>";

                // Muat gambar logo ke dataURL (pdfmake butuh dataURL untuk cross-browser)
                function loadImage(url, toGrayscale = true) {
                    return new Promise(function(resolve, reject) {
                        var img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload = function() {
                            var c = document.createElement('canvas');
                            c.width = img.width;
                            c.height = img.height;
                            var ctx = c.getContext('2d');
                            ctx.drawImage(img, 0, 0);

                            if (toGrayscale) {
                                try {
                                    var imageData = ctx.getImageData(0, 0, c.width, c.height);
                                    var data = imageData.data;
                                    for (var i = 0; i < data.length; i += 4) {
                                        var r = data[i];
                                        var g = data[i + 1];
                                        var b = data[i + 2];
                                        // standard luminance formula
                                        var gray = Math.round(0.299 * r + 0.587 * g + 0.114 * b);
                                        data[i] = data[i + 1] = data[i + 2] = gray;
                                    }
                                    ctx.putImageData(imageData, 0, 0);
                                } catch (err) {
                                    // If getImageData fails due to CORS, fall back to original image
                                    console.warn('Could not convert image to grayscale (CORS?), using original:', err);
                                }
                            }

                            resolve(c.toDataURL('image/png'));
                        };
                        img.onerror = reject;
                        img.src = url;
                    });
                }

                loadImage(logoUrl).then(function(logoDataUrl) {
                    var headerStack = [{
                            columns: [{
                                    image: logoDataUrl,
                                    width: 45,
                                    alignment: 'left',
                                    margin: [30, 2, 10, 0]
                                },
                                {
                                    width: '*',
                                    stack: [{
                                            text: 'PEMERINTAH KABUPATEN KENDAL',
                                            style: 'kop1',
                                            alignment: 'center'
                                        },
                                        {
                                            text: 'SEKRETARIAT DAERAH',
                                            style: 'kop2',
                                            alignment: 'center'
                                        },
                                        {
                                            text: 'Jl. Soekarno-Hatta No. 193 Kendal 51313, Telepon (0294) 381251 - 381232,',
                                            style: 'kop3',
                                            alignment: 'center'
                                        },
                                        {
                                            text: 'Faksimile (0294) 381062, Laman www.kendalkab.go.id Pos-el setda@kendalkab.go.id',
                                            style: 'kop3',
                                            alignment: 'center'
                                        }
                                    ]
                                }
                            ]
                        },
                        {
                            canvas: [{
                                    type: 'line',
                                    x1: 0,
                                    y1: 0,
                                    x2: 547,
                                    y2: 0,
                                    lineWidth: 2.5
                                },
                                {
                                    type: 'line',
                                    x1: 0,
                                    y1: 3,
                                    x2: 547,
                                    y2: 3,
                                    lineWidth: 0.6
                                }
                            ],
                            margin: [0, 6, 0, 5]
                        },
                        {
                            text: 'LEMBAR DISPOSISI',
                            style: 'judul',
                            margin: [0, 0, 0, 5],
                            alignment: 'center'
                        }
                    ];

                    var content = [];

                    // Kotak informasi atas (dua kolom), hanya border luar
                    content.push({
                        table: {
                            widths: ['*', '*'],
                            body: [
                                [{
                                        table: {
                                            widths: ['auto', 6, '*'],
                                            body: [
                                                [{
                                                    text: 'Surat dari',
                                                    style: ['label', 'smallText'],
                                                    noWrap: true
                                                }, {
                                                    text: ':',
                                                    alignment: 'center',
                                                    style: 'smallText'
                                                }, {
                                                    text: (opdLuar ? instansi + ' :: ' + opdLuar : instansi),
                                                    style: ['value', 'smallText']
                                                }],
                                                [{
                                                    text: 'No. Surat',
                                                    style: ['label', 'smallText']
                                                }, {
                                                    text: ':',
                                                    alignment: 'center',
                                                    style: 'smallText'
                                                }, {
                                                    text: nomor,
                                                    style: ['value', 'smallText']
                                                }],
                                                [{
                                                    text: 'Tgl. Surat',
                                                    style: ['label', 'smallText']
                                                }, {
                                                    text: ':',
                                                    alignment: 'center',
                                                    style: 'smallText'
                                                }, {
                                                    text: tanggalSurat,
                                                    style: ['value', 'smallText']
                                                }]
                                            ]
                                        },
                                        layout: 'noBorders'
                                    },
                                    {
                                        table: {
                                            widths: ['auto', 6, '*'],
                                            body: [
                                                [{
                                                    text: 'Diterima Tgl',
                                                    style: ['label', 'smallText'],
                                                    alignment: 'left',
                                                    noWrap: true
                                                }, {
                                                    text: ':',
                                                    alignment: 'center',
                                                    style: 'smallText'
                                                }, {
                                                    text: diterimaTgl,
                                                    style: ['value', 'smallText']
                                                }],
                                                [{
                                                    text: 'No. Agenda',
                                                    style: ['label', 'smallText'],
                                                    alignment: 'left',
                                                    noWrap: true
                                                }, {
                                                    text: ':',
                                                    alignment: 'center',
                                                    style: 'smallText'
                                                }, {
                                                    text: (noAgenda || '-'),
                                                    style: ['value', 'smallText']
                                                }],
                                                [{
                                                        text: 'Sifat',
                                                        style: ['label', 'smallText'],
                                                        alignment: 'left',
                                                        noWrap: true
                                                    }, {
                                                        text: ':',
                                                        alignment: 'center',
                                                        style: 'smallText'
                                                    },
                                                    {
                                                        columns: [{
                                                                canvas: [{
                                                                    type: 'rect',
                                                                    x: 0,
                                                                    y: 0,
                                                                    w: 8,
                                                                    h: 8
                                                                }],
                                                                width: 12
                                                            },
                                                            {
                                                                text: 'Sangat Segera',
                                                                style: 'smallText',
                                                                margin: [2, -2, 8, 0],
                                                            },
                                                            {
                                                                canvas: [{
                                                                    type: 'rect',
                                                                    x: 0,
                                                                    y: 0,
                                                                    w: 8,
                                                                    h: 8
                                                                }],
                                                                width: 12
                                                            },
                                                            {
                                                                text: 'Segera',
                                                                style: 'smallText',
                                                                margin: [2, -2, 8, 0]
                                                            },
                                                            {
                                                                canvas: [{
                                                                    type: 'rect',
                                                                    x: 0,
                                                                    y: 0,
                                                                    w: 8,
                                                                    h: 8
                                                                }],
                                                                width: 12
                                                            },
                                                            {
                                                                text: 'Rahasia',
                                                                style: 'smallText',
                                                                margin: [2, -2, 0, 0]
                                                            }
                                                        ]
                                                    }
                                                ]
                                            ]
                                        },
                                        layout: 'noBorders'
                                    }
                                ]
                            ]
                        },
                        layout: {
                            hLineWidth: function(i, node) {
                                return (i === 0 || i === node.table.body.length) ? 1 : 0;
                            },
                            vLineWidth: function(i, node) {
                                return (i === 0 || i === node.table.widths.length) ? 1 : 0;
                            },
                            hLineColor: function() {
                                return '#000';
                            },
                            vLineColor: function() {
                                return '#000';
                            },
                            paddingLeft: function(i) {
                                return 6;
                            },
                            paddingRight: function(i, node) {
                                return 6;
                            },
                            paddingTop: function() {
                                return 4;
                            },
                            paddingBottom: function() {
                                return 4;
                            }
                        },
                        margin: [0, 0, 0, 0],
                    });

                    // Kotak terpisah untuk 'Hal' dengan border penuh, menempel ke kotak di atas
                    content.push({
                        table: {
                            widths: ['auto', 12, '*'],
                            body: [
                                [{
                                    text: 'Hal',
                                    style: ['label', 'smallText'],
                                    noWrap: true
                                }, {
                                    text: '\t',
                                    style: 'smallText'
                                }, {
                                    text: ':\t' + hal,
                                    alignment: 'left',
                                    style: 'smallText'
                                }]
                            ]
                        },
                        layout: {
                            hLineWidth: function(i, node) {
                                // return (i === 0 || i === node.table.body.length) ? 1 : 0;
                                return (i === node.table.body.length) ? 1 : 0;
                            },
                            vLineWidth: function(i, node) {
                                return (i === 0 || i === node.table.widths.length) ? 1 : 0;
                            },
                            hLineColor: function() {
                                return '#000';
                            },
                            vLineColor: function() {
                                return '#000';
                            },
                            paddingLeft: function(i) {
                                return 6;
                            },
                            paddingRight: function(i, node) {
                                return 6;
                            },
                            paddingTop: function() {
                                return 4;
                            },
                            paddingBottom: function() {
                                return 4;
                            }
                        },
                        margin: [0, 0, 0, 0],
                    });

                    // ... 'Hal' sudah dimasukkan ke dalam kotak informasi atas

                    // Kotak Disposisi (dua kolom) dengan checkbox dan garis tanda tangan — sesuai gambar
                    content.push({
                        table: {
                            widths: ['*', '*'],
                            body: [
                                [{
                                    text: 'Diteruskan kepada Sdr :',
                                    bold: true,
                                    style: 'smallText'
                                }, {
                                    text: 'Dengan hormat harap :',
                                    bold: true,
                                    style: 'smallText'
                                }],
                                [{
                                        table: {
                                            widths: [12, '*'],
                                            body: [
                                                [{
                                                    image: null,
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Asisten Pemerintahan dan Kesejahteraan Rakyat',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Asisten Perekonomian dan Pembangunan',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Asisten Administrasi Umum',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Kepala Bagian .................................',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: '.............................................................',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],

                                            ]
                                        },
                                        layout: 'noBorders'
                                    },
                                    {
                                        table: {
                                            widths: [12, '*'],
                                            body: [
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Tanggapan dan Saran',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Proses lebih lanjut',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: 'Koordinasi / Konfirmasi',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                                [{
                                                    canvas: [{
                                                        type: 'rect',
                                                        x: 0,
                                                        y: 0,
                                                        w: 8,
                                                        h: 8
                                                    }]
                                                }, {
                                                    text: '.............................................................',
                                                    margin: [4, 0, 0, 0],
                                                    style: 'smallText'
                                                }],
                                            ]
                                        },
                                        layout: 'noBorders'
                                    }
                                ]
                            ]
                        },
                        layout: {
                            hLineWidth: function(i, node) {
                                // return (i === 0 || i === node.table.body.length) ? 1 : 0;
                                return (i === node.table.body.length) ? 1 : 0;
                            },
                            vLineWidth: function(i, node) {
                                return (i === 0 || i === node.table.widths.length) ? 1 : 0;
                            },
                            hLineColor: function() {
                                return '#000';
                            },
                            vLineColor: function() {
                                return '#000';
                            },
                            paddingLeft: function(i) {
                                return 6;
                            },
                            paddingRight: function(i, node) {
                                return 6;
                            },
                            paddingTop: function() {
                                return 4;
                            },
                            paddingBottom: function() {
                                return 4;
                            }
                        },
                        margin: [0, 0, 0, 0],
                    });

                    // Catatan dan Tanda tangan dibungkus kotak/garis (sesuai permintaan)
                    var catatanText = (disposisiII && adaSekda) ? disposisiII : (disposisiI || '');
                    content.push({
                        table: {
                            widths: ['*', 160],
                            body: [
                                [{
                                        stack: [{
                                                text: 'Catatan :',
                                                bold: true,
                                                style: 'smallText'
                                            },

                                        ]
                                    },
                                    {
                                        stack: [{
                                                text: '',
                                                margin: [0, 30, 0, 0]
                                            },
                                            {
                                                text: 'Pj. Sekretaris Daerah',
                                                alignment: 'center',
                                                style: 'smallText'
                                            },
                                            {
                                                text: 'Asisten Administrasi Umum',
                                                alignment: 'center',
                                                margin: [0, 0, 0, 0],
                                                style: 'smallText'
                                            },
                                            // add vertical space equivalent to ~4 line breaks before the name
                                            {
                                                text: '\n\n\n',
                                                margin: [0, 0, 0, 0],
                                                style: 'smallText'
                                            },
                                            {
                                                text: 'AGUS DWI LESTARI, S.IP., M.H.',
                                                bold: true,
                                                alignment: 'center',
                                                style: 'smallText'
                                            }
                                        ],
                                        // make sure the signature column content sits toward the bottom of the box
                                        margin: [0, 0, 0, 0]
                                    }
                                ]
                            ],
                            // set a minimum height for the row so the box has vertical space for notes
                            heights: [90],
                        },
                        layout: {
                            hLineWidth: function(i, node) {
                                // return (i === 0 || i === node.table.body.length) ? 1 : 0;
                                return (i === node.table.body.length) ? 1 : 0;
                            },
                            vLineWidth: function(i, node) {
                                return (i === 0 || i === node.table.widths.length) ? 1 : 0;
                            },
                            hLineColor: function() {
                                return '#000';
                            },
                            vLineColor: function() {
                                return '#000';
                            },
                            paddingLeft: function(i) {
                                return 6;
                            },
                            paddingRight: function(i, node) {
                                return 6;
                            },
                            paddingTop: function() {
                                return 6;
                            },
                            paddingBottom: function() {
                                return 6;
                            }
                        },
                        margin: [0, 0, 0, 0]
                    });

                    var docDefinition = {
                        pageSize: 'A5',
                        pageOrientation: 'landscape',
                        // narrower margins for A5 landscape
                        pageMargins: [12, 15, 12, 15],
                        content: [{
                            stack: headerStack,
                            alignment: 'center'
                        }, content],
                        styles: {
                            kop1: {
                                bold: true,
                                fontSize: 12
                            },
                            kop2: {
                                bold: true,
                                fontSize: 16,
                                margin: [0, 2, 0, 2]
                            },
                            kop3: {
                                fontSize: 9
                            },
                            judul: {
                                bold: true,
                                fontSize: 13
                            },
                            label: {
                                bold: true
                            },
                            value: {},
                            smallText: {
                                fontSize: 9,
                                lineHeight: 1.0
                            }
                        },
                        // footer: function(currentPage, pageCount) {
                        //     return {
                        //         text: 'Halaman ' + currentPage + ' dari ' + pageCount,
                        //         alignment: 'right',
                        //         margin: [14, 0, 14, 20]
                        //     };
                        // }
                    };

                    pdfMake.createPdf(docDefinition).open();
                }).catch(function() {
                    alert('Gagal memuat logo untuk PDF.');
                });
            } catch (e) {
                console.error('Cetak PDF error:', e);
                alert('Gagal membuat PDF.');
            }
        }

        // Hubungkan ke kedua tombol (karena ada di dua kondisi level)
        $(document).on('click', '#btnCetakLembar, #btnCetakLembar2', function() {
            cetakLembarDisposisi();
        });

    }); // Akhir dari $(document).ready() atau DOMContentLoaded
</script>
</body>

</html>