<?php

use App\Exports\OrderExport;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloggingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\Ordercontroller;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeSliderController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\ChildCategoryController;
use App\Http\Controllers\Admin\ProductgalleryController;
use App\Http\Controllers\Admin\ProductAttributesController;

// Route::get('/hash', function () {
//     return Hash::make('superadmin');
// });

// ------------------------------------ Normal User Routes -------------------------------------

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('contact', [HomeController::class, 'contact'])->name('contact');
Route::get('faqs', [HomeController::class, 'faqs'])->name('faqs');
Route::get('search-faq', [HomeController::class, 'faqs'])->name('faqs');
Route::post('contact-us', [HomeController::class, 'contact_us'])->name('contact-us');
Route::get('shop/{categorySlug?}/{subcategorySlug?}/{slug?}', [ShopController::class, 'shop'])->name('shop');
Route::get('product-details/{id}', [ShopController::class, 'pro_details'])->name('product-details');
Route::post('subscribe', [HomeController::class, 'subscribe'])->name('admin.subscriber-list');
Route::get('blogs', [BloggingController::class, 'index'])->name('blog.show');
Route::get('blogs/{id}', [BloggingController::class, 'single_post'])->name('single_post.show');
Route::post('blog_comment', [BloggingController::class, 'blog_comment'])->name('blog_comment');
Route::post('blog/comment/reply/{comment_id}', [BloggingController::class, 'replyToComment'])->name('reply_to_comment');

Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('auth/google/callback', 'handleGoogleCallback');
});
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/facebook', 'redirectToFacebook')->name('auth.facebook');
    Route::get('auth/facebook/callback', 'handleFacebookCallback');
});

// ------------------------------------ Logged in User Routes -------------------------------------

