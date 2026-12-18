<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Etxeak</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        nav { margin-bottom: 1.5rem; }
        nav a { margin-right: 1rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; }
        th { background: #f2f2f2; }
        .ok { background: #d4edda; padding: .5rem; margin-bottom: 1rem; }
        .errors { background: #f8d7da; padding: .5rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <nav>
        <a href="<?php echo e(route('etxeak.index')); ?>">Etxeak</a>
        <a href="<?php echo e(route('alokailuak.index')); ?>">Alokailuak</a>
    </nav>

    <?php if(session('ok')): ?>
        <div class="ok"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('edukia'); ?>
</body>
</html><?php /**PATH C:\laragon\www\etxeak-alokairua\resources\views/layouts/app.blade.php ENDPATH**/ ?>