<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AuthLoginLivewire extends Component
{
    public $email;
    public $password;

    public function login()
    {
        $this->validate([
            'email' => 'required|string|email|max:255|exists:users,email',
            'password' => 'required|string',
        ]);

        // Proses login
        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $this->addError('email', 'Email atau kata sandi salah.');
            return;
        }

        // Reset data setelah login
        $this->reset(['email', 'password']);

        // Redirect ke halaman utama
        return redirect()->route('app.home');
    }

    public function render()
    {
        return view('livewire.auth-login-livewire');
    }
}
