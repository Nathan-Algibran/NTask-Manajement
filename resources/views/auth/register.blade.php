<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - MyTaskFinance</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">Buat Akun</h1>

    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="/register" class="space-y-4">
      @csrf
      <div>
        <label class="block text-gray-700 mb-1">Nama</label>
        <input type="text" name="name" class="border rounded w-full p-2" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" class="border rounded w-full p-2" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Password</label>
        <input type="password" name="password" class="border rounded w-full p-2" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="border rounded w-full p-2" required>
      </div>

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Daftar</button>
    </form>

    <p class="text-sm text-center mt-4">
      Sudah punya akun?
      <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login di sini</a>
    </p>
  </div>
</body>
</html>
