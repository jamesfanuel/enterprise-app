<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Module - ERP</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 via-white to-gray-200">
    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-xl">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pilih Module</h2>
            <p class="mt-1 text-sm text-gray-500">Silakan pilih module ERP yang ingin kamu akses</p>
        </div>

        <form action="{{ route('sso.module.submit') }}" method="POST" class="space-y-4">
            @csrf
            <button type="submit" name="module" value="FI"
                class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                Finance (FI)
            </button>

            <button type="submit" name="module" value="CO"
                class="w-full py-3 px-4 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                Controlling (CO)
            </button>

            <button type="submit" name="module" value="MM"
                class="w-full py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                Material Management (MM)
            </button>
        </form>
    </div>
</body>
</html>
