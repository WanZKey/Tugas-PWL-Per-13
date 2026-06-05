<?php if (isset($component)) { $__componentOriginal1f9e5f64f242295036c059d9dc1c375c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f9e5f64f242295036c059d9dc1c375c = $attributes; } ?>
<?php $component = App\View\Components\Layout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e($title); ?> <?php $__env->endSlot(); ?>

    <div class="bg-gray-800/30 border border-white/5 rounded-xl p-8 shadow-2xl">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang!</h2>
        <p class="text-gray-400 mb-6">Halo, Perkenalkan nama saya Riduan. Selamat datang di website sederhana saya.</p>
        
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="p-4 bg-gray-900/50 rounded-lg border border-white/5">
                <h3 class="font-semibold text-indigo-400">Home</h3>
                <p class="text-sm text-gray-500 mt-1">Halaman utama informasi profil.</p>
            </div>
            <div class="p-4 bg-gray-900/50 rounded-lg border border-white/5">
                <h3 class="font-semibold text-indigo-400">About</h3>
                <p class="text-sm text-gray-500 mt-1">Pelajari lebih lanjut tentang saya.</p>
            </div>
            <div class="p-4 bg-gray-900/50 rounded-lg border border-white/5">
                <h3 class="font-semibold text-indigo-400">Gallery</h3>
                <p class="text-sm text-gray-500 mt-1">Koleksi foto dan portofolio proyek.</p>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f9e5f64f242295036c059d9dc1c375c)): ?>
<?php $attributes = $__attributesOriginal1f9e5f64f242295036c059d9dc1c375c; ?>
<?php unset($__attributesOriginal1f9e5f64f242295036c059d9dc1c375c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f9e5f64f242295036c059d9dc1c375c)): ?>
<?php $component = $__componentOriginal1f9e5f64f242295036c059d9dc1c375c; ?>
<?php unset($__componentOriginal1f9e5f64f242295036c059d9dc1c375c); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\wanz-per12\resources\views/index.blade.php ENDPATH**/ ?>