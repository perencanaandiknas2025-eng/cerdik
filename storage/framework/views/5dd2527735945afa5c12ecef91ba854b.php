

<?php $__env->startSection('title','Pengaduan | Public Pengaduan'); ?>

<?php $__env->startSection('css'); ?>
    <!-- DataTables CSS -->
    <link href="<?php echo e(asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet" />
    <link href="<?php echo e(asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')); ?>" rel="stylesheet" />
    <!-- SweetAlert2 CSS -->
    <link href="<?php echo e(asset('assets/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" />
    <style>
        .page-title-box h4 {
            color: #495057;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .page-title-box h4::before {
            content: '';
            background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
            width: 4px;
            height: 24px;
            margin-right: 12px;
            border-radius: 2px;
        }
        .stats-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            padding: 20px;
            text-align: center;
        }
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .stats-icon {
            background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin: 0 auto 15px;
            font-size: 24px;
        }
        .stats-number {
            font-size: 28px;
            font-weight: 700;
            color: #1e7e34;
            margin-bottom: 5px;
        }
        .stats-label {
            color: #6c757d;
            font-weight: 500;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
            overflow: hidden;
        }
        .table thead th {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 2px solid #1e7e34;
            color: #495057;
            font-weight: 600;
            padding: 15px;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge-custom {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        .btn-action {
            border-radius: 8px;
            margin: 0 2px;
            transition: all 0.3s ease;
        }
        .btn-action:hover {
            transform: scale(1.05);
        }
        .complaint-img {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .complaint-img:hover {
            border-color: #1e7e34;
            transform: scale(1.05);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Pengaduan</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Pengaduan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Filter Pengaduan</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="<?php echo e(route('complaints.index')); ?>" class="row g-3">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="0" <?php echo e(request('status') == '0' ? 'selected' : ''); ?>>Belum Diproses</option>
                                    <option value="process" <?php echo e(request('status') == 'process' ? 'selected' : ''); ?>>Proses</option>
                                    <option value="finished" <?php echo e(request('status') == 'finished' ? 'selected' : ''); ?>>Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">Dari Tanggal</label>
                                <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">Sampai Tanggal</label>
                                <input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="bx bx-search"></i> Filter
                                </button>
                                <a href="<?php echo e(route('complaints.index')); ?>" class="btn btn-secondary me-2">
                                    <i class="bx bx-reset"></i> Reset
                                </a>
                                <a href="<?php echo e(route('complaints.export', request()->query())); ?>" class="btn btn-success">
                                    <i class="bx bx-download"></i> Export CSV
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Success -->
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-all me-2"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bx bx-file"></i>
                    </div>
                    <div class="stats-number"><?php echo e($complaints->count()); ?></div>
                    <div class="stats-label">Total Pengaduan</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bx bx-time"></i>
                    </div>
                    <div class="stats-number"><?php echo e($complaints->where('status', '0')->count()); ?></div>
                    <div class="stats-label">Belum Diproses</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bx bx-loader"></i>
                    </div>
                    <div class="stats-number"><?php echo e($complaints->where('status', 'process')->count()); ?></div>
                    <div class="stats-label">Sedang Diproses</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bx bx-check-circle"></i>
                    </div>
                    <div class="stats-number"><?php echo e($complaints->where('status', 'finished')->count()); ?></div>
                    <div class="stats-label">Selesai</div>
                </div>
            </div>
        </div>

        <!-- Table Pengaduan -->
        <div class="row">
            <div class="col-12">
                <div class="table-card">
                    <div class="card-body">
                        <table id="datatable" class="table table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($loop->iteration); ?></td>
                                        <td>
                                            <img src="<?php echo e(asset('avatar_complaint/'.$row->photo)); ?>" 
                                                 alt="Foto Pengaduan" 
                                                 class="complaint-img" 
                                                 style="width: 80px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td><?php echo e($row->Society->name ?? 'Anonim'); ?></td>
                                        <td><?php echo e($row->Category->name ?? 'N/A'); ?></td>
                                        <td><?php echo e($row->created_at->format('d M Y H:i')); ?></td>
                                        <td>
                                            <?php if($row->status == "0"): ?>
                                                <span class="badge badge-custom bg-danger">Belum Diproses</span>
                                            <?php elseif($row->status == 'process'): ?>
                                                <span class="badge badge-custom bg-primary">Proses</span>
                                            <?php else: ?> 
                                                <span class="badge badge-custom bg-success">Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- Tombol Edit -->
                                            <a href="<?php echo e(route('complaints.edit', $row->id)); ?>" 
                                               class="btn btn-info btn-action btn-sm">
                                                <i class="bx bx-edit"></i> Edit
                                            </a>

                                            <!-- Tombol Delete -->
                                            <form action="<?php echo e(route('complaints.destroy', $row->id)); ?>" 
                                                  method="POST" 
                                                  style="display:inline"
                                                  class="delete-form">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="button" class="btn btn-danger btn-action btn-sm btn-delete">
                                                    <i class="bx bx-trash-alt"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div> <!-- card-body -->
                </div> <!-- table-card -->
            </div>
        </div> <!-- row -->

    </div> <!-- container-fluid -->
</div> <!-- page-content -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <!-- DataTables JS -->
    <script src="<?php echo e(asset('assets/libs/datatables.net/js/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>

    <!-- SweetAlert2 JS -->
    <script src="<?php echo e(asset('assets/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>

    <script>
        $(document).ready(function () {
            $('#datatable').DataTable();

            $(document).on('click', '.btn-delete', function () {
                var form = $(this).closest('form');

                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Aplikasi-Pengaduan-Masyarakat\resources\views/admin/complaints/index.blade.php ENDPATH**/ ?>