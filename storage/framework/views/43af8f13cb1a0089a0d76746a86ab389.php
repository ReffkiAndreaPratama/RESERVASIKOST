

<?php $__env->startSection('content'); ?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Daftar Kamar -->
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-bed me-2"></i> Kamar
                    </h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>#</th>
                                <th>Nama Kamar</th>
                                <th>Harga</th>
                                <th>Fasilitas</th>
                                <th>Kapasitas</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $kamars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td class="fw-semibold text-start ps-3"><?php echo e($item->nama_kamar); ?></td>
                                    <td>Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></td>
                                    <td><?php echo e($item->fasilitas); ?></td>
                                    <td><?php echo e($item->kapasitas); ?></td>
                                    <td><?php echo e($item->keterangan); ?></td>
                                    <td>
                                        <?php if($item->status == 'tersedia'): ?>
                                            <span class="badge bg-success px-3 py-2">Tersedia</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger px-3 py-2">Terisi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item->status == 'tersedia'): ?>
                                            <a href="<?php echo e(route('reservasi.create', $item->id)); ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus me-1"></i> Reservasi
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-muted py-3">Belum ada data kamar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/kamar/index.blade.php ENDPATH**/ ?>