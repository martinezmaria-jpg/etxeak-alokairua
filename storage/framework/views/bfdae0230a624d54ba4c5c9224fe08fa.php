

<?php $__env->startSection('edukia'); ?>
    <h1>Etxea editatu</h1>

    <?php if($errors->any()): ?>
        <div class="errors">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('etxeak.update', $etxea)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <p>
            <label>Helbidea<br>
                <input type="text" name="helbidea" value="<?php echo e(old('helbidea', $etxea->helbidea)); ?>">
            </label>
        </p>
        <p>
            <label>Logela kopurua<br>
                <input type="number" name="logela_kopurua" value="<?php echo e(old('logela_kopurua', $etxea->logela_kopurua)); ?>">
            </label>
        </p>
        <p>
            <label>Eraikuntza urtea<br>
                <input type="number" name="eraikuntza_urtea" value="<?php echo e(old('eraikuntza_urtea', $etxea->eraikuntza_urtea)); ?>">
            </label>
        </p>

        <button type="submit">Gorde</button>
        <a href="<?php echo e(route('etxeak.index')); ?>">Utzi</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\etxeak-alokairua\resources\views/etxeak/edit.blade.php ENDPATH**/ ?>