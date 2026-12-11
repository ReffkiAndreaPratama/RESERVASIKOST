

<?php $__env->startSection('content'); ?>
<!-- Form Tambah Reservasi -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-calendar-plus me-2"></i> Tambah Reservasi
                    </h5>
                    <a href="<?php echo e(route('admin.reservasi.index')); ?>" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                
                <form action="<?php echo e(route('admin.reservasi.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Nama User</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="" selected disabled>-- Pilih User --</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>" <?php echo e(old('user_id') == $user->id ? 'selected' : ''); ?>>
                                    <?php echo e($user->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kamar_id" class="form-label">Nama Kamar</label>
                        <select name="kamar_id" id="kamar_id" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Kamar --</option>
                            <?php $__currentLoopData = $kamar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" <?php echo e(old('kamar_id') == $k->id ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama_kamar); ?> (<?php echo e($k->status == 'tersedia' ? 'Tersedia' : 'Terisi'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_reservasi" class="form-label">Tanggal Reservasi</label>
                        <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" class="form-control" value="<?php echo e(old('tanggal_reservasi')); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="status_reservasi" class="form-label">Status Reservasi</label>
                        <select name="status_reservasi" id="status_reservasi" class="form-select" required>
                            <option value="pending" <?php echo e(old('status_reservasi') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="selesai" <?php echo e(old('status_reservasi') == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                            <option value="batal" <?php echo e(old('status_reservasi') == 'batal' ? 'selected' : ''); ?>>Batal</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Simpan Reservasi
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- /Form Tambah Reservasi -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/admin/reservasi/create.blade.php ENDPATH**/ ?>