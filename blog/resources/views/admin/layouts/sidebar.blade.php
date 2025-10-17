  <!-- sidebar @s -->
  <div class="nk-sidebar nk-sidebar-fixed is-dark " data-content="sidebarMenu">
      <div class="nk-sidebar-element nk-sidebar-head">
          <div class="nk-menu-trigger">
              <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em
                      class="icon ni ni-arrow-left"></em></a>
              <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex"
                  data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
          </div>
          <div class="nk-sidebar-brand">
              <a href="{{ route('dashboard') }}" class="logo-link nk-sidebar-logo">

                  <h5
                      style="color:white; background-color:##101924    color: white;
                  
                  font-family: ui-rounded;">
                      Dashboard</h5>

              </a>
          </div>
      </div>
      <div class="nk-sidebar-element nk-sidebar-body">
          <div class="nk-sidebar-content">
              <div class="nk-sidebar-menu" data-simplebar>
                  <ul class="nk-menu">


                      <li class="nk-menu-item  ">
                          <a href="{{ route('dashboard') }}" class="nk-menu-link ">
                              <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                              <span class="nk-menu-text">Dashboard </span>
                          </a>

                      </li>
                      @if (Auth::guard('admin')->user()->can('menu.inventory_category'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Categories </span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.category.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Categories</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.subcategory.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Sub Categories</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.childcategory.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Child Categories</span></a>
                                  </li>

                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.brands'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Brands</span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.brand.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Brands</span></a>
                                  </li>
                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.products'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Products</span>
                              </a>
                              <ul class="nk-menu-sub">

                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.products.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Products</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.coupon.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Coupons</span></a>
                                  </li>
                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.manage_site'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Site </span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.home-slider.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Home Slider</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.general-setting') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">General Setting</span></a>
                                  </li>


                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.manage_orders'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Orders </span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.order.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Orders</span></a>
                                  </li>


                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.roles_permissions'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Roles & Permissions </span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('all.role') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">
                                              Roles</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('all.permission') }}" class="nk-menu-link"><span
                                              class="nk-menu-text"> Permissions</span></a>
                                  </li>

                                  <li class="nk-menu-item">
                                      <a href="{{ route('show.roles.permissions') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Apply Roles & Permissions</span></a>
                                  </li>


                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.system_admins'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">System Admins</span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('admin.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Manage Admins </span></a>
                                  </li>


                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.blogs'))
                          <li class="nk-menu-item has-sub">
                              <a href="#" class="nk-menu-link nk-menu-toggle">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Blogs </span>
                              </a>
                              <ul class="nk-menu-sub">
                                  <li class="nk-menu-item">
                                      <a href="{{ route('blog.category.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Blog Category</span></a>
                                  </li>
                                  <li class="nk-menu-item">
                                      <a href="{{ route('blog.post.show') }}" class="nk-menu-link"><span
                                              class="nk-menu-text">Blog Posts</span></a>
                                  </li>


                              </ul>
                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.customer_list'))
                          <li class="nk-menu-item ">
                              <a href="{{ route('admin.customer-list') }}" class="nk-menu-link ">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Customer List </span>
                              </a>

                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.customer_reviews'))
                          <li class="nk-menu-item ">
                              <a href="{{ route('admin.review') }}" class="nk-menu-link ">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Reviews </span>
                              </a>

                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.faqs'))
                          <li class="nk-menu-item ">
                              <a href="{{ route('admin.faqs') }}" class="nk-menu-link ">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Manage Faqs </span>
                              </a>

                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.user_quries'))
                          <li class="nk-menu-item ">
                              <a href="{{ route('admin.user-contact') }}" class="nk-menu-link ">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">User Queries </span>
                              </a>

                          </li>
                      @endif

                      @if (Auth::guard('admin')->user()->can('menu.subscribers'))
                          <li class="nk-menu-item ">
                              <a href="{{ route('admin.subscriber') }}" class="nk-menu-link ">
                                  <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                                  <span class="nk-menu-text">Subscribers List </span>
                              </a>

                          </li>
                      @endif

                      <li class="nk-menu-item ">
                          <a href="{{ route('clear-cache') }}" class="nk-menu-link ">
                              <span class="nk-menu-icon"><em class="icon ni ni-tile-thumb"></em></span>
                              <span class="nk-menu-text">Clear Cache </span>
                          </a>
                      </li>


                  </ul>
              </div>
          </div>
      </div>
  </div>
