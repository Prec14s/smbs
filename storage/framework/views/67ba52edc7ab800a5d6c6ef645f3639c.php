<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SMBS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#F6F7F3] min-h-screen flex items-center justify-center px-4 font-body">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-[#14301F] flex items-center justify-center text-xl mx-auto mb-4 shadow-card">🌿</div>
            <h1 class="font-display text-2xl text-[#22291F]">SMBS</h1>
            <p class="text-sm text-[#5B6459] mt-1">Sistem Manajemen Bank Sampah</p>
        </div>

        <div class="pixel-card p-7">
            <?php if($errors->any()): ?>
                <div class="border border-[#F0C6C4] bg-[#FBEAEA] text-[#B3413E] rounded-lg px-3.5 py-2.5 mb-4 text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="label-pixel">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="input-pixel" placeholder="nama@smbs.test" required autofocus>
                </div>
                <div>
                    <label class="label-pixel">Password</label>
                    <input type="password" name="password" class="input-pixel" placeholder="••••••••" required>
                </div>
                <label class="flex items-center gap-2 text-sm text-[#5B6459]">
                    <input type="checkbox" name="remember" class="rounded accent-[#1F5C43]">
                    Ingat saya
                </label>
                <button type="submit" class="btn-pixel w-full text-center">Masuk</button>
            </form>
        </div>
        <p class="text-center text-xs text-[#8A9385] mt-6">© <?php echo e(date('Y')); ?> SMBS · Sistem Manajemen Bank Sampah</p>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\SMBS\resources\views/auth/login.blade.php ENDPATH**/ ?>