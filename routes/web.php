<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\FacebookAuthController;
use App\Http\Controllers\{
    AnswerkeyController,
    AdminHomeController,
    AdminOfferController,
    AdminCollectionPointController,
    AdminMaterialController,
    AdminUserController,
    AdminAwardController,
    HomeController,
    SearchController,
    ProfileController,
    TransactionController,
    GoodController,
    MemberController,
    CollectionPointController,
    ChatController
};

use App\Livewire\SearchComponent;

Route::redirect('/', '/login');

Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);
 

Route::group(['middleware' => 'user'], function () {


    // gabarito
    Route::resource('answerkey', AnswerkeyController::class);
   
    // home
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');
    Route::get('show/{id}', [HomeController::class, 'show'])->name('show.index');



    // Profile (Perfil)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Transactions (trokin)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/transfer', [TransactionController::class, 'transfer']);

    // Goods (Bens)
    // Route::get('goods/search', [GoodController::class, 'search'])->name('goods.search');
    Route::resource('goods', GoodController::class);

    Route::resource('search', SearchController::class);
    Route::get('/busca', SearchComponent::class);
    Route::get('/search/goods', [SearchController::class, 'goods'])->name('search.goods');

    // Members (Contas)
    // Route::get('members/search', [MemberController::class, 'search'])->name('members.search');
    Route::resource('members', MemberController::class);
    // Route::get('members/{id}', [MemberController::class, 'show'])->name('members.show');

    // CollectionPoint (Pontos de Coleta)
    // Route::get('collectionPoints/search', [CollectionPointController::class, 'search'])->name('collectionPoints.search');
    // Route::resource('collectionPoints', CollectionPointController::class);

    // chats de bens
    Route::get('goods/{good}/chat/index', [ChatController::class, 'createGoods'])->name('goods.chat.index')->defaults('view', 'index');
    Route::get('goods/{good}/chat/search', [ChatController::class, 'createGoods'])->name('goods.chat.search')->defaults('view', 'search');
    Route::post('goods/chat/store/{view}', [ChatController::class, 'storeGoods'])->name('goods.chat.store');
    
    // Rota para exclusão (usada para descarte/remoção)
    Route::delete('/goods/{good}', [GoodController::class, 'destroy'])->name('goods.destroy');

    // chat de coletores
    // Route::get('collectionPoints/{collectionPoints}/chat/index', [ChatController::class, 'createCollectionPoints'])->name('collectionPoints.chat.index')->defaults('view', 'index');
    // Route::get('collectionPoints/{collectionPoints}/chat/search', [ChatController::class, 'createCollectionPoints'])->name('collectionPoints.chat.search')->defaults('view', 'search');
    // Route::post('collectionPoints/chat/store/{view}', [ChatController::class, 'storeCollectionPoints'])->name('collectionPoints.chat.store');



    //Route::get('/collectionPoints_i/{collectionPoint}', [ChatController::class, 'create_collectionPoints'])->name('collectionPoints_i.create');
    // Route::get('/collectionPoints_s/{collectionPoint}', [ChatController::class, 'createe_collectionPoints'])->name('collectionPoints_s.create');
    // Route::post('collectionPoints_i', [ChatController::class, 'store_collectionPoints'])->name('collectionPoints_i.store');
    //Route::post('collectionPoints_s', [ChatController::class, 'storee_collectionPoints'])->name('collectionPoints_s.store');

});

Route::group(['middleware' => 'admin'], function () {

    // home
    Route::get('/adm/home', [AdminHomeController::class, 'index'])->name('admin.home.index');

    Route::resource('/adm/offer', AdminOfferController::class);

    Route::resource('/adm/collectionPoints', AdminCollectionPointController::class);

    Route::get('/adm/user', [AdminUserController::class, 'index'])->name('admin.user.index');

    Route::post('/user/transaction', [AdminUserController::class, 'transaction']);

    // Route::resource('/adm/award', AdminAwardController::class);
});

require __DIR__ . '/auth.php';
