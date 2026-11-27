<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-900">
    @extends('Navbar')

    @section('content')
    <div class="max-w-4xl mx-auto px-6 py-8">
        <!-- Page Header -->
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Student List</h1>

        <!-- Student Card -->
        <div class="bg-white shadow rounded-lg p-6 border border-gray-200">
            <ul class="space-y-3 text-gray-700">
                <li><strong>ID:</strong> {{ $students['id'] }}</li>
                <li><strong>Name:</strong> {{ $students['name'] }}</li>
                <li><strong>Age:</strong> {{ $students['age'] }}</li>
                <li><strong>Grade:</strong> {{ $students['grade'] }}</li>
                <li><strong>Major:</strong> {{ $students['major'] }}</li>
            </ul>
        </div>
    </div>
    @endsection

</body>
</html>
