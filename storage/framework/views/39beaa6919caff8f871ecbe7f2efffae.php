
<?php $__env->startSection('title', 'Edit Pegawai'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
    <h1 class="text-xl font-semibold text-[#7a1f2b] mb-6">Edit Data Pegawai</h1>

    <form method="POST" action="<?php echo e(route('admin.pegawai.update', $pegawai)); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('admin.pegawai._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button type="submit" class="w-full bg-[#7a1f2b] text-white rounded-lg py-2 hover:bg-[#5e1621] transition">Simpan Perubahan</button>
    </form>

    <a href="<?php echo e(route('admin.pegawai.index')); ?>" class="block text-sm text-gray-500 mt-4 hover:underline">← Kembali</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\meyra\OneDrive\Dokumen\MAGANG KEMHAN\sistem-main-updated\sistem-main\resources\views/admin/pegawai/edit.blade.php ENDPATH**/ ?>