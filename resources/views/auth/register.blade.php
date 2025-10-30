<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Styles personnalisés -->
    <style>
        /* Arrière-plan */
        body {
            background-image: url('{{ asset('images/Arrière-plan-register.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Arial', sans-serif;
        }
        .bg-card {
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .input-custom {
            background-color: rgba(255, 255, 255, 0.8);
            color: #333;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .input-custom::placeholder {
            color: #777;
        }
        .btn-primary-custom {
            background-color: #ff7043;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-primary-custom:hover {
            background-color: #e64a19;
        }
    </style>
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card bg-card p-4 w-100" style="max-width: 500px;">
            <h2 class="fw-bold text-center mb-4 text-dark">إنشاء حساب</h2>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <!-- Nom -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold text-dark">الاسم</label>
                    <input type="text" id="name" name="name" class="form-control input-custom" placeholder="الاسم">
                    <!-- هذا الكود يرجع رسالة validation -->
                    @error('name') 
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>
                <!-- Prénom -->
                <div class="mb-3">
                    <label for="lastname" class="form-label fw-bold text-dark">اللقب</label>
                    <input type="text" id="lastname" name="lastname" class="form-control input-custom" placeholder="اللقب">
                    @error('lastname')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>
                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold text-dark">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" class="form-control input-custom" placeholder="example@email.com">
                    @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>
                <!-- Mot de Passe -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-bold text-dark">كلمة السر</label>
                    <input type="password" id="password" name="password" class="form-control input-custom" placeholder="********">
                    @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>
                <!-- Confirmation du Mot de Passe -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-bold text-dark">تأكيد كلمة السر</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control input-custom" placeholder="********">
                    @error('password_confirmation')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>
                <!-- Téléphone -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-bold text-dark">الهاتف</label>
                    <input type="text" id="phone" name="phone" class="form-control input-custom" placeholder="رقم الهاتف">
                    @error('phone')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>

                <!-- Wilaya -->
                <div class="mb-3">
                    <label for="wilaya" class="form-label fw-bold text-dark">الولاية</label>
                    <select id="wilaya" name="wilaya" class="form-control input-custom">
                        <option value="">اختر الولاية</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->id }}">{{ $wilaya->ar_name }}</option>
                        @endforeach
                        @error('wilaya')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </select>
                </div>

                <!-- Commune -->
                <div class="mb-3">
                    <label for="commune" class="form-label fw-bold text-dark">البلدية</label>
                    <select name="commune_id" id="commune" class="form-control input-custom">
                        <option value="">اختر البلدية</option>
                    </select>
                    @error('commune_id')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>

                <!-- Niveau -->
                <div class="mb-3">
                    <label for="niveau" class="form-label fw-bold text-dark">الطور</label>
                    <select id="niveau" name="niveau" class="form-control input-custom">
                        <option value="" disabled selected>اختر الطور</option>
                        <option value="ابتدائي">ابتدائي</option>
                        <option value="متوسط">متوسط</option>
                        <option value="ثانوي">ثانوي</option>
                    </select>
                    @error('niveau')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>

                <div class="mb-3">
                    <label for="occupation" class="form-label fw-bold text-dark">المهنة</label>
                    <select id="occupation" name="occupation" class="form-control input-custom">
                        <option value="" disabled selected>اختر المهنة</option>
                        <option value="student">طالب</option>
                        <option value="teacher">أستاذ</option>
                    </select>
                    @error('occupation')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>

                <!-- Nom de l'établissement -->
                <div class="mb-3">
                    <label for="etablissement" class="form-label fw-bold text-dark">اسم المؤسسة</label>
                    <input type="text" id="etablissement" name="etablissement" class="form-control input-custom" placeholder="اسم المؤسسة">
                    @error('etablissement')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                </div>

                <!-- Bouton -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom">تسجيل</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script JavaScript -->
    <script>
    document.getElementById('wilaya').addEventListener('change', function () {
        const wilayaId = this.value;
        const communeelect = document.getElementById('commune');
        communeelect.disabled = true;
        communeelect.innerHTML = '<option value="">جاري تحميل البلديات...</option>'; // Message de chargement

        // Si une wilaya est sélectionnée
        if (wilayaId) {
            fetch(`/commune/${wilayaId}`)
                .then(response => response.json())
                .then(data => {
                    communeelect.disabled = false;
                    communeelect.innerHTML = '<option value="">اختر البلدية</option>'; // Réinitialiser
                    data.forEach(commune => {
                        const option = document.createElement('option');
                        option.value = commune.id;
                        option.textContent = commune.ar_name;  // assuming ar_name contains the Arabic name
                        communeelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Erreur de chargement des commune:', error);
                    communeelect.innerHTML = '<option value="">فشل تحميل البلديات</option>'; // Message d'erreur
                });
        }
    });
</script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
