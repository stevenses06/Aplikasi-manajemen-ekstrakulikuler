<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="pt-4">
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('/dashboard') ?>" aria-expanded="false">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <?php $role = (string) session()->get('role'); ?>

                <?php if ($role === 'admin'): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('/admin') ?>" aria-expanded="false">
                            <i class="mdi mdi-shield-account"></i>
                            <span class="hide-menu">Admin</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'guru'): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('/guru') ?>" aria-expanded="false">
                            <i class="mdi mdi-school"></i>
                            <span class="hide-menu">Guru/Wali</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'instruktur'): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('/instruktur') ?>" aria-expanded="false">
                            <i class="mdi mdi-clipboard-check"></i>
                            <span class="hide-menu">Instruktur</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'siswa'): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link has-arrow waves-effect waves-dark sidebar-link" href="javascript:void(0)" aria-expanded="false">
                            <i class="mdi mdi-account"></i>
                            <span class="hide-menu">Siswa</span>
                        </a>
                        <ul aria-expanded="false" class="collapse first-level">
                            <li class="sidebar-item">
                                <a href="<?= base_url('/siswa/absensi') ?>" class="sidebar-link">
                                    <i class="mdi mdi-checkbox-marked-circle-outline"></i>
                                    <span class="hide-menu">Absensi</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= base_url('/siswa/nilai') ?>" class="sidebar-link">
                                    <i class="mdi mdi-star-outline"></i>
                                    <span class="hide-menu">Nilai</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= base_url('/siswa/cetak-nilai') ?>" class="sidebar-link" target="_blank">
                                    <i class="mdi mdi-printer"></i>
                                    <span class="hide-menu">Cetak Nilai</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a href="<?= base_url('/siswa/daftar-ekskul') ?>" class="sidebar-link">
                                    <i class="mdi mdi-format-list-bulleted"></i>
                                    <span class="hide-menu">Daftar Ekskul</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?= base_url('/beranda') ?>" aria-expanded="false">
                        <i class="mdi mdi-home"></i>
                        <span class="hide-menu">Beranda</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
