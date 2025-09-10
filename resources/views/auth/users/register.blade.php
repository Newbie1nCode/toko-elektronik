<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-96 bg-white p-6 rounded shadow">
        <h1 class="text-xl font-bold mb-4">Register</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.register') }}" method="POST">
            @csrf
            <label class="block mb-2">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full mb-3 px-3 py-2 border rounded" required>

            <label class="block mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full mb-3 px-3 py-2 border rounded" required>

            <label class="block mb-2">Password</label>
            <input type="password" name="password" class="w-full mb-3 px-3 py-2 border rounded" required>

            <label class="block mb-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full mb-4 px-3 py-2 border rounded" required>

            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded">Register</button>
        </form>

        <p class="mt-4 text-sm text-center">
            Sudah punya akun? <a href="{{ route('users.login') }}" class="text-blue-600">Login</a>
        </p>
    </div>
</body>
</html>
