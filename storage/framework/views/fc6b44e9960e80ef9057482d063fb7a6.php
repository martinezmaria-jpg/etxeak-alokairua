

<?php $__env->startSection('edukia'); ?>
    <h1>Etxeak</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Helbidea</th>
            <th>Logela kopurua</th>
            <th>Eraikuntza urtea</th>
            <th></th>
        </tr>
        <?php $__currentLoopData = $etxeak; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($e->id); ?></td>
                <td><?php echo e($e->helbidea); ?></td>
                <td><?php echo e($e->logela_kopurua); ?></td>
                <td><?php echo e($e->eraikuntza_urtea); ?></td>
                <td><a href="<?php echo e(route('etxeak.edit', $e)); ?>">Editatu</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\etxeak-alokairua\resources\views/etxeak/index.blade.php ENDPATH**/ ?>