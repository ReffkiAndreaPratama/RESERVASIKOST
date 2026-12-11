<!-- resources/views/admin/profile/edit.blade.php -->


<?php $__env->startSection('title', 'Profil Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="container p-4">
    <h2 class="mb-4 text-dark">Profil Admin</h2>

    <!-- Info Akun -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body d-flex align-items-center">
            <img src="https://i.pravatar.cc/150?u=<?php echo e($user->id); ?>" alt="Avatar" class="rounded-circle me-3" width="80" height="80">
            <div>
                <h5 class="card-title mb-1 text-dark"><?php echo e($user->name); ?></h5>
                <p class="card-text text-secondary mb-0"><?php echo e($user->email); ?></p>
            </div>
        </div>
    </div>

    <!-- Update Profil -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark">Update Informasi Akun</h5>
        </div>
        <div class="card-body">
            <?php echo $__env->make('admin.profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <!-- Update Password -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0 text-dark">Ganti Password</h5>
        </div>
        <div class="card-body">
            <?php echo $__env->make('admin.profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <!-- Hapus Akun -->
    <div class="card mb-4 shadow-sm border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Hapus Akun</h5>
        </div>
        <div class="card-body">
            <?php echo $__env->make('admin.profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/admin/profile/edit.blade.php ENDPATH**/ ?>