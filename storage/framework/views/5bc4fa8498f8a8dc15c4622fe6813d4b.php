

<?php $__env->startSection('content'); ?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded shadow-sm p-4">
                
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-bed me-2"></i> Edit Kamar
                    </h5>
                    <a href="<?php echo e(route('admin.kamar.index')); ?>" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                
                <form action="<?php echo e(route('admin.kamar.update', $kamar->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="mb-3">
                        <label for="nama_kamar" class="form-label">Nama Kamar</label>
                        <input type="text" name="nama_kamar" id="nama_kamar" class="form-control" value="<?php echo e(old('nama_kamar', $kamar->nama_kamar)); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" name="harga" id="harga" class="form-control" value="<?php echo e(old('harga', $kamar->harga)); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <input type="text" name="fasilitas" id="fasilitas" class="form-control" value="<?php echo e(old('fasilitas', $kamar->fasilitas)); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas</label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control" value="<?php echo e(old('kapasitas', $kamar->kapasitas)); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"><?php echo e(old('keterangan', $kamar->keterangan)); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="tersedia" <?php echo e($kamar->status == 'tersedia' ? 'selected' : ''); ?>>Tersedia</option>
                            <option value="terisi" <?php echo e($kamar->status == 'terisi' ? 'selected' : ''); ?>>Terisi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Update Kamar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/admin/kamar/edit.blade.php ENDPATH**/ ?>