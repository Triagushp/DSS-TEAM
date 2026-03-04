@include('layout.head')

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      
      <!-- Sidebar -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="{{ url('/dashboard') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold ms-2">
              ApotekDiponegoro
            </span>
          </a>

          <a href="javascript:void(0);" 
             class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
          </a>
        </div>

        <div class="menu-inner-shadow"></div>
        @include('layout.sidebar')
      </aside>
      <!-- / Sidebar -->

      <!-- Layout page -->
      <div class="layout-page">
        
        <!-- Navbar -->
        @include('layout.navbar')
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">

          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
              <div class="col-12 mb-4">
                @yield('konten')
              </div>
            </div>
          </div>
          <!-- / Content -->

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
              <div class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                <div>
                  © <script>document.write(new Date().getFullYear());</script>,
                  Powered by 
                  <span class="fw-semibold text-primary">
                    ApotekDiponegoro
                  </span>
                </div>
                <div>
                  <a onclick="showAlert()" 
                     class="footer-link me-4 text-decoration-none">
                    Dokumentasi
                  </a>
                </div>
              </div>
            </div>
          </footer>

          <div class="content-backdrop fade"></div>
        </div>
        <!-- / Content wrapper -->

      </div>
      <!-- / Layout page -->

    </div>
    <!-- / Layout container -->

    <div class="layout-overlay layout-menu-toggle"></div>
    <div class="drag-target"></div>
  </div>
  <!-- / Layout wrapper -->

  <style>
    .footer-link {
      cursor: pointer;
    }
  </style>

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function showAlert() {
      Swal.fire({
        title: 'Fitur Segera Hadir!',
        text: 'Halaman dokumentasi sedang dikembangkan.',
        icon: 'info',
        confirmButtonText: 'OK',
        customClass: { confirmButton: 'btn btn-primary me-2' },
        buttonsStyling: false
      });
    }
  </script>

  <!-- Core JS -->
  <script src="{{ asset('assetsadmin/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/node-waves/node-waves.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/hammer/hammer.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/i18n/i18n.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/typeahead-js/typeahead.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/js/menu.js') }}"></script>

  <!-- Vendors JS -->
  <script src="{{ asset('assetsadmin/vendor/libs/swiper/swiper.js') }}"></script>
  <script src="{{ asset('assetsadmin/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

  <!-- Main JS -->
  <script src="{{ asset('assetsadmin/js/main.js') }}"></script>

</body>
</html>