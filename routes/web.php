<?php

use App\Http\Controllers\SettingController;

use App\Http\Controllers\ProfileController;
use App\Models\Attendances;
use App\Models\Member;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/settings', [SettingController::class, 'index'])->name('settings');


Route::post('/settings/update', function (Request $request) {
    Setting::set('site_title', $request->site_title);
    Setting::set('normal_rate', $request->normal_rate);
    Setting::set('night_rate', $request->night_rate);
    Setting::set('after_midnight_rate', $request->after_midnight_rate);
    // Setting::updateOrCreate(
    //     ['id' => 1],
    //     [
    //         'site_title' => $request->site_title,
    //         'normal_rate' => $request->normal_rate,
    //         'night_rate' => $request->night_rate,
    //         'after_midnight_rate' => $request->after_midnight_rate,
    //     ]
    // );
    return redirect()->route('settings')->with('success', 'تم تحديث الإعدادات بنجاح.');
})->name('settings.update');


Route::get('/members/index', function () {
    $members = Member::all();
    return view('members.index', compact('members'));
})->name('members.index');

Route::get('/members/show/{id}', function (Request $request) {
    $member = Member::find($request->id);
    $normalRate = Setting::get('normal_rate');
    return view('members.show', compact('member', 'normalRate'));
})->name('members.show');

Route::post('/attendances/insert', [App\Http\Controllers\MemberController::class, 'insertAttendance']);

Route::get('/memebers/getbybarcode/{barcode}', [App\Http\Controllers\MemberController::class, 'searchByBarcode'])->name('members.searchByBarcode');

Route::get('/test', function () {
    return view('test');
});

Route::get('/', function () {
    return view('auth.login');
})->name('welcome');

Route::get('/members/create', [App\Http\Controllers\MemberController::class, 'create'])->name('members.create');
Route::post('/members/store', [App\Http\Controllers\MemberController::class, 'store'])->name('members.store');

Route::get('/attendances/create', function () {
    $members = Member::all();
    return view('attendances.create', compact('members'));
})->name('attendances.create');

Route::post('/attendances/store', function (Request $request) {
    Attendances::create([
        'member_id' => $request->member_id,
        'check_in' => $request->check_in,
        'check_out' => $request->check_out
    ]);
    return back();
})->name('attendances.store');

Route::get('attendances/index', function () {
    $attendances = Attendances::all();
    return view('attendances.index', ['attendances' => $attendances]);
})->name('attendances.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
