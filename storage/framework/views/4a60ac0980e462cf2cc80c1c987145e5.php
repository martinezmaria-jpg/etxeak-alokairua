

<?php $__env->startSection('edukia'); ?>
    <h1>Alokailuak</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Etxea</th>
            <th></th>
        </tr>
        <?php $__currentLoopData = $alokailuak; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($a->id); ?></td>
                <td><?php echo e($a->izena); ?></td>
                <td><?php echo e($a->etxea->helbidea); ?></td>
                <td>
                    <a href="<?php echo e(route('alokailuak.edit', $a)); ?>">Editatu</a>
                    <form method="POST" action="<?php echo e(route('alokailuak.destroy', $a)); ?>"
                          style="display:inline"
                          onsubmit="return confirm('Ziur zaude?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit">Ezabatu</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\etxeak-alokairua\resources\views/alokailuak/index.blade.php ENDPATH**/ ?>