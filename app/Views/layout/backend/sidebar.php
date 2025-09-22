<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <?php if (session('level') == 1 || session('level') == 3 || session('level') == 4 || session('level') == 5) :  ?>
                <ul class="metismenu list-unstyled mm-show" id="side-menu">
                    <li class="menu-title" data-key="t-menu">
                        <?= lang('DASHBOARD') ?>
                    </li>
                    <li class="">
                        <a href="<?= base_url('/admin'); ?>">
                            <i data-feather="home"></i>
                            <span data-key="t-dashboard">
                                <?= lang('Kabupaten') ?>
                            </span>
                        </a>
                    </li>

                    <li class="menu-title" data-key="t-menu">
                        <?= lang('DATA') ?>
                    </li>
                    <?php if (session('level') == 5) :  ?>
                        <li class="">
                            <a href="<?= base_url('/input-data-surat'); ?>">
                                <i data-feather="mail"></i>
                                <span data-key="t-dashboard">
                                    <?= lang('Input Surat') ?>
                                </span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="">
                        <a href="javascript: void(0);" class="has-arrow" aria-expanded="false">
                            <i data-feather="list"></i>
                            <span data-key="t-ui-elements"><?= lang('Data Agenda') ?></span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            <li><a href="<?= base_url('/view-admin-data-surat/SEMUA'); ?>" data-key="t-semua"><?= lang('Semua') ?></a></li>
                            <li><a href="<?= base_url('/view-admin-data-surat/SRT'); ?>" data-key="t-surat"><?= lang('Surat') ?></a></li>
                            <li><a href="<?= base_url('/view-admin-data-surat/ASMAN'); ?>" data-key="t-asman"><?= lang('Asman') ?></a></li>
                            <li><a href="<?= base_url('/view-admin-data-surat/ND'); ?>" data-key="t-nd"><?= lang('Nota Dinas') ?></a></li>
                            <li><a href="<?= base_url('/view-admin-data-surat/PSL'); ?>" data-key="t-proposal"><?= lang('Proposal') ?></a></li>
                            <li><a href="<?= base_url('/view-admin-data-surat/UND'); ?>" data-key="t-undangan"><?= lang('Undangan') ?></a></li>
                        </ul>
                    </li>
                    <li class="">
                        <a href="<?= base_url('/view-admin-laporan'); ?>">
                            <i data-feather="bar-chart-2"></i>
                            <span data-key="t-ui-elements"><?= lang('Laporan') ?></span>
                        </a>
                    </li>

                    <?php if (session('level') == 1) :  ?>
                        <li class="">
                            <a href="<?= base_url('/view-admin-data-panduan'); ?>">
                                <i data-feather="book"></i>
                                <span data-key="t-dashboard">
                                    <?= lang('Panduan') ?>
                                </span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="">
                            <a href="<?= base_url('/view-admin-panduan'); ?>">
                                <i data-feather="book"></i>
                                <span data-key="t-dashboard">
                                    <?= lang('Panduan') ?>
                                </span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>

            <?php if (session('level') == 2) : ?>

                <ul class="metismenu list-unstyled" id="side-menu">
                    <li class="menu-title" data-key="t-menu">
                        <?= lang('DASHBOARD') ?>
                    </li>
                    <li>
                        <a href="<?= base_url('/opd'); ?>">
                            <i data-feather="home"></i>
                            <span data-key="t-dashboard">
                                <?= lang('Penerimaan Surat') ?>
                            </span>
                        </a>
                    </li>
                    <li class="menu-title" data-key="t-menu">
                        <?= lang('DATA') ?>
                    </li>

                    <li>
                        <a href="<?= base_url('/input-data-surat'); ?>">
                            <i data-feather="mail"></i>
                            <span data-key="t-dashboard">
                                <?= lang('Input Surat') ?>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('/view-admin-data-surat'); ?>">
                            <i data-feather="list"></i>
                            <span data-key="t-dashboard">
                                <?= lang('Data Surat') ?>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('/view-admin-panduan'); ?>">
                            <i data-feather="book"></i>
                            <span data-key="t-dashboard">
                                <?= lang('Panduan') ?>
                            </span>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>

        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->