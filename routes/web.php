<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\CrmController as C;
Route::middleware('guest')->group(function(){Route::get('/login',[C::class,'loginForm'])->name('login');Route::post('/login',[C::class,'login'])->name('login.post');});
Route::post('/logout',[C::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/',fn()=>redirect()->route('dashboard'));Route::get('/dashboard',[C::class,'dashboard'])->name('dashboard');
 Route::get('/contacts',[C::class,'contacts'])->name('contacts.index');Route::get('/contacts/create',[C::class,'contactCreate'])->name('contacts.create');Route::post('/contacts',[C::class,'contactStore'])->name('contacts.store');Route::get('/contacts/{contact}',[C::class,'contactShow'])->name('contacts.show');Route::get('/contacts/{contact}/edit',[C::class,'contactEdit'])->name('contacts.edit');Route::put('/contacts/{contact}',[C::class,'contactUpdate'])->name('contacts.update');Route::delete('/contacts/{contact}',[C::class,'contactDelete'])->name('contacts.destroy');Route::post('/contacts/{contact}/notes',[C::class,'noteStore'])->name('notes.store');Route::delete('/notes/{note}',[C::class,'noteDelete'])->name('notes.destroy');
 Route::get('/pipeline',[C::class,'pipeline'])->name('pipeline');Route::get('/pipeline/create',[C::class,'opportunityCreate'])->name('opportunities.create');Route::post('/pipeline',[C::class,'opportunityStore'])->name('opportunities.store');Route::get('/pipeline/{opportunity}/edit',[C::class,'opportunityEdit'])->name('opportunities.edit');Route::put('/pipeline/{opportunity}',[C::class,'opportunityUpdate'])->name('opportunities.update');
 Route::get('/employees/create',[C::class,'employeeCreate'])->name('employees.create');Route::post('/employees',[C::class,'employeeStore'])->name('employees.store');
});
