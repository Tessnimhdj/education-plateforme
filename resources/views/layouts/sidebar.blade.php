<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="./index.html" class="brand-link">
      <!--begin::Brand Image-->
      <img
        src="../../dist/assets/img/AdminLTELogo.png"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow" />
      <!--end::Brand Image-->

    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">



        <!-- جزء يظهر فقط للأدمن -->
        @if(auth()->user() && auth()->user()->hasRole('admin'))
        <li class="nav-item">
          <a href="{{ route('admin.users.index') }}" class="nav-link">
            <i class="nav-icon bi bi-palette"></i>
            <p>قائمة الأعضاء</p>
          </a>
        </li> 
        

        @endif


        <!-- جزء يظهر فقط للمستخدمين العاديين -->
        @if(auth()->user() && !auth()->user()->hasRole('admin'))
        <li class="nav-item">
          <a href="{{ route('user.courses') }}" class="nav-link">
            <i class="nav-icon bi bi-journal-text"></i>
            <p>دوراتي</p>
          </a>
        </li>
        @endif


        <!-- جزء مشترك بين الجميع -->
        <li class="nav-item">
          <a href="{{ route('user.profile') }}" class="nav-link">
            <i class="nav-icon bi bi-person-fill"></i>
            <p>الملف الشخصي</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('settings') }}" class="nav-link">
            <i class="nav-icon bi bi-gear-fill"></i>
            <p>الإعدادات</p>
          </a>
        </li>
      </ul>
      <div>
        <!-- Bouton de déconnexion -->
        <a href="#"
          class="btn btn-danger w-100"
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
        </a>
        <!-- Formulaire de déconnexion caché -->
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
          @csrf
        </form>
      </div>






      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>