<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Info Akun -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 flex flex-col items-center text-center">
        <img src="https://i.pravatar.cc/150?u=<?php echo e($user->id); ?>" 
             class="w-24 h-24 rounded-full border-4 border-indigo-600 mb-4" 
             alt="Avatar">
        <h3 class="text-2xl font-semibold text-gray-900 dark:text-white"><?php echo e($user->name); ?></h3>
        <p class="text-gray-600 dark:text-gray-300"><?php echo e($user->email); ?></p>
    </div>

    <!-- Update Profil -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">📝 Update Informasi Akun</h4>
        <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <!-- Update Password -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🔐 Ganti Password</h4>
        <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <!-- Hapus Akun -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border-2 border-red-600">
        <h4 class="text-lg font-semibold text-red-600 mb-4">⚠️ Hapus Akun</h4>
        <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\si-reservasi-kos\resources\views/profile/edit.blade.php ENDPATH**/ ?>