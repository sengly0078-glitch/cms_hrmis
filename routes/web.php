<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GallerriesController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\OrganizationChartController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SubPageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebFrondendController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(['auth', 'type:admin']);
// Route::get('/user/home', [App\Http\Controllers\HomeController::class, 'userHome'])->name('user.home')->middleware(['auth', 'type:user']);
// Route::get('/guest/home', function () {
//     return view('guest/index');
// })->name('guest.home')->middleware(['auth', 'type:guest']);

Route::middleware(['auth', 'type:admin'])->group(function () {

    // back-end mainpage 
    Route::controller(MainPageController::class)->group(function () {
        Route::prefix('main')->group(function () {
            Route::get('/', 'index')->name('main.index');
            Route::post('store', 'store')->name('main.store');
            Route::post('update/{id}', 'update')->name('main.update');
            Route::get('delete/{id}', 'delete')->name('main.delete');
        });
    });
    // back-end subpage 
    Route::controller(SubPageController::class)->group(function () {
        Route::prefix('sub')->group(function () {
            Route::get('/', 'index')->name('sub.index');
            Route::post('store', 'store')->name('sub.store');
            Route::post('update/{id}', 'update')->name('sub.update');
            Route::get('delete/{id}', 'delete')->name('sub.delete');
        });
    });
});

// Front-end 
Route::controller(WebFrondendController::class)->group(function () {
    Route::get('/', 'index')->name('frontend.index');
    // mainpage , subpage with office 
    Route::prefix('office')->group(function () {
        Route::get('/mainpage/{id}', 'mainpage')->name('frontend.mainpage');
        Route::get('/subpage/{id}', 'subpage')->name('frontend.subpage');
    });
    // subpage stay in office any others 
    Route::get('/legal-documents/{id?}', 'legalDocument')->name('frontend.legalDocument');
    Route::get('/administrative-reform/{id?}', 'administrativeReform')->name('frontend.administrativeReform');
    Route::get('/publications/{id?}', 'publication')->name('frontend.publication');
    Route::get('/info-document/{id?}', 'infoDocument')->name('frontend.infoDocument');

    Route::prefix('connect')->group(function () {
        Route::get('/', 'connect')->name('frontend.connect');
        Route::post('/store', 'storeContact')->name('connect.store');
    });
    // detail post 
    Route::get('/detail-news/{id}', 'details')->name('frontend.details');
});

Route::middleware(['auth', 'type:admin'])->group(function () {

    // back-end post  
    Route::controller(PostController::class)->group(function () {
        Route::prefix('post')->group(function () {
            Route::get('/', 'index')->name('post.index');
            Route::get('create', 'create')->name('post.create');
            Route::post('store', 'store')->name('post.store');
            Route::get('edit/{id}', 'edit')->name('post.edit');
            Route::post('update/{id}', 'update')->name('post.update');
            Route::get('delete/{id}', 'delete')->name('post.delete');
            Route::post('/upload-image', 'uploadImage')->name('post.upload.image');
            // ajax get mainpage and subpage 
            Route::get('/get-subpage/{id}', 'getSubpage')->name('post.getSubpage');
        });
    });

    // back-end slide  
    Route::controller(SliderController::class)->group(function () {
        Route::prefix('slider')->group(function () {
            Route::get('/', 'index')->name('slider.index');
            Route::post('store', 'store')->name('slider.store');
            Route::post('update/{id}', 'update')->name('slider.update');
            Route::get('delete/{id}', 'delete')->name('slider.delete');
        });
    });

    // back-end gallery 
    Route::controller(GallerriesController::class)->group(function () {
        Route::prefix('gallery')->group(function () {
            Route::get('/', 'index')->name('gallery.index');
            Route::post('store', 'store')->name('gallery.store');
            Route::get('edit/{id}', 'edit')->name('gallery.edit');
            Route::post('update/{id}', 'update')->name('gallery.update');
            Route::get('delete/{id}', 'delete')->name('gallery.delete');
        });
    });

    // back-end contact 
    Route::controller(ContactController::class)->group(function () {
        Route::prefix('contact')->group(function () {
            Route::get('/', 'index')->name('contact.index');
            Route::get('/show/{id}', 'show')->name('contact.show');         // for viewing detailed messages
            Route::get('/delete/{id}', 'delete')->name('contact.delete');   // for deleting messages
        });
    });


    // back-end document
    Route::controller(DocumentController::class)->group(function () {
        Route::prefix('document')->group(function () {
            Route::get('/', 'index')->name('document.index');
            Route::post('store', 'store')->name('document.store');
            // Route::get('edit/{id}', 'edit')->name('document.edit');
            Route::post('update/{id}', 'update')->name('document.update');
            Route::get('delete/{id}', 'delete')->name('document.delete');
        });
    });

    // back-end OrganizationChart 
    Route::controller(OrganizationChartController::class)->group(function () {
        Route::prefix('organization-chart')->group(function () {
            Route::get('/', 'index')->name('organization-chart.index');
            Route::post('store', 'store')->name('organization-chart.store');
            Route::post('update/{id}', 'update')->name('organization-chart.update');
            Route::get('delete/{id}', 'delete')->name('organization-chart.delete');
        });
    });

    Route::controller(SettingController::class)->group(function () {
        Route::prefix('setting')->group(function () {
            Route::get('/', 'index')->name('setting.index');
            Route::post('store', 'store')->name('setting.store');
            Route::post('update', 'update')->name('setting.update');
        });
    });

    // back-end user
    Route::controller(UserController::class)->group(function () {
        Route::prefix('user')->group(function () {
            Route::get('/', 'index')->name('user.index');
            Route::post('store', 'store')->name('user.store');
            Route::get('create', 'create')->name('user.create');
            Route::get('edit/{id}', 'edit')->name('user.edit');
            Route::post('update/{id}', 'update')->name('user.update');
            Route::get('delete/{id}', 'delete')->name('user.delete');
        });
    });

    Route::controller(RoleController::class)->group(function () {
        Route::prefix('role')->group(function () {
            Route::get('/', 'index')->name('role.index');
            Route::post('store', 'store')->name('role.store');
            Route::post('update/{id}', 'update')->name('role.update');
            Route::get('delete/{id}', 'delete')->name('role.delete');
        });
    });
});

Route::controller(LanguageController::class)->group(function () {
    Route::get('khmer', 'Khmer')->name('lang.khmer');
    Route::get('english', 'English')->name('lang.english');
});





