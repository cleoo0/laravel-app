<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman formulir registrasi.
     */
    public function index()
    {
        return view('register');
    }

    /**
     * Memproses data registrasi dan memvalidasinya menggunakan RegisterRequest.
     */
    public function processRegister(RegisterRequest $request)
    {
        $validatedData = $request->validated();

        return view('register', [
            'success' => true,
            'userData' => $validatedData,
        ]);
    }
}
