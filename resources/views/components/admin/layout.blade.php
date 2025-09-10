<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Sidebar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 z-40 w-64 h-screen bg-white border-r border-gray-200 shadow-sm">
        <div class="flex items-center justify-center py-8 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-shield text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">Admin</span>
            </div>
        </div>

        <nav class="px-6 py-6 space-y-2">
            <!-- gunakan route() supaya nama route di web.php yang menentukan URL -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center gap-4 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-800 font-medium">
                <i class="fas fa-chart-pie text-indigo-600"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.products.create') }}" class="sidebar-item flex items-center gap-4 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-800 font-medium">
                <i class="fas fa-cloud-upload-alt text-indigo-600"></i>
                <span>Upload</span>
            </a>

            <a href="{{ route('admin.ed') }}" class="sidebar-item flex items-center gap-4 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-800 font-medium">
                <i class="fas fa-edit text-indigo-600"></i>
                <span>Edit-Delete</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="sidebar-item flex items-center gap-4 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-800 font-medium">
                <i class="fas fa-shopping-cart text-indigo-600"></i>
                <span>Orders</span>
            </a>
        </nav>

        <!-- Logout (pakai form POST) -->
        <div class="absolute bottom-6 left-0 w-full px-6">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-3 w-full py-3 rounded-lg bg-red-50 text-red-600 font-medium border border-red-200 hover:bg-red-100 hover:text-red-700 transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 p-6 min-h-screen">
        {{ $slot }}
    </main>

</body>
</html>
