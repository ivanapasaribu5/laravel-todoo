<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman utama aplikasi (Home)
    public function index()
    {
        return view('pages.app.home');
    }

    // Halaman detail Todo berdasarkan ID
    public function todoDetail(Request $request, $todo_id)
    {
        // Kirim parameter todo_id ke view agar bisa diakses di komponen Livewire
        return view('pages.app.todos.detail', compact('todo_id'));
    }
}
