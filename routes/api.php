<?php

use App\Models\Catatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// modifikasi crud catatan dengan menambahkan user sebagai pemilik catatan
Route::get('/catatan', function (Request $request) {
    return Catatan::with('user')->get();
});

Route::post('/catatan', function (Request $request) {
    $catatan = new Catatan();
    $catatan->user_id = $request->input('user_id');
    $catatan->judul = $request->input('judul');
    $catatan->isi = $request->input('isi');
    $catatan->save();

    return response()->json($catatan);
});

Route::get('/catatan/{id}', function ($id) {
    $catatan = Catatan::with('user')->find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }

    return response()->json($catatan);
});


Route::put('/catatan/{id}', function (Request $request, $id) {
    $catatan = Catatan::find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }

    $catatan->judul = $request->input('judul');
    $catatan->isi = $request->input('isi');

    if ($request->input('user_id')) {
        $catatan->user_id = $request->input('user_id');
    }

    $catatan->save();

    return response()->json($catatan);
});

Route::delete('/catatan/{id}', function ($id) {
    $catatan = Catatan::find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }

    $catatan->delete();

    return response()->json(['message' => 'Catatan berhasil dihapus']);
});

// bikin api untuk user
Route::get('/users', function (Request $request){
    $data = User::get();

    return response()->json($data);
});

Route::post('/users', function (Request $request) {
    $user = new User();
    $user->name = $request->input('name');
    $user->email = $request->input('email');
    $user->password = $request->input('password');
    $user->save();

    return response()->json($user);
});

Route::get('/users/{id}', function ($id) {
    $user = User::find($id);

    return response()->json($user);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    $user->name = $request->input('name');
    $user->email = $request->input('email');

    if ($request->input('password')) {
        $user->password = bcrypt($request->input('password'));
    }

    $user->save();

    return response()->json($user);
});

Route::delete('/users/{id}', function ($id) {
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    $user->delete();

    return response()->json(['message' => 'User berhasil dihapus']);
});

// crud user, kemudian maping catatan ke user tertentu
Route::get('/users/{id}/catatan', function ($id) {
    $user = User::with('catatan')->find($id);

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    return response()->json($user->catatan);
});