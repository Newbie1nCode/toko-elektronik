<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-blue-100 to-purple-100">
    <div class="w-96 bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4 text-center">Login</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.login') }}" method="POST">
            @csrf
            <label class="block mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full mb-3 px-3 py-2 border rounded" required>

            <label class="block mb-2">Password</label>
            <input type="password" name="password" class="w-full mb-3 px-3 py-2 border rounded" required>

            <div class="flex items-center justify-between mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="mr-2">
                    <span class="text-sm">Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded">Login</button>
        </form>

        <p class="mt-4 text-sm text-center">
            Belum punya akun? <a href="{{ route('users.register') }}" class="text-green-600">Register</a>
        </p>
    </div>
</body>
</html>
