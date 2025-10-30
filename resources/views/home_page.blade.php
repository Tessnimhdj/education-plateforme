<!DOCTYPE html>
<html   lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : ' ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الصفحة الرئيسية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
    font-family: 'Tajawal', sans-serif;
    background-image: url("{{ asset('images/fond.jpg') }}");
    background-size: cover; /* لضبط حجم الخلفية */
    background-position: center; /* لضبط تمركز الخلفية */
    background-attachment: fixed; /* لجعل الخلفية ثابتة أثناء التمرير */
    color: #333;}

    .navbar {
      height: 80px; /* يمكنك تغيير هذه القيمة حسب الارتفاع الذي تريده */
    padding-top: 5;  /* إزالة المسافة من الأعلى */
    padding-bottom: 5;  /* إزالة المسافة من الأسفل */
    }
    .navbar .nav-link {
      color: #007bff !important; /* النص باللون الأبيض */
    }
    .navbar-brand img {
      border: 2px solid #fff;
    }
    .btn-primary {
      background-color: #007bff; /* أزرق سماوي للأزرار */
      border-color: #007bff;
      color: #ffffff !important; /* لون النص أبيض */

     
    }
    .btn-primary:hover {
      background-color: #0056b3; /* أزرق داكن عند التحويم */
    }
    .bg-primary {
      background-color: #0069d9 !important; /* أزرق متوسط للـ Hero */
    }
    .footer {
      background-color: #343a40; /* رمادي داكن */
      color: #fff; /* نص أبيض */
    }
    .footer a {
      color: #007bff; /* أزرق سماوي للروابط */
    }
    .footer a:hover {
      color: #0056b3; /* لون أغمق عند التحويم */
    }
    .card {
      border: none;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* ظل خفيف للبطاقات */
    }
    .card .btn {
      background-color: #007bff;
      border-color: #007bff;
    }
    .card .btn:hover {
      background-color: #0056b3;
    }
    .social-icons a {
      color: #007bff;
    }
    .social-icons a:hover {
      color: #0056b3;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light ">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="rounded-circle" style="height: 120px; width: 120px; object-fit: cover;">
      </a>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#">{{ __('home.navbar.home') }}</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ __('home.navbar.stages') }}
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#">{{ __('home.navbar.primary') }}</a></li>
              <li><a class="dropdown-item" href="#">{{ __('home.navbar.middle') }}</a></li>
              <li><a class="dropdown-item" href="#">{{ __('home.navbar.secondary') }}</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">{{ __('home.navbar.contact') }}</a>
          </li>
        </ul>

        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="btn btn-primary text-white" href="{{ route('login') }}" style="margin-right: 5px;">{{ __('home.navbar.login') }}</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-primary text-white" href="{{ route('register') }}" style="margin-right: 5px;">{{ __('home.navbar.register') }}</a>
          </li>
          <li class="nav-item dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              🌍 {{ strtoupper(app()->getLocale()) }}
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('switchLang', 'ar') }}">{{ __('home.navbar.switch_ar') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('switchLang', 'en') }}">{{ __('home.navbar.switch_en') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('switchLang', 'fr') }}">{{ __('home.navbar.switch_fr') }}</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="bg-primary text-white text-center py-5">
    <div class="container">
      <h1 class="display-4">{{ __('home.hero.title') }}</h1>
      <p class="lead">{{ __('home.hero.description') }}</p>
      <a href="#" class="btn btn-light btn-lg">{{ __('home.hero.start_now') }}</a>
    </div>
  </header>

  <!-- Content Sections -->
  <div class="container my-5">
    <!-- قسم المواد التعليمية -->
    <section id="courses" class="mb-5">
      <h2 class="text-center mb-4">{{ __('home.courses.title') }}</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title">{{ __('home.courses.primary.title') }}</h5>
              <p class="card-text">{{ __('home.courses.primary.description') }}</p>
              <a href="#" class="btn btn-primary">{{ __('home.courses.primary.browse') }}</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title">{{ __('home.courses.middle.title') }}</h5>
              <p class="card-text">{{ __('home.courses.middle.description') }}</p>
              <a href="#" class="btn btn-primary">{{ __('home.courses.middle.browse') }}</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title">{{ __('home.courses.secondary.title') }}</h5>
              <p class="card-text">{{ __('home.courses.secondary.description') }}</p>
              <a href="#" class="btn btn-primary">{{ __('home.courses.secondary.browse') }}</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- قسم الإحصائيات -->
    <section id="stats" class="text-center my-5">
      <h2 class="mb-4">{{ __('home.stats.title') }}</h2>
      <div class="row">
        <div class="col-md-4">
          <h3>100+</h3>
          <p>{{ __('home.stats.courses') }}</p>
        </div>
        <div class="col-md-4">
          <h3>5000+</h3>
          <p>{{ __('home.stats.students') }}</p>
        </div>
        <div class="col-md-4">
          <h3>200+</h3>
          <p>{{ __('home.stats.teachers') }}</p>
        </div>
      </div>
    </section>

    <!-- قسم اتصل بنا -->
    <section id="contact" class="bg-light py-5">
      <div class="container">
        <h2 class="text-center mb-4">{{ __('home.contact.title') }}</h2>
        <p class="text-center">{{ __('home.contact.description') }}</p>
        <form>
          <div class="mb-3">
            <label for="name" class="form-label">{{ __('home.contact.name') }}</label>
            <input type="text" class="form-control" id="name" placeholder="{{ __('home.contact.name') }}">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">{{ __('home.contact.email') }}</label>
            <input type="email" class="form-control" id="email" placeholder="{{ __('home.contact.email') }}">
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">{{ __('home.contact.message') }}</label>
            <textarea class="form-control" id="message" rows="5" placeholder="{{ __('home.contact.message') }}"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">{{ __('home.contact.send') }}</button>
        </form>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light py-5">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-3">
          <h5>{{ __('home.footer.about') }}</h5>
          <p>{{ __('home.footer.about') }}</p>
        </div>

        <div class="col-md-4 mb-3">
          <h5>{{ __('home.footer.quick_links') }}</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-light text-decoration-none">{{ __('home.navbar.home') }}</a></li>
            <li><a href="#courses" class="text-light text-decoration-none">{{ __('home.courses.title') }}</a></li>
            <li><a href="#stats" class="text-light text-decoration-none">{{ __('home.stats.title') }}</a></li>
            <li><a href="#contact" class="text-light text-decoration-none">{{ __('home.navbar.contact') }}</a></li>
          </ul>
        </div>

        <div class="col-md-4 mb-3">
          <h5>{{ __('home.footer.contact_info') }}</h5>
          <ul class="list-unstyled">
            <li><span>{{ __('home.footer.email') }}:</span> thadjredjem@gmail.com</li>
            <li><span>{{ __('home.footer.phone') }}:</span> +213 0675192165</li>
            <li><span>{{ __('home.footer.address') }}:</span> حي النخيل، بلدية البليدة، ولاية البليدة</li>
          </ul>
        </div>
      </div>
      <hr class="border-light">
      <div class="text-center">
        <p class="mb-0">{{ __('home.footer.rights') }}</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


