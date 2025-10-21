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

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('anket.kaydet') }}">
        @csrf

        @php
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
        @endphp

        @foreach($sorular as $index => $soru)
            @php
                $fieldName = 'alan_'.($index+1);
                $errorClass = $errors->has($fieldName) ? 'is-invalid' : '';
                $oldValue = old($fieldName, '');
            @endphp

            <div class="mb-3">
                <label class="form-label">{{ $soru[0] }}</label>

                @if($soru[1] == "text" || $soru[1] == "number")
                    <input type="{{ $soru[1] }}" name="{{ $fieldName }}" class="form-control {{ $errorClass }}" value="{{ $oldValue }}">
                @elseif($soru[1] == "textarea")
                    <textarea name="{{ $fieldName }}" rows="3" class="form-control {{ $errorClass }}">{{ $oldValue }}</textarea>
                @elseif($soru[1] == "select")
                    <select name="{{ $fieldName }}" class="form-select {{ $errorClass }}">
                        <option value="">Seçiniz</option>
                        @foreach($soru[2] as $secim)
                            <option value="{{ $secim }}" {{ $oldValue == $secim ? 'selected' : '' }}>{{ $secim }}</option>
                        @endforeach
                    </select>
                @elseif($soru[1] == "radio" || $soru[1] == "checkbox")
                    <div>
                        @foreach($soru[2] as $secim)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input {{ $errorClass }}" type="{{ $soru[1] }}" name="{{ $fieldName }}{{ $soru[1]=='checkbox' ? '[]' : '' }}" value="{{ $secim }}"
                                    {{ (is_array($oldValue) && in_array($secim, $oldValue)) || $oldValue === $secim ? 'checked' : '' }}>
                                <label class="form-check-label">{{ $secim }}</label>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($errors->has($fieldName))
                    <div class="invalid-feedback">
                        {{ $errors->first($fieldName) }}
                    </div>
                @endif
            </div>
        @endforeach

        <div class="text-center">
            <button type="submit" class="btn btn-submit btn-lg">Gönder</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</b