Route::middleware('auth', 'verified')->group(function () {
    Route::get('user/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('user/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('user/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('cart', [CartController::class, 'cart'])->name('cart');
    Route::post('add-to-cart/{id}', [CartController::class, 'add_to_cart'])->name('add-to-cart');
    Route::get('delete-cart-product/{id}', [CartController::class, 'delete_cart_product'])->name('delete-cart-product');
    Route::post('update-quantity/{id}', [CartController::class, 'updateQuantity'])->name('update-quantity');
    Route::post('apply-coupon', [CartController::class, 'apply_coupon'])->name('apply-coupon');
    Route::get('user/address', [AccountController::class, 'address'])->name('address');
    Route::get('checkout', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::get('shipping-method', [CheckoutController::class, 'shipping_method'])->name('shipping');
    Route::post('submit-checkout', [CheckoutController::class, 'submit_checkout'])->name('submit_checkout');
    Route::get('edit-checkout', [CheckoutController::class, 'edit_checkout'])->name('edit-checkout');
    Route::post('update-checkout', [CheckoutController::class, 'update_checkout'])->name('update-checkout');
    Route::get('payment', [PaymentController::class, 'payment'])->name('payment');
    Route::post('stripe-pay', [PaymentController::class, 'stripe_pay'])->name('stripe-pay');
    Route::post('review-store', [ShopController::class, 'reviewstore'])->name('review-store');
    Route::get('order-thanks', [HomeController::class, 'order_thanks'])->name('order-thanks');
});

// ------------------------------------ Admin Auth Routes -------------------------------------

Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'login_form'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login_form_submit'])->name('admin.login.submit');
    Route::get('forget-password', [AdminAuthController::class, 'show_forget_Pass_form'])->name('forget.password.get');
    Route::post('forget-password', [AdminAuthController::class, 'submit_forget_Pass_form'])->name('forget.password.post');
    Route::get('reset-password/{token}', [AdminAuthController::class, 'show_reset_pass_form'])->name('reset.password.get');
    Route::post('reset-password/{token}', [AdminAuthController::class, 'submit_reset_pass_form'])->name('reset.password.post');
});

// ------------------------------------ Admin Routes -------------------------------------

Route::prefix('admin')->middleware('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('logout', [AdminAuthController::class, 'admin_logout'])->name('admin.logout');
    Route::get('clear-cache', [DashboardController::class, 'cache_clear'])->name('clear-cache');
    Route::get('/review', [DashboardController::class, 'review'])->name('admin.review')->middleware(['checkPermission:menu.customer_reviews']);
    Route::get('/review/{id}', [DashboardController::class, 'review_delete'])->name('admin.review.delete')->middleware(['checkPermission:menu.customer_reviews']);
    Route::get('/customer-list', [DashboardController::class, 'customer_list'])->name('admin.customer-list')->middleware(['checkPermission:menu.customer_list']);
    Route::get('/subscriber-list', [DashboardController::class, 'subscriber_list'])->name('admin.subscriber')->middleware(['checkPermission:menu.subscribers']);
    Route::get('send-mail/{id}', [MailController::class, 'index'])->name('send-order-mail');


    Route::middleware(['checkPermission:menu.inventory_category'])->group(function () {

        // Category Routes
        Route::prefix('category')->group(function () {
            Route::get('/', [CategoryController::class, 'show'])->name('admin.category.show');
            Route::get('/add', [CategoryController::class, 'add'])->name('admin.category.add')->middleware('checkPermission:add.inventory_category');
            Route::post('/add', [CategoryController::class, 'submit'])->name('admin.category.submit')->middleware('checkPermission:add.inventory_category');
            Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit')->middleware('checkPermission:edit.inventory_category');
            Route::post('/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update')->middleware('checkPermission:edit.inventory_category');
            Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete')->middleware('checkPermission:delete.inventory_category');
            Route::get('/change-category-status/{id}', [CategoryController::class, 'change_status'])->name('category.status');
        });

        // SubCategory Routes
        Route::prefix('subcategory')->group(function () {
            Route::get('/', [SubCategoryController::class, 'show'])->name('admin.subcategory.show');
            Route::get('/add', [SubCategoryController::class, 'add'])->name('admin.subcategory.add')->middleware('checkPermission:add.inventory_category');
            Route::post('/add', [SubCategoryController::class, 'submit'])->name('admin.subcategory.submit')->middleware('checkPermission:add.inventory_category');
            Route::get('/edit/{id}', [SubCategoryController::class, 'edit'])->name('admin.subcategory.edit')->middleware('checkPermission:edit.inventory_category');
            Route::post('/update/{id}', [SubCategoryController::class, 'update'])->name('admin.subcategory.update')->middleware('checkPermission:edit.inventory_category');
            Route::get('/delete/{id}', [SubCategoryController::class, 'delete'])->name('admin.subcategory.delete')->middleware('checkPermission:delete.inventory_category');
            Route::get('/change-subcategory-status/{id}', [SubCategoryController::class, 'change_status'])->name('subcategory.status');
        });

        // ChildCategory Routes
        Route::prefix('childcategory')->group(function () {
            Route::get('/', [ChildCategoryController::class, 'show'])->name('admin.childcategory.show');
            Route::get('/add', [ChildCategoryController::class, 'add'])->name('admin.childcategory.add')->middleware('checkPermission:add.inventory_category');
            Route::post('/fetch-subcategories', [ChildCategoryController::class, 'fetchSubcategories'])->name('childcategory.fetch-subcategories');
            Route::post('/fetch-childcategories', [ChildCategoryController::class, 'fetchchildcategories'])->name('childcategory.fetch-childcategories');
            Route::post('/add', [ChildCategoryController::class, 'submit'])->name('admin.childcategory.submit')->middleware('checkPermission:add.inventory_category');
            Route::get('/edit/{id}', [ChildCategoryController::class, 'edit'])->name('admin.childcategory.edit')->middleware('checkPermission:edit.inventory_category');
            Route::post('/update/{id}', [ChildCategoryController::class, 'update'])->name('admin.childcategory.update')->middleware('checkPermission:edit.inventory_category');
            Route::get('/delete/{id}', [ChildCategoryController::class, 'delete'])->name('admin.childcategory.delete')->middleware('checkPermission:delete.inventory_category');
            Route::get('/change-childcategory-status/{id}', [ChildCategoryController::class, 'change_status'])->name('childcategory.status');
        });
    });

    // Brands Routes
    Route::prefix('brand')->middleware(['checkPermission:menu.brands'])->group(function () {
        Route::get('/', [BrandController::class, 'show'])->name('admin.brand.show');
        Route::get('/add', [BrandController::class, 'add'])->name('admin.brand.add')->middleware('checkPermission:add.brands');
        Route::post('/add', [BrandController::class, 'submit'])->name('admin.brand.submit')->middleware('checkPermission:add.brands');
        Route::get('/edit/{id}', [BrandController::class, 'edit'])->name('admin.brand.edit')->middleware('checkPermission:edit.brands');
        Route::post('/update/{id}', [BrandController::class, 'update'])->name('admin.brand.update')->middleware('checkPermission:edit.brands');
        Route::get('/delete/{id}', [BrandController::class, 'delete'])->name('admin.brand.delete')->middleware('checkPermission:delete.brands');
        Route::get('/change-category-status/{id}', [BrandController::class, 'change_status'])->name('brand.status')->middleware('checkPermission:edit.brands');
    });

    Route::middleware(['checkPermission:menu.products'])->group(function () {
        // Product Routes
        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'show'])->name('admin.products.show');
            Route::get('/add', [ProductController::class, 'add'])->name('admin.products.add')->middleware('checkPermission:add.products');
            Route::post('/add', [ProductController::class, 'submit'])->name('admin.products.submit')->middleware('checkPermission:add.products');
            Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin.products.edit')->middleware('checkPermission:edit.products');
            Route::post('/update/{id}', [ProductController::class, 'update'])->name('admin.products.update')->middleware('checkPermission:edit.products');
            Route::get('/delete/{id}', [ProductController::class, 'delete'])->name('admin.products.delete')->middleware('checkPermission:delete.products');
            Route::delete('/delete-multiple', [ProductController::class, 'deleteMultiple'])->name('admin.products.deleteMultiple')->middleware('checkPermission:delete.products');
            Route::get('/change-product-status/{id}', [ProductController::class, 'change_status'])->name('products.status')->middleware('checkPermission:edit.products');
            Route::get('/highlight/{id}', [ProductController::class, 'pro_highlight'])->name('admin.pro-highlight.show')->middleware('checkPermission:edit.products');
            Route::post('/highlight/{id}', [ProductController::class, 'pro_highlight_submit'])->name('admin.pro-highlight.submit')->middleware('checkPermission:edit.products');
        });

        //Product Attributes
        Route::prefix('attributes')->group(function () {
            Route::get('/{id}', [ProductAttributesController::class, 'show'])->name('admin.attributes.show');
            Route::get('{id}/add', [ProductAttributesController::class, 'add'])->name('admin.attributes.add')->middleware('checkPermission:add.products');
            Route::post('/add', [ProductAttributesController::class, 'submit'])->name('admin.attributes.submit')->middleware('checkPermission:add.products');
            Route::get('/edit/{id}', [ProductAttributesController::class, 'edit'])->name('admin.attributes.edit')->middleware('checkPermission:edit.products');
            Route::post('/update/{id}', [ProductAttributesController::class, 'update'])->name('admin.attributes.update')->middleware('checkPermission:edit.products');
            Route::get('/delete/{id}', [ProductAttributesController::class, 'delete'])->name('admin.attributes.delete')->middleware('checkPermission:delete.products');
        });


        //Product Attributes Options
        Route::prefix('attributes-option')->group(function () {
            Route::get('/{id}', [ProductAttributesController::class, 'options_show'])->name('admin.attributes-options.show');
            Route::get('{id}/add', [ProductAttributesController::class, 'options_add'])->name('admin.attributes-options.add')->middleware('checkPermission:add.products');
            Route::post('/add', [ProductAttributesController::class, 'options_submit'])->name('admin.attributes-options.submit')->middleware('checkPermission:add.products');
            Route::get('/edit/{id}', [ProductAttributesController::class, 'options_edit'])->name('admin.attributes-options.edit')->middleware('checkPermission:edit.products');
            Route::post('/update/{id}', [ProductAttributesController::class, 'options_update'])->name('admin.attributes-options.update')->middleware('checkPermission:edit.products');
            Route::get('/delete/{id}', [ProductAttributesController::class, 'options_delete'])->name('admin.attributes-options.delete')->middleware('checkPermission:delete.products');
        });

        // Coupon Routes
        Route::prefix('coupon')->group(function () {
            Route::get('/', [CouponController::class, 'show'])->name('admin.coupon.show');
            Route::get('/add', [CouponController::class, 'add'])->name('admin.coupon.add')->middleware('checkPermission:add.products');
            Route::post('/add', [CouponController::class, 'submit'])->name('admin.coupon.submit')->middleware('checkPermission:add.products');
            Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('admin.coupon.edit')->middleware('checkPermission:edit.products');
            Route::post('/update/{id}', [CouponController::class, 'update'])->name('admin.coupon.update')->middleware('checkPermission:edit.products');
            Route::get('/delete/{id}', [CouponController::class, 'delete'])->name('admin.coupon.delete')->middleware('checkPermission:delete.products');
            Route::get('/change-coupon-status/{id}', [CouponController::class, 'change_status'])->name('coupon.status');
        });

        //Gallery Images
        Route::prefix('gallery-images')->group(function () {
            Route::get('/{id}', [ProductgalleryController::class, 'show'])->name('admin.pro-gallery.show');
            Route::post('/store',  [ProductgalleryController::class, 'store'])->name('admin.pro-gallery.store')->middleware('checkPermission:add.products');
            Route::get('/delete/{id}',  [ProductgalleryController::class, 'delete'])->name('admin.pro-gallery.delete')->middleware('checkPermission:delete.products');
        });
    });

    Route::middleware(['checkPermission:menu.blogs'])->group(function () {
        // Blog category Routes
        Route::prefix('blog/category')->group(function () {
            Route::get('/', [BlogController::class, 'show_blog_category'])->name('blog.category.show');
            Route::get('/add', [BlogController::class, 'add_blog_category'])->name('blog.category.add')->middleware('checkPermission:add.blogs');
            Route::post('/add', [BlogController::class, 'submit_blog_category'])->name('blog.category.submit')->middleware('checkPermission:add.blogs');
            Route::get('/edit/{id}', [BlogController::class, 'edit_blog_category'])->name('blog.category.edit')->middleware('checkPermission:edit.blogs');
            Route::post('/update/{id}', [BlogController::class, 'update_blog_category'])->name('blog.category.update')->middleware('checkPermission:edit.blogs');
            Route::delete('/delete/{id}', [BlogController::class, 'delete_blog_category'])->name('blog.category.delete')->middleware('checkPermission:delete.blogs');
            Route::get('/change-category-status/{id}', [BlogController::class, 'status_blog_category'])->name('blog.category.status')->middleware('checkPermission:edit.blogs');
        });
        // Blog Posts Routes
        Route::prefix('blog/post')->group(function () {
            Route::get('/', [BlogController::class, 'show_blog_post'])->name('blog.post.show');
            Route::get('/add', [BlogController::class, 'add_blog_post'])->name('blog.post.add')->middleware('checkPermission:add.blogs');
            Route::post('/add', [BlogController::class, 'submit_blog_post'])->name('blog.post.submit')->middleware('checkPermission:add.blogs');
            Route::get('/edit/{id}', [BlogController::class, 'edit_blog_post'])->name('blog.post.edit')->middleware('checkPermission:edit.blogs');
            Route::post('/update/{id}', [BlogController::class, 'update_blog_post'])->name('blog.post.update')->middleware('checkPermission:edit.blogs');
            Route::delete('/delete/{id}', [BlogController::class, 'delete_blog_post'])->name('blog.post.delete')->middleware('checkPermission:edit.blogs');
            Route::get('/change-post-status/{id}', [BlogController::class, 'status_blog_post'])->name('blog.post.status')->middleware('checkPermission:edit.blogs');
        });
    });
    // Profile Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [AdminProfileController::class, 'show'])->name('admin.profile.show');
        Route::get('/edit', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::post('/edit', [AdminProfileController::class, 'submit'])->name('admin.profile.submit');
    });

    Route::middleware(['checkPermission:menu.manage_site'])->group(function () {
        // Home Slider Routes
        Route::prefix('home-slider')->group(function () {
            Route::get('/', [HomeSliderController::class, 'show'])->name('admin.home-slider.show');
            Route::get('/add', [HomeSliderController::class, 'add'])->name('admin.home-slider.add');
            Route::post('/add', [HomeSliderController::class, 'submit'])->name('admin.home-slider.submit');
            Route::get('/edit/{id}', [HomeSliderController::class, 'edit'])->name('admin.home-slider.edit');
            Route::post('/update/{id}', [HomeSliderController::class, 'update'])->name('admin.home-slider.update');
            Route::get('/delete/{id}', [HomeSliderController::class, 'delete'])->name('admin.home-slider.delete');
            Route::get('/change-home-slider-status/{id}', [HomeSliderController::class, 'change_status'])->name('home-slider.status');
        });
        Route::post('/general-setting', [DashboardController::class, 'setting_submit'])->name('admin.setting.submit');
        Route::get('/general-setting', [DashboardController::class, 'setting'])->name('admin.general-setting');
    });

    Route::prefix('faqs')->middleware(['checkPermission:menu.faqs'])->group(function () {
        Route::get('/', [DashboardController::class, 'show_faqs'])->name('admin.faqs');
        Route::get('/add', [DashboardController::class, 'add_faqs'])->name('admin.faqs.add');
        Route::post('/add', [DashboardController::class, 'submit_faqs'])->name('admin.faqs.submit');
        Route::get('/delete/{id}', [DashboardController::class, 'delete_faqs'])->name('admin.faq.delete');
    });
    // user contact queries
    Route::prefix('contact')->middleware(['checkPermission:menu.user_quries'])->group(function () {
        Route::get('/', [DashboardController::class, 'user_contact'])->name('admin.user-contact');
        Route::get('/{id}', [DashboardController::class, 'user_contact_delete'])->name('admin.user-contact.delete');
    });
    // Order Routes
    Route::prefix('orders')->middleware(['checkPermission:menu.manage_orders'])->group(function () {
        Route::get('order-export', [Ordercontroller::class, 'export'])->name('order-export');
        Route::get('/', [Ordercontroller::class, 'show'])->name('admin.order.show');
        Route::get('/details/{id}', [Ordercontroller::class, 'order_details'])->name('admin.order.details');
        Route::get('/details/delete/{id}', [Ordercontroller::class, 'order_details_delete'])->name('admin.order.details.delete');
        Route::get('/delete/{id}', [Ordercontroller::class, 'order_delete'])->name('admin.order.delete')->middleware('checkPermission:delete.manage_orders');
        Route::get('/change-order-status/{id}', [Ordercontroller::class, 'change_status'])->name('order.status')->middleware('checkPermission:delete.manage_orders');
    });

    // ------------------------------------ Admin Roles & Permissions -------------------------------------

    Route::middleware(['checkPermission:menu.roles_permissions'])->group(function () {

        // Permissions
        Route::get('all/permissions', [RoleController::class, 'all_permissions'])->name('all.permission');
        Route::get('add/permissions', [RoleController::class, 'add_permissions'])->name('add.permission');
        Route::post('store/permissions', [RoleController::class, 'store_permissions'])->name('store.permission');
        Route::get('edit/permissions/{id}', [RoleController::class, 'edit_permissions'])->name('edit.permission');
        Route::post('update/permissions/{id}', [RoleController::class, 'update_permissions'])->name('update.permission');
        Route::get('delete/permissions/{id}', [RoleController::class, 'delete_permissions'])->name('delete.permission');

        // Roles 
        Route::get('all/roles', [RoleController::class, 'all_roles'])->name('all.role');
        Route::get('add/roles', [RoleController::class, 'add_roles'])->name('add.role');
        Route::post('store/roles', [RoleController::class, 'store_roles'])->name('store.role');
        Route::get('edit/roles/{id}', [RoleController::class, 'edit_roles'])->name('edit.role');
        Route::post('update/roles/{id}', [RoleController::class, 'update_roles'])->name('update.role');
        Route::get('delete/roles/{id}', [RoleController::class, 'delete_roles'])->name('delete.role');

        // apply Roles and Permissions 
        Route::get('show/roles/permissions', [RoleController::class, 'show_roles_permissions'])->name('show.roles.permissions');
        Route::get('all/roles/permissions', [RoleController::class, 'all_roles_permissions'])->name('add.roles.permissions');
        Route::post('store/roles/permissions', [RoleController::class, 'store_roles_permissions'])->name('store.roles.permissions');
        Route::get('edit/roles/permissions/{id}', [RoleController::class, 'edit_roles_permissions'])->name('edit.roles.permissions');
        Route::post('update/roles/permissions/{id}', [RoleController::class, 'update_roles_permissions'])->name('update.roles.permissions');
        Route::get('delete/roles/permissions/{id}', [RoleController::class, 'delete_roles_permissions'])->name('delete.roles.permimssions');
    });


    Route::middleware(['checkPermission:menu.system_admins'])->group(function () {
        // Manage Admins through admin panel
        Route::get('show/admin', [AdminController::class, 'admin_show'])->name('admin.show');
        Route::get('create/admin', [AdminController::class, 'admin_create'])->name('admin.create')->middleware('checkPermission:add.system_admins');
        Route::post('submit/admin', [AdminController::class, 'admin_submit'])->name('admin.store')->middleware('checkPermission:add.system_admins');
        Route::get('/change-admin-status/{id}', [AdminController::class, 'change_status'])->name('admin.status')->middleware('checkPermission:edit.system_admins');
        Route::get('edit/admin/{id}', [AdminController::class, 'edit_admin'])->name('admin.edit')->middleware('checkPermission:edit.system_admins');
        Route::post('update/admin/{id}', [AdminController::class, 'update_admin'])->name('admin.update')->middleware('checkPermission:edit.system_admins');
        Route::get('delete/admin/{id}', [AdminController::class, 'delete_admin'])->name('admin.delete')->middleware('checkPermission:delete.system_admins');
    });
});

require __DIR__ . '/auth.php';
