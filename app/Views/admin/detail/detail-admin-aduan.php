<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>

</head>

<?= $this->include('layout/backend/body') ?>


<div id="layout-wrapper">

    <?= $this->include('layout/backend/menu') ?>


    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <?= $page_title ?>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="invoice-title">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="mb-4">
                                                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path d="M12.12 12.78C12.05 12.77 11.96 12.77 11.88 12.78C10.12 12.72 8.71997 11.28 8.71997 9.50998C8.71997 7.69998 10.18 6.22998 12 6.22998C13.81 6.22998 15.28 7.69998 15.28 9.50998C15.27 11.28 13.88 12.72 12.12 12.78Z" stroke="#adadae" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M18.74 19.3801C16.96 21.0101 14.6 22.0001 12 22.0001C9.40001 22.0001 7.04001 21.0101 5.26001 19.3801C5.36001 18.4401 5.96001 17.5201 7.03001 16.8001C9.77001 14.9801 14.25 14.9801 16.97 16.8001C18.04 17.5201 18.64 18.4401 18.74 19.3801Z" stroke="#adadae" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#adadae" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </g>

                                                </svg>
                                                <span class="logo-txt">
                                                    <?php echo decrypt($aduan['nama']) ?>
                                                </span>
                                                <?php if ($aduan['id_status'] == '4') {
                                                    echo '<div class="badge badge-soft-success font-size-12">' . $aduan['status'] . '</div>';
                                                } else {
                                                    echo '<div class="badge badge-soft-danger font-size-12">' . $aduan['status'] . '</div>';
                                                } ?>


                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <h3 class="float-end text-primary">
                                                    TIKET : <?php echo $aduan['tiket'] ?>
                                                </h3>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="mb-1"><i class="mdi mdi-email align-middle me-1"></i>
                                        <?php echo $aduan['jenis'] ?>
                                    </p>
                                    <p><i class="mdi mdi-phone align-middle me-1"></i>
                                        <?php echo decrypt($aduan['hp']) ?>
                                    </p>

                                </div>

                                <!-- <hr class="my-4"> -->
                                <ul class="nav nav-tabs-custom card-header-tabs border-top mt-4" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link px-3 active" data-bs-toggle="tab" href="#ringkasan" role="tab">Ringkasan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link px-3" data-bs-toggle="tab" href="#timeline" role="tab">Riwayat</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active" id="ringkasan" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div>
                                                    <div>
                                                        <h5 class="font-size-15">Pihak terlibat:</h5>
                                                        <p class="mb-1">
                                                            <?php echo $aduan['pihak_terlibat'] ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div>
                                                    <div>
                                                        <h5 class="font-size-15">Tanggal:</h5>
                                                        <p>
                                                            <?php echo TglWkt_Indo($aduan['tanggal']) ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div>
                                                    <div>
                                                        <h5 class="font-size-15">Tempat:</h5>
                                                        <p class="mb-1">
                                                            <?php echo $aduan['tempat'] ?>
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="py-2 mt-3">
                                            <h5 class="font-size-15">Substansi</h5>
                                        </div>
                                        <div class="p-4 border rounded">
                                            <p class="text-muted mb-0">
                                                <?php echo $aduan['substansi'] ?>
                                            </p>
                                        </div>
                                        <div class="py-2 mt-3">
                                            <h5 class="font-size-15">Kronologi</h5>
                                        </div>
                                        <div class="p-4 border rounded">
                                            <p class="text-muted mb-0">
                                                <?php echo $aduan['kronologi'] ?>
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="py-2 mt-3">
                                                    <h5 class="font-size-15">Bukti Dukung</h5>
                                                </div>
                                            </div>


                                            <div class="flex-shrink-0">
                                                <div class="py-2 mt-3">
                                                    <?php if (session('level') == 4) : ?>
                                                        <?php if ($aduan['id_status'] == 7 || $aduan['id_status'] == 2) : ?>
                                                            <a href="#" class="btn btn-sm btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalbuktidukung">
                                                                <i class="bx bx-plus label-icon "></i> Tambah bukti dukung
                                                            </a>
                                                    <?php endif;
                                                    endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-4 border rounded">
                                            <?php
                                            if (!empty($bukti)) {
                                                echo '<div class="table-responsive">
                                                    <table class="table table-nowrap align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 70px;">No.</th>
                                                            <th>Keterangan</th>
                                                            <th class="text-end" style="width: 120px;">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>';
                                                $no = 1;
                                                foreach ($bukti as $b) {
                                                    echo '<tr>';
                                                    echo '<th scope="row">' . $no++ . '</th>';
                                                    echo '<td>';
                                                    echo '<h5 class="font-size-15 mb-1">' . $b['keterangan'] . '</h5>';
                                                    echo '<p class="font-size-13 text-muted mb-0">' . $b['tipe'] . ' </p>';
                                                    echo '</td>';
                                                    echo '<td class="text-end">';
                                                    echo '<div class="d-flex flex-wrap gap-2">';
                                                    echo '<button type="button" class=" lihatfile btn btn-soft-light waves-effect waves-light" data="' . base_url('public/uploads/aduan/' . $b['file']) . '" data-bs-toggle="modal" data-bs-target="#lihat" >' . iconfile($b['tipe']) . '</button>';
                                                    if (session('level') == 4) :
                                                        if ($aduan['id_status'] == 7 || $aduan['id_status'] == 2) :
                                                            echo '<button type="button" url="' . base_url('aduan/deletebukti/' . encrypt($b['id']) . '/' . encrypt($aduan['id'])) . '" class="hapusfile btn btn-soft-danger waves-effect waves-light"><i class="mdi mdi-trash-can font-size-16 align-middle"></i></button>';
                                                        endif;
                                                    endif;
                                                    echo '</div></td>';
                                                    echo '</tr>';
                                                }
                                                echo '</tbody></table></div>';
                                            }
                                            ?>
                                        </div>

                                        <div class="d-print-none mt-3">
                                            <div>

                                                <!-- <a href="#" class="btn btn-info waves-effect btn-label waves-light"
                                                    data-bs-toggle="modal" data-bs-target="#modalstatus">
                                                    <i class="bx bx bx-revision label-icon "></i> Ubah status
                                                </a> -->

                                                <?php if (session('level') == 4) : ?>
                                                    <?php if ($aduan['id_status'] == 7) : ?>
                                                        <a href="<?= base_url('aduan/delete/' . encrypt($aduan['id'])); ?>" class="btn btn-danger waves-effect btn-label waves-light" id="hapus">
                                                            <i class="bx bx-trash label-icon"></i> Hapus
                                                        </a>
                                                    <?php endif;
                                                    if ($aduan['id_status'] == 7 || $aduan['id_status'] == 2) : ?>
                                                        <div class="float-end">
                                                            <a class="btn btn-warning waves-effect btn-label waves-light" href="<?= base_url('form-aduan-edit/' . encrypt($aduan['id'])); ?>">
                                                                <i class="bx bx-edit label-icon "></i> Edit
                                                            </a>
                                                            <a href="#" class="btn btn-info waves-effect btn-label waves-light" data-bs-toggle="modal" data-bs-target="#modalajukan">
                                                                <i class="bx bx-right-arrow label-icon "></i> Ajukan
                                                            </a>
                                                        </div>

                                                <?php endif;
                                                endif; ?>

                                                <?php if (session('level') == 5) : ?>
                                                    <?php if ($aduan['id_status'] == 6) : ?>
                                                        <a href="#" class="btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modaltelaah">
                                                            <i class="bx bx-refresh label-icon "></i> Telaah Dokumen
                                                        </a>
                                                    <?php endif;
                                                    if ($aduan['id_status'] == 1) : ?>
                                                        <a href="#" class="btn btn-warning waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modaltelaahkembalikan">
                                                            <i class="bx bx-reply label-icon "></i> Kembalikan
                                                        </a>
                                                        <a href="#" class="float-end btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modaltelaahselesai">
                                                            <i class="bx bx-right-arrow label-icon "></i> Telaah Dokumen Selesai
                                                        </a>

                                                <?php
                                                    endif;
                                                endif; ?>

                                                <?php if (session('level') == 6) : ?>
                                                    <?php if ($aduan['id_status'] == 8) : ?>
                                                        <a href="#" class="btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modaltelaahirban">
                                                            <i class="bx bx-refresh label-icon "></i> Telaah
                                                        </a>
                                                    <?php endif;
                                                    if ($aduan['id_status'] == 9) : ?>
                                                        <a href="#" class="btn btn-warning waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalarsipkan">
                                                            <i class="bx bx-archive label-icon "></i> Arsipkan
                                                        </a>
                                                        <a href="#" class="float-end btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalirbanselesai">
                                                            <i class="bx bx-right-arrow label-icon "></i> Selesai ditelaah
                                                        </a>

                                                <?php
                                                    endif;
                                                endif; ?>

                                                <?php if (session('level') == 7) : ?>
                                                    <?php if ($aduan['id_status'] == 10) : ?>
                                                        <a href="#" class="float-end btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalpenugasan">
                                                            <i class="bx bx-file label-icon "></i> Terbitkan Surat Penugasan
                                                        </a>
                                                    <?php endif;
                                                    if ($aduan['id_status'] == 3) : ?>
                                                        <a href="#" class="float-end btn btn-primary waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalprosestugas">
                                                            <i class="bx bx-right-arrow label-icon "></i> Proses Penugasan
                                                        </a>
                                                <?php
                                                    endif;
                                                endif; ?>

                                                <?php if (session('level') == 8) : ?>
                                                    <?php if ($aduan['id_status'] == 11) : ?>
                                                        <a href="#" class="float-end btn btn-success waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modallaporan">
                                                            <i class="bx bx-file label-icon "></i> Laporan
                                                        </a>
                                                    <?php endif;
                                                    if ($aduan['id_status'] == 12) : ?>
                                                        <a href="#" class="float-end btn btn-primary waves-effect btn-label waves-light text-end" data-bs-toggle="modal" data-bs-target="#modalselesai">
                                                            <i class="bx bx-right-arrow label-icon "></i> Selesai
                                                        </a>
                                                <?php
                                                    endif;
                                                endif; ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="timeline" role="tabpanel">
                                <div class="card">

                                    <div class="card-body">

                                        <div class="row justify-content-center">
                                            <div class="col-xl-10">
                                                <div class="timeline">
                                                    <div class="timeline-container">
                                                        <!-- <div class="timeline-end">
                                                            <p>Start</p>
                                                        </div> -->
                                                        <?php
                                                        if (!empty($riwayat)) {
                                                            // $riwayat = array_reverse($riwayat);
                                                            echo '<div class="timeline-continue">';
                                                            $i = 0;
                                                            foreach ($riwayat as $rwt) {
                                                                $direction = $i % 2 == 0 ? 'timeline-right' : 'timeline-left';
                                                                echo '
            <div class="row ' . $direction . '">';
                                                                if ($i % 2 == 0) {
                                                                    echo '
                <div class="col-md-6">
                    <div class="timeline-icon">
                        <i class="text-primary h2 mb-0"></i>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="timeline-box">
                        <div class="event-content">
                            <div class="timeline-text">
                                <h3 class="font-size-18">' . $rwt['status'] . '</h3>
                                <p class="mb-0 mt-2 pt-1 text-muted">' . $rwt['keterangan'] . ' ' . TglWkt_Indo($rwt['tanggal']) . ' ' . $rwt['user'] . '</p>
                            </div>
                        </div>
                    </div>
                </div>';
                                                                } else {
                                                                    echo '
                <div class="col-md-6">
                    <div class="timeline-box">
                        <div class="event-content">
                            <div class="timeline-text">
                                <h3 class="font-size-18">' . $rwt['status'] . '</h3>
                                <p class="mb-0 mt-2 pt-1 text-muted">' . $rwt['keterangan'] . ' ' . TglWkt_Indo($rwt['tanggal']) . ' ' . $rwt['user'] . '</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="timeline-icon">
                        <i class="text-primary h2 mb-0"></i>
                    </div>
                </div>';
                                                                }
                                                                echo '
            </div>';
                                                                $i++;
                                                            }
                                                            echo '</div>';
                                                        }
                                                        ?>

                                                        <div class="timeline-start">
                                                            <p>Mulai</p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->include('layout/backend/footer') ?>
    </div>
