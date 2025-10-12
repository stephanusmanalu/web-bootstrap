<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// 🏡 Halaman utama
Route::get('/', function (Request $request) {
    $filter = $request->query('filter', 'all');

    if ($filter == 'done') {
        $todos = DB::table('todos')->where('done', 1)->get();
    } elseif ($filter == 'undone') {
        $todos = DB::table('todos')->where('done', 0)->get();
    } else {
        $todos = DB::table('todos')->get();
    }

    return view('welcome', compact('todos', 'filter'));
})->name('todos.index');

// ➕ Halaman create
Route::get('/create', function () {
    return view('create');
})->name('todos.create');

// 💾 Store todo
Route::post('/store', function (Request $request) {
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    DB::table('todos')->insert([
        'title' => $request->title,
        'description' => $request->description,
        'done' => 0,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('todos.index')->with('success', 'Todo berhasil ditambahkan!');
})->name('todos.store');

// 🔁 Toggle done/undone
Route::post('/toggle/{id}', function ($id) {
    $todo = DB::table('todos')->where('id', $id)->first();
    if ($todo) {
        DB::table('todos')->where('id', $id)->update([
            'done' => !$todo->done,
            'updated_at' => now()
        ]);
        return redirect()->back()->with('success', 'Status todo berhasil diubah!');
    }
    return redirect()->back()->with('error', 'Todo tidak ditemukan!');
})->name('todos.toggle');

// ❌ Hapus todo
Route::post('/delete/{id}', function ($id) {
    DB::table('todos')->where('id', $id)->delete();
    return redirect()->back()->with('success', 'Todo berhasil dihapus!');
})->name('todos.delete');
