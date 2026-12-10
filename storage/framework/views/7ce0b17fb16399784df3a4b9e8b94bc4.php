<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('My Crops')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
    <a href="<?php echo e(route('crops.create')); ?>" class="px-4 py-2 bg-green-600 text-white rounded">
        + Add New Crop
    </a>
</div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <?php if(session('success')): ?>
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <a href="<?php echo e(route('crops.create')); ?>" class="px-4 py-2 bg-green-600 text-white rounded mb-4 inline-block">
                    + Add New Crop
                </a>

                <?php if($crops->count() == 0): ?>
                    <p>No crops added yet. Start by adding your first crop!</p>
                <?php else: ?>
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2 text-left">Name</th>
                                <th class="border p-2 text-left">Variety</th>
                                <th class="border p-2 text-left">Planting Date</th>
                                <th class="border p-2 text-left">Harvest Date</th>
                                <th class="border p-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $crops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="border p-2"><?php echo e($crop->name); ?></td>
                                    <td class="border p-2"><?php echo e($crop->variety); ?></td>
                                    <td class="border p-2"><?php echo e($crop->planting_date); ?></td>
                                    <td class="border p-2"><?php echo e($crop->harvest_date); ?></td>
                                    <td class="border p-2">
                                        <a href="<?php echo e(route('crops.show', $crop)); ?>" class="text-blue-600 mr-2">View</a>
                                        <a href="<?php echo e(route('crops.edit', $crop)); ?>" class="text-yellow-600 mr-2">Edit</a>
                                        <form method="POST" action="<?php echo e(route('crops.destroy', $crop)); ?>" class="inline-block">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-600" onclick="return confirm('Sure delete this crop?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\Acer\farmer-crop-management\resources\views/crops/index.blade.php ENDPATH**/ ?>