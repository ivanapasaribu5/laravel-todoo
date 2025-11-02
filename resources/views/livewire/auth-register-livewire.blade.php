<form wire:submit.prevent="register">
    <div class="card mx-auto mt-5" style="max-width: 360px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <img src="/logo.png" alt="Logo">
                <h2>Daftar</h2>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" class="form-control" wire:model="name">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" wire:model="email">
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label>Kata Sandi</label>
                <input type="password" class="form-control" wire:model="password">
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-success">Daftar</button>
            </div>
            <hr>
            <p class="text-center">Sudah punya akun? <a href="{{ route('auth.login') }}">Masuk</a></p>
        </div>
    </div>
</form>
