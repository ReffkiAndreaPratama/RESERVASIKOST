

<?php $__env->startSection('content'); ?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Total Kamar -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-bed fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Kamar</p>
                    <h6 class="mb-0"><?php echo e($totalKamar); ?></h6>
                </div>
            </div>
        </div>
        <!-- Kamar Tersedia -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-door-open fa-3x text-success"></i>
                <div class="ms-3">
                    <p class="mb-2">Kamar Tersedia</p>
                    <h6 class="mb-0"><?php echo e($kamarTersedia); ?></h6>
                </div>
            </div>
        </div>
        <!-- Kamar Terisi -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-times fa-3x text-danger"></i>
                <div class="ms-3">
                    <p class="mb-2">Kamar Terisi</p>
                    <h6 class="mb-0"><?php echo e($kamarTerisi); ?></h6>
                </div>
            </div>
        </div>
        <!-- Total Reservasi -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-calendar-check fa-3x text-warning"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Reservasi</p>
                    <h6 class="mb-0"><?php echo e($totalReservasi); ?></h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Reservasi -->
    <div class="row g-4 mt-4">
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Pending</h6>
                <p class="mb-0"><?php echo e($reservasiPending); ?></p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Selesai</h6>
                <p class="mb-0"><?php echo e($reservasiSelesai); ?></p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="bg-light rounded p-4 text-center">
                <h6>Batal</h6>
                <p class="mb-0"><?php echo e($reservasiBatal); ?></p>
            </div>
        </div>
    </div>

    <!-- 5 Reservasi Terbaru -->
    <div class="mt-5">
        <h5 class="mb-3">5 Reservasi Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>User</th>
                        <th>Kamar</th>
                        <th>Tanggal Reservasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentReservasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="text-center">
                            <td><?php echo e($res->user->name); ?></td>
                            <td><?php echo e($res->kamar->nama_kamar); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($res->tanggal_reservasi)->format('d M Y')); ?></td>
                            <td>
                                <?php if($res->status_reservasi == 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php elseif($res->status_reservasi == 'selesai'): ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Batal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada reservasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>