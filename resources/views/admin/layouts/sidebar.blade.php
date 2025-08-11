  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <div class="text-center logo-container mt-1 brand-link">
          <h3 class="logo-title u-text u-text-palette-1-base u-font-montserrat u-text-2 m-0"
              style="font-weight: 700; font-size: 2.2rem; color:white">
              My <span style="color: white;">Blog</span>
          </h3>
      </div>

      <!-- Sidebar -->
      <div class="sidebar">
          <!-- Sidebar user panel (optional) -->
          {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
              <div class="image">
                  <img @if (auth()->user()->gambar)
                  src="{{ asset('storage/' . auth()->user()->gambar) }}"
              @else
                  src="/admin_assets/dist/img/default-pict.png"
                  class="img-circle" alt="User Image" style="width: 50px">
              </div>
              <div class="info">
                  <a href="/admin/profile" class="d-block" style="text-decoration: none;">User</a>
              </div>
          </div> --}}

          <!-- Sidebar Menu -->
          <nav class="mt-2">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                  data-accordion="false">
                  <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                  <li class="nav-item">
                      <a href="/admin" class="nav-link {{ Request::is('admin') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-bars"></i>
                          <p>
                              Dashboard
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="/admin/posts" class="nav-link {{ Request::is('admin/posts') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-file-alt"></i>
                          <p>
                              Posts
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="/admin/categories"
                          class="nav-link {{ Request::is('admin/categories') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-folder-open"></i>
                          <p>
                              Categories
                          </p>
                      </a>
                  </li>
                  {{-- <li class="nav-item">
                      <a href="/admin/messages" class="nav-link {{ Request::is('admin/messages') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-envelope"></i>
                          <p>
                              Message
                          </p>
                      </a>
                  </li> --}}
              </ul>
          </nav>
          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>
