@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
@endphp

<ul class="menu-inner py-1">

  <!-- ================= DASHBOARD ================= -->
  <li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-smart-home"></i>
      <div>Dashboard</div>
    </a>
  </li>

  @if ($user && strtolower($user->role) == 'admin')

    <!-- ================= MANAJEMEN DATA ================= -->
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Manajemen Data</span>
    </li>

    <!-- Data Training -->
    <li class="menu-item {{ Request::is('admin/training*') ? 'active' : '' }}">
      <a href="{{ route('admin.training.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-database"></i>
        <div>Data Training</div>
      </a>
    </li>

    <!-- Data Testing -->
    <li class="menu-item {{ Request::is('admin/testing') ? 'active' : '' }}">
      <a href="{{ route('admin.testing.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-clipboard-check"></i>
        <div>Data Testing</div>
      </a>
    </li>

    <!-- ================= PENGUJIAN METODE ================= -->
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Pengujian Metode</span>
    </li>

    <!-- Uji SVM -->
    <li class="menu-item {{ Request::is('admin/testing/svm*') ? 'active' : '' }}">
      <a href="{{ route('admin.testing.svm') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-chart-line"></i>
        <div>Uji SVM</div>
      </a>
    </li>

    <!-- Uji Naive Bayes -->
    <li class="menu-item {{ Request::is('admin/testing/nbc*') ? 'active' : '' }}">
      <a href="{{ route('admin.testing.nbc') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-chart-bar"></i>
        <div>Uji Naive Bayes</div>
      </a>
    </li>

    <!-- Perbandingan Metode -->
    <li class="menu-item {{ Request::is('admin/testing/perbandingan*') ? 'active' : '' }}">
      <a href="{{ route('admin.testing.perbandingan') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-git-compare"></i>
        <div>Perbandingan Metode</div>
      </a>
    </li>

    <!-- Evaluasi & Confusion Matrix -->
    <li class="menu-item {{ Request::is('admin/testing/evaluasi*') ? 'active' : '' }}">
      <a href="{{ route('admin.testing.evaluasi') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-math-function"></i>
        <div>Evaluasi & Confusion Matrix</div>
      </a>
    </li>

  @endif


  <!-- ================= MENU USER ================= -->
  @if ($user && strtolower($user->role) == 'user')

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Hasil Klasifikasi</span>
    </li>

    <li class="menu-item {{ Request::is('dashboard/user') ? 'active' : '' }}">
      <a href="{{ route('dashboard.user') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-report-search"></i>
        <div>Lihat Hasil</div>
      </a>
    </li>

  @endif

</ul>