</div>

<div class="modal fade" id="lihat" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="statusaduan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Lihat File
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="lihatf" src="" frameborder="0" width="100%" height="700"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalstatus" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="statusaduan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Ubah Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <label>Status</label>
                    <select name="status" id="statuss" class="form-select"></select>
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" id="keterangan"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Simpan</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalajukan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="ajukan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Ajukan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Ajukan aduan ini?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="6">
                    <input name="keterangan" id="keterangan" type="hidden" value="Aduan Diajukan">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modaltelaah" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="telaah" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Telaah Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Telaah aduan ini?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="1">
                    <input name="keterangan" id="keterangan" type="hidden" value="Dokumen sedang ditelaah oleh Tim telaah Dokumen.">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modaltelaahselesai" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="telaahselesai" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Telaah Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Selesaikan telaah dokumen pada aduan ini?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="8">
                    <input name="keterangan" id="keterangan" type="hidden" value="Dokumen sudah selesai ditelaah oleh Tim telaah Dokumen.">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalselesai" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="selesai" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Aduan Selesai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Apakah aduan ini telah selesai?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="4">
                    <input name="keterangan" id="keterangan" type="hidden" value="Proses aduan telah selesai.">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modaltelaahirban" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="telaahirban" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Telaah Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Telaah Aduan ini?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="9">
                    <input name="keterangan" id="keterangan" type="hidden" value="Aduan sedang di telaah oleh Tim Irbansus.">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalprosestugas" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="prosestugas" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Proses Penugasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Proses penugasan Aduan ini?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="11">
                    <input name="keterangan" id="keterangan" type="hidden" value="Aduan sedang dalam penugasan.">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modallaporan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="laporan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="12">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required id="keterangan">Laporan sudah dibuat dengan LHP No........</textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        simpan</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalpenugasan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="penugasan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Terbitkan Surat Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required id="keterangan">Surat tugas sudah diterbitkan dengan SP No........</textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        simpan</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalirbanselesai" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="irbanselesai" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Selesai ditelaah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h4>Apakah aduan ini telah selesai ditelaah?</h4>
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="10">
                    <input name="keterangan" id="keterangan" type="hidden" value="Aduan telah selesai di telaah oleh Tim Irbansus">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modaltelaahkembalikan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="telaahkembalikan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Kembalikan Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="2">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required id="keterangan"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalarsipkan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="arsipkan" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Arsipkan Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_post" name="id_post" value="<?php echo encrypt($aduan['id']) ?>">
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <input name="status" id="statuss" type="hidden" value="5">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required id="keterangan"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Ya</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalbuktidukung" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="bdukung" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Upload Bukti Dukung
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="notif2"></div>
                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                    <label>File JPG, JPEG, PNG, PDF, MP4 Max 10mb</label>
                    <input type="file" class="form-control" name="bukti" />
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" required id="keterangan"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i>
                        Simpan</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                        Menyimpan...</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script type="text/javascript">
    $("form#statusaduan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#ajukan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#selesai").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#laporan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#prosestugas").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#telaah").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#penugasan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#telaahselesai").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#telaahkembalikan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#telaahirban").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#arsipkan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#irbanselesai").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/updatestatus/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $("form#bdukung").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/uploadbukti/' . encrypt($aduan['id'])) ?>",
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
                    $("#notif2").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif2").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('aduan/status') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih Status:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                html += "<option value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#statuss').html(html);
        }
    });

    $('.lihatfile').click(function() {
        $('#lihatf').attr('src', $(this).attr("data"));
    });
</script>

</body>

</html>