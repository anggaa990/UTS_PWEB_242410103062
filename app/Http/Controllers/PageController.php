<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function doLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username && $password) {
            return redirect()->route('dashboard', ['username' => $username]);
        } else {
            return redirect()->back()->with('error', 'Masukkan username dan password!');
        }
    }

    public function dashboard(Request $request) {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request) {
        $username = $request->query('username');

        $menus = [
            ['nama' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan', 'harga' => '25.000'],
            ['nama' => 'Ayam Bakar Madu', 'kategori' => 'Makanan', 'harga' => '30.000'],
            ['nama' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => '8.000'],
            ['nama' => 'Jus Alpukat', 'kategori' => 'Minuman', 'harga' => '15.000'],
            ['nama' => 'Mie Goreng Seafood', 'kategori' => 'Makanan', 'harga' => '28.000'],
        ];

        return view('pengelolaan', compact('menus', 'username'));
    }

    public function profile(Request $request) {
        $username = $request->query('username');
        return view('profile', compact('username'));
    }
}