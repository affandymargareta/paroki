    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div style="height: 100px; margin: 40px;">
            <a href="index.html">
                <img src="{{ asset('images/paroki.png') }}" alt="Logo Paroki" width="150" height="150">
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

            <ul class="menu-inner py-1">
              <!-- Dashboards -->
              <!-- Layouts -->
              <!-- e-commerce-app menu start -->
              <li class="menu-item active open">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <i class="menu-icon tf-icons bx bx-home-smile"></i>
                  <div class="text-truncate" data-i18n="Dashboards">Paroki Tebet</div>
                  <span class="badge rounded-pill bg-danger ms-auto">5</span>
                </a>
                <ul class="menu-sub">
                  <li class="menu-item">
                    <a href="app-ecommerce-dashboard.html" class="menu-link">
                      <div data-i18n="Dashboard">Dashboard</div>
                    </a>
                  </li>
                  
                  <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                      <div data-i18n="Products">Menu</div>
                    </a>
                    <ul class="menu-sub">
                        {{-- Menu Ruang Rapat hanya untuk Admin dan Staff --}}
                        @if(auth()->check() && in_array(auth()->user()->jabatan, ['staff', 'admin']))
                            <li class="menu-item">
                                <a href="{{ route('user.rapat.index') }}" class="menu-link">
                                    <div data-i18n="Add Product">Ruang Rapat</div>
                                </a>
                            </li>
                        @endif

                        {{-- Intensi Misa hanya untuk Pastor dan Admin --}}
                        @if(auth()->check() && in_array(auth()->user()->jabatan, ['staff', 'admin']))
                            <li class="menu-item">
                                <a href="{{ route('user.intensi.index') }}" class="menu-link">
                                    <div data-i18n="Category List">Intensi Misa</div>
                                </a>
                            </li>
                        @endif

                        {{-- Sarana Prasarana hanya untuk Admin --}}
                        @if(auth()->check() && in_array(auth()->user()->jabatan, ['staff', 'admin']))
                            <li class="menu-item">
                                <a href="{{ route('user.prasarana.index') }}" class="menu-link">
                                    <div data-i18n="Category List">Sarana Prasarana</div>
                                </a>
                            </li>
                        @endif

                        {{-- Semua user bisa akses E-Gema --}}
                        <li class="menu-item">
                            <a href="{{ route('user.egema.index') }}" class="menu-link">
                                <div data-i18n="Category List">E - Gema</div>
                            </a>
                        </li>

                        {{-- Jadwal Pengumuman hanya untuk Staff dan Admin --}}
                        @if(auth()->check() && in_array(auth()->user()->jabatan, ['staff', 'admin']))
                            <li class="menu-item">
                                <a href="{{ route('user.jadwal.index') }}" class="menu-link">
                                    <div data-i18n="Category List">Jadwal Pengumuman</div>
                                </a>
                            </li>
                        @endif
                    </ul>

                  </li>
                
                    <!-- DATA KENDARAAN with sub-menu -->

                    <!-- LAPORAN with sub-menu -->

                </ul>
              </li>
                <!-- e-commerce-app menu end -->
               <!-- e-commerce-app menu start -->
              <!-- <li class="menu-item active">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <i class="menu-icon tf-icons bx bx-home-smile"></i>
                  <div class="text-truncate" data-i18n="Dashboards">CRM (Customer Relationship Management)</div>
                  <span class="badge rounded-pill bg-danger ms-auto">5</span>
                </a>
                <ul class="menu-sub">
                  <li class="menu-item">
                    <a href="app-ecommerce-dashboard.html" class="menu-link">
                      <div data-i18n="Dashboard">Dashboard</div>
                    </a>
                  </li>

                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Lead Management</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Pipeline / Deal Stages</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Customer 360 View</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Activities & Follow-Up</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Quotation & Sales Order</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Marketing Automation</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Helpdesk & Ticketing</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Live Chat & WA Integration</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Contact Management</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Geo-Localization & Route Plan</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">CRM Dashboard & KPI</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Referral / Partner Program</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Appointment / Booking</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Sales Team Management</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Feedback & Customer Rating</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Document & Contract Handling</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">CRM Notifications & Alerts</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">API & Integration</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">CRM Permissions & Rules</div>
                    </a>
                  </li>
                  <li class="menu-item">
                    <a href="" class="menu-link">
                      <div data-i18n="Add Product">Lead Source Analytics</div>
                    </a>
                  </li>


                </ul>
              </li> -->
                <!-- e-commerce-app menu end -->
                <!-- Front Pages -->


                <!-- Apps & Pages -->
              
                <!-- Pages -->
            
                <!-- Components -->
                <!-- Cards -->
              
                <!-- User interface -->
            

                <!-- Extended components -->
              

                <!-- Forms & Tables -->
                <!-- Forms -->
              
                <!-- Form Validation -->
              
                <!-- Tables -->
              
                <!-- Data Tables -->
         
            <!-- Misc -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>
            <li class="menu-item">
              <a
                href="https://github.com/themeselection/sneat-bootstrap-html-admin-template-free/issues"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-support"></i>
                <div class="text-truncate" data-i18n="Support">Support</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate" data-i18n="Documentation">Documentation</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center me-auto">
                <div class="nav-item d-flex align-items-center">
                  <span class="w-px-22 h-px-22"><i class="icon-base bx bx-search icon-md"></i></span>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none ps-1 ps-sm-2 d-md-block d-none"
                    placeholder="Search..."
                    aria-label="Search..." />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <!-- Place this tag where you want the button to render. -->
                <li class="nav-item lh-1 me-4">
                  <a
                    class="github-button"
                    href=""
                    data-icon="octicon-star"
                    data-size="large"
                    data-show-count="true"
                    aria-label="Star themeselection/sneat-html-admin-template-free on GitHub"
                    >Star</a
                  >
                </li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a
                    class="nav-link dropdown-toggle hide-arrow p-0"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <!-- <div class="avatar avatar-online">
                      <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                    </div> -->
                    <h6 class="mb-0">{{ auth()->user()->name ?? 'Guest' }}</h6>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <!-- <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                            </div>
                          </div> -->
                          <div class="flex-grow-1">
                            <h6 class="mb-0">{{ auth()->user()->name ?? 'Guest' }}</h6>
                            <small class="text-body-secondary">{{ auth()->user()->jabatan ?? 'Guest' }}</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <!-- <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-user icon-md me-3"></i><span>My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-cog icon-md me-3"></i><span>Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 icon-base bx bx-credit-card icon-md me-3"></i
                          ><span class="flex-grow-1 align-middle">Billing Plan</span>
                          <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                        </span>
                      </a>
                    </li> -->
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                      <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="icon-base bx bx-power-off icon-md me-3"></i>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->
