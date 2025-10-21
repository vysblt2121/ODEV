<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İş Başvuru Formu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0D1B2A;
            color: white;
            padding: 40px 20px;
        }
        h1 {
            margin-bottom: 30px;
            text-align: center;
        }
        .form-control.is-invalid, .form-select.is-invalid, .form-check-input.is-invalid {
            border-color: #FF6347;
            background-color: #2A2F3A;
            color: white;
        }
        .invalid-feedback {
            display: block;
            color: #FF6347;
        }
        .btn-submit {
            background-color: #FFD700;
            color: black;
            font-weight: bold;
        }
        .btn-submit:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>İş Başvuru Formu</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success text-center">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('anket.kaydet')); ?>">
        <?php echo csrf_field(); ?>

        <?php
            $sorular = [
                ["Adınız Soyadınız", "text"],
                ["E-posta", "text"],
                ["Telefon Numarası", "text"],
                ["Yaşınız", "number"],
                ["Cinsiyet", "radio", ["Erkek","Kadın","Diğer"]],
                ["Adresiniz", "textarea"],
                ["LinkedIn Profiliniz", "text"],
                ["Github Profiliniz", "text"],
                ["Portfolyo Linki", "text"],
                ["Hangi pozisyon için başvuruyorsunuz?", "select", ["Frontend","Backend","Fullstack","DevOps","Diğer"]],
                ["Programlama Dilleri", "checkbox", ["PHP","JavaScript","Python","Java","C#","Diğer"]],
                ["Frontend Framework", "checkbox", ["React","Vue","Angular","Svelte"]],
                ["Backend Framework", "checkbox", ["Laravel","Symfony","Django","Express","Spring"]],
                ["Veri Tabanı Tecrübesi", "checkbox", ["MySQL","PostgreSQL","MongoDB","SQLite","Diğer"]],
                ["Haftada Kaç Saat Kod Yazıyorsunuz?", "number"],
                ["Haftada Kaç Saat Debugging Yapıyorsunuz?", "number"],
                ["TDD Deneyiminiz", "radio", ["Hiç","Az","Orta","İyi"]],
                ["Versiyon Kontrol Deneyiminiz", "radio", ["Hiç","Az","Orta","İyi"]],
                ["CI/CD Deneyiminiz", "radio", ["Evet","Hayır"]],
                ["Docker Kullanıyor musunuz?", "radio", ["Evet","Hayır"]],
                ["Kubernetes Kullanıyor musunuz?", "radio", ["Evet","Hayır"]],
                ["Bulut Servisleri Deneyiminiz", "checkbox", ["AWS","Azure","GCP","Hiçbiri"]],
                ["Tercih Ettiğiniz IDE", "select", ["VS Code","PhpStorm","IntelliJ","Sublime","Vim/Neovim","Diğer"]],
                ["Haftada Kaç Saat Open-Source Katkı Sağlıyorsunuz?", "number"],
                ["Haftada Kaç Saat Eğitim / Kurs İzliyorsunuz?", "number"],
                ["Favori Code Editor Eklentiniz", "checkbox", ["Prettier","ESLint","Php CS Fixer","Diğer"]],
                ["Haftada Kaç Saat Refactoring Yapıyorsunuz?", "number"],
                ["Favori Debug Tool", "select", ["Xdebug","Chrome DevTools","VS Code Debugger","Diğer"]],
                ["Mobil Geliştirme Deneyimi", "radio", ["Evet","Hayır"]],
                ["Haftada Kaç Saat Toplantıya Katılıyorsunuz?", "number"],
                ["Haftada Kaç Saat Oyun Oynuyorsunuz?", "number"],
                ["Side Project Deneyimi", "radio", ["Evet","Hayır"]],
                ["Open-Source Katkı Deneyimi", "radio", ["Evet","Hayır"]],
                ["Hobileriniz", "textarea"],
                ["Referanslarınız", "textarea"],
                ["Github Yıldız Sayınız", "number"],
                ["LinkedIn Bağlantılarınız", "number"],
                ["Yabancı Dil Bilgisi", "select", ["Hiç","Başlangıç","Orta","İyi","Akıcı"]],
                ["Alınabilecek En Yüksek Pozisyon Tercihi", "select", ["Junior","Mid-level","Senior","Lead"]],
                ["Eklemek İstediğiniz Notlar", "textarea"]
            ];
        ?>

        <?php $__currentLoopData = $sorular; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $soru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $fieldName = 'alan_'.($index+1);
                $errorClass = $errors->has($fieldName) ? 'is-invalid' : '';
                $oldValue = old($fieldName, '');
            ?>

            <div class="mb-3">
                <label class="form-label"><?php echo e($soru[0]); ?></label>

                <?php if($soru[1] == "text" || $soru[1] == "number"): ?>
                    <input type="<?php echo e($soru[1]); ?>" name="<?php echo e($fieldName); ?>" class="form-control <?php echo e($errorClass); ?>" value="<?php echo e($oldValue); ?>">
                <?php elseif($soru[1] == "textarea"): ?>
                    <textarea name="<?php echo e($fieldName); ?>" rows="3" class="form-control <?php echo e($errorClass); ?>"><?php echo e($oldValue); ?></textarea>
                <?php elseif($soru[1] == "select"): ?>
                    <select name="<?php echo e($fieldName); ?>" class="form-select <?php echo e($errorClass); ?>">
                        <option value="">Seçiniz</option>
                        <?php $__currentLoopData = $soru[2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($secim); ?>" <?php echo e($oldValue == $secim ? 'selected' : ''); ?>><?php echo e($secim); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php elseif($soru[1] == "radio" || $soru[1] == "checkbox"): ?>
                    <div>
                        <?php $__currentLoopData = $soru[2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input <?php echo e($errorClass); ?>" type="<?php echo e($soru[1]); ?>" name="<?php echo e($fieldName); ?><?php echo e($soru[1]=='checkbox' ? '[]' : ''); ?>" value="<?php echo e($secim); ?>"
                                    <?php echo e((is_array($oldValue) && in_array($secim, $oldValue)) || $oldValue === $secim ? 'checked' : ''); ?>>
                                <label class="form-check-label"><?php echo e($secim); ?></label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php if($errors->has($fieldName)): ?>
                    <div class="invalid-feedback">
                        <?php echo e($errors->first($fieldName)); ?>

                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="text-center">
            <button type="submit" class="btn btn-submit btn-lg">Gönder</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\msi\OneDrive\Desktop\veyselfiratbulut018\resources\views/anket.blade.php ENDPATH**/ ?>