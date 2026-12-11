

<?php $__env->startSection('content'); ?>
<!-- Konten Reservasi User -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-calendar-check me-2"></i> Daftar Reservasi Saya
                    </h5>
                </div>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>#</th>
                                <th>Nama Kamar</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $reservasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td class="fw-semibold text-start ps-3"><?php echo e($item->kamar->nama_kamar ?? '-'); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y')); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y')); ?></td>
                                    <td>
                                        <?php if($item->status_reservasi === 'pending'): ?>
                                            <span class="badge bg-warning px-3 py-2">Menunggu</span>
                                        <?php elseif($item->status_reservasi === 'disetujui'): ?>
                                            <span class="badge bg-success px-3 py-2">Disetujui</span>
                                        <?php elseif($item->status_reservasi === 'batal'): ?>
                                            <span class="badge bg-danger px-3 py-2">Dibatalkan</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary px-3 py-2">Tidak diketahui</span>
                                        <?php endif; ?>
                                    </td>


                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <?php if($item->status_reservasi === 'pending'): ?>
                                                <form action="<?php echo e(route('reservasi.batal', $item->id)); ?>" method="POST" onsubmit="return confirm('Batalkan reservasi ini?');">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm me-2">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-sm me-2" disabled>
                                                    <i class="fa fa-ban"></i>
                                                </button>
                                            <?php endif; ?>

                                            <a href="<?php echo e(route('reservasi.create', $item->kamar->id)); ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-muted py-3">
                                        <i class="fa fa-info-circle me-1"></i> Belum ada data reservasi.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- /Konten Reservasi User -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/reservasi/index.blade.php ENDPATH**/ ?>