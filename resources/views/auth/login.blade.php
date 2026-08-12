<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clavio — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md bg-white rounded-lg shadow p-8">
            <h1 class="text-2xl font-bold mb-6 text-center">Clavio</h1>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2 border rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border rounded">
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white py-2 rounded">Sign In</button>
            </form>

            <p class="text-sm text-center mt-4 text-gray-500">
                No account? <a href="{{ route('register') }}" class="text-blue-600">Register</a>
            </p>
        </div>
    </div>
</body>
</html>
