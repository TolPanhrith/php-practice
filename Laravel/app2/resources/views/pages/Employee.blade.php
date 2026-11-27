<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee List</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-900">
  @extends('Navbar')

  @section('content')
  <div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold tracking-tight text-gray-800">Employee Directory</h1>
    </div>

    <!-- Table Container -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-left">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
              <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
              <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Position</th>
              <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            @forelse ($employees as $employee)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
              <td class="px-6 py-4 text-sm font-medium text-gray-500">{{ $employee['id'] }}</td>
              <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $employee['name'] }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                  {{ $employee['position'] }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ $employee['department'] }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">
                No employees found.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @endsection
</body>
</html>