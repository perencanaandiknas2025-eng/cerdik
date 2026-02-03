<!doctype html>
<html lang="en">
    
    <?php echo $__env->make('admin.partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <body data-sidebar="dark">
        <div id="layout-wrapper">
            <?php echo $__env->make('admin.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <div class="vertical-menu">
                <div data-simplebar class="h-100">
                    <div id="sidebar-menu">
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <div class="text-center mb-3">
                                <img src="<?php echo e(asset('assets/images/logo_sistem.png')); ?>" alt="Logo Sistem" style="width: 80px; height: auto;">
                            </div>
                            <li class="menu-title" key="t-menu">Main Menu</li>
                            <li>
                                <a href="<?php echo e(route('dashboard.index')); ?>" class="waves-effect">
                                    <i class="bx bx-home-circle"></i>
                                    <span key="t-dashboard">Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('complaints.index')); ?>" class="waves-effect">
                                    <i class="bx bx-volume-low"></i>
                                    <span key="t-transactions">Pengaduan</span>
                                </a>
                            </li>

                            <?php if(Auth::user()->level_id == '1'): ?>
                            <li>
                                <a href="<?php echo e(route('society.index')); ?>" class="waves-effect">
                                    <i class="bx bxs-user-badge"></i>
                                    <span key="t-transactions">Masyarakat</span>
                                </a>
                            </li>
                            
                            <li class="menu-title" key="t-menu">Administrator</li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bxs-user-detail"></i>
                                    <span key="t-crypto">Manajemen User</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="<?php echo e(route('users.create')); ?>" key="t-wallet">Tambah User</a></li>
                                    <li><a href="<?php echo e(route('users.index')); ?>" key="t-buy">Daftar User</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="<?php echo e(url('admin/report/day')); ?>" class="waves-effect">
                                    <i class="bx bx-tone"></i>
                                    <span key="t-transactions">Laporan</span>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="main-content">
                <div class="page-content">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>

                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <script>document.write(new Date().getFullYear())</script> © Layanan Pengaduan Masyarakat.
                            </div>
                            <div class="col-sm-6">
                                <div class="text-sm-end d-none d-sm-block">
                                    Dinas Pendidikan
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <div class="rightbar-overlay"></div>
        
        
        <?php echo $__env->make('admin.partials.script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->yieldPushContent('script'); ?>
    </body>
</html><?php /**PATH C:\laragon\www\Aplikasi-Pengaduan-Masyarakat\resources\views/admin/layouts/main.blade.php ENDPATH**/ ?>