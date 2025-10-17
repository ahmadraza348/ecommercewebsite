      <!-- main header @s -->
      <div class="nk-header nk-header-fixed is-light">
          <div class="container-fluid">
              <div class="nk-header-wrap">
                  <div class="nk-menu-trigger d-xl-none ms-n1">
                      <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em
                              class="icon ni ni-menu"></em></a>
                  </div>
                  <div class="nk-header-brand d-xl-none">
                      <a href="html/index.html" class="logo-link">
                          <img class="logo-light logo-img" src="{{ asset('admin/images/logo.png') }}"
                              srcset="./images/logo2x.png 2x" alt="logo">
                          <img class="logo-dark logo-img" src="{{ asset('admin/images/logo-dark.png') }}"
                              srcset="./images/logo-dark2x.png 2x" alt="logo-dark">
                      </a>
                  </div><!-- .nk-header-brand -->
                  <a href="{{ url('/') }}"class="btn btn-primary p-1">View Website</a>

                  <div class="nk-header-tools">
                      <ul class="nk-quick-nav">

                          <li class="dropdown user-dropdown">
                              <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                                  <div class="user-toggle">
                                      <div class="user-avatar sm">
                                          <em class="icon ni ni-user-alt"></em>
                                      </div>

                                  </div>
                              </a>
                              <div class="dropdown-menu dropdown-menu-md dropdown-menu-end dropdown-menu-s1">
                                  <div class="dropdown-inner user-card-wrap bg-lighter d-none d-md-block">

                                      <div class="user-card">
                                          <div class="user-avatar">
                                              @if (isset($admin->image) && $admin->image)
                                                  <img id="imagePreview" src="{{ asset('product/' . $admin->image) }}"
                                                      style="width: 40px; height: 40px; border-radius: 100px;">
                                              @else
                                                  <img
                                                      src="frontend/img/no-profile.png"style="width:40px; border-radius:100px">
                                              @endif
                                          </div>
                                          <div class="user-info">
                                              @if (isset($admin->name) && $admin->name)
                                                  <span class="lead-text">{{ $admin->name }}</span>
                                              @endif
                                              @if (isset($admin->email) && $admin->email)
                                                  <span class="sub-text">{{ $admin->email }}</span>
                                              @endif
                                          </div>
                                      </div>
                                  </div>
                                  <div class="dropdown-inner">
                                      <ul class="link-list">
                                          <li><a href="{{ Route('admin.profile.show') }}"><em
                                                      class="icon ni ni-user-alt"></em><span>My
                                                      Profile</span></a></li>

                                          <li><a class="dark-switch" href="#"><em
                                                      class="icon ni ni-moon"></em><span>Dark Mode</span></a>
                                          </li>
                                      </ul>
                                  </div>
                                  <div class="dropdown-inner">
                                      <ul class="link-list">
                                          <li class="logout_li">
                                              <form method="POST" action="{{ route('admin.logout') }}"
                                                  id="logout-form">
                                                  @csrf
                                                  <x-dropdown-link onclick="confirmLogout()">
                                                      <em class="icon ni ni-signout"></em> {{ __('Sign Out') }}
                                                  </x-dropdown-link>
                                              </form>

                                              <script>
                                                  function confirmLogout() {
                                                      Swal.fire({
                                                          title: 'Are you sure?',
                                                          text: 'You will be logged out.',
                                                          icon: 'warning',
                                                          showCancelButton: true,
                                                          confirmButtonText: 'Yes, log me out',
                                                          cancelButtonText: 'Cancel'
                                                      }).then((result) => {
                                                          if (result.isConfirmed) {
                                                              document.getElementById('logout-form').submit();
                                                          }
                                                      });
                                                  }
                                              </script>

                                          </li>
                                      </ul>
                                  </div>
                              </div>
                          </li><!-- .dropdown -->

                          {{-- <li class="dropdown notification-dropdown me-n1">
                              <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                  <div class="icon-status icon-status-info"><em class="icon ni ni-bell"></em></div>
                              </a>
                              <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end dropdown-menu-s1">
                                  <div class="dropdown-head">
                                      <span class="sub-title nk-dropdown-title">Notifications</span>

                                  </div>



                                  <div class="dropdown-body">
                                      <div class="nk-notification">
                                          @foreach ($notifications as $notification)
                                              <div class="nk-notification-item dropdown-inner">
                                                  <div class="nk-notification-icon">
                                                      <em
                                                          class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                  </div>
                                                  <div class="nk-notification-content">
                                                      <div class="nk-notification-text">
                                                          {{ $notification['data']['message'] }}</div>
                                                      <div class="nk-notification-time">
                                                          {{ $notification['created_at']->diffForHumans() }}</div>
                                                  </div>
                                              </div>
                                          @endforeach
                                      </div><!-- .nk-notification -->
                                  </div>

                                  
                                  @foreach ($notifications as $notification)
                                      <div class="notification">
                                          <p>{{ $notification->data['message'] }}</p>
                                          <a href="{{ $notification->data['link'] }}">View Order</a>
                                      </div>
                                  @endforeach




                                  <div class="dropdown-foot center">
                                      <a href="{{ route('admin.order.show') }}">View All</a>
                                  </div>
                              </div>
                          </li> --}}
                          <!-- .dropdown -->
                      </ul><!-- .nk-quick-nav -->
                  </div><!-- .nk-header-tools -->
              </div><!-- .nk-header-wrap -->
          </div><!-- .container-fliud -->
      </div>
      <!-- main header @e -->
