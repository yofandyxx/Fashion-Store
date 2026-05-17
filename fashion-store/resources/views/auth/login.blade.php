<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FashionStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-gray-800 rounded-lg shadow-lg p-8">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">FashionStore</h1>
                <p class="text-gray-400 mt-2">Login ke akun Anda</p>
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                </div>
                
                <button type="submit" 
                        class="w-full bg-white text-gray-900 py-2 rounded font-semibold hover:bg-gray-200 transition">
                    Login
                </button>
                
                <div class="text-center mt-4">
                    <a href="{{ route('register') }}" class="text-gray-400 hover:text-white text-sm">
                        Belum punya akun? Daftar
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>