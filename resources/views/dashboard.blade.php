@extends('layouts.app')

@section('page-title', "Dashboard - $module")

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <!-- Card 1 -->
  <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
    <h3 class="text-sm font-medium text-gray-500">
      {{ $module == 'FI' ? 'Total Invoices' : ($module == 'CO' ? 'Active Cost Centers' : 'Open Purchase Orders') }}
    </h3>
    <p class="mt-2 text-3xl font-bold text-gray-900">
      {{ $module == 'FI' ? '5,430' : ($module == 'CO' ? '120' : '89') }}
    </p>
  </div>

  <!-- Card 2 -->
  <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
    <h3 class="text-sm font-medium text-gray-500">
      {{ $module == 'FI' ? 'Pending Payments' : ($module == 'CO' ? 'Budget Usage' : 'Vendors') }}
    </h3>
    <p class="mt-2 text-3xl font-bold text-gray-900">
      {{ $module == 'FI' ? '$24,500' : ($module == 'CO' ? '78%' : '325') }}
    </p>
  </div>

  <!-- Card 3 -->
  <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
    <h3 class="text-sm font-medium text-gray-500">
      {{ $module == 'FI' ? 'Overdue' : ($module == 'CO' ? 'Projects' : 'Stock Items') }}
    </h3>
    <p class="mt-2 text-3xl font-bold {{ $module == 'FI' ? 'text-red-600' : 'text-green-600' }}">
      {{ $module == 'FI' ? '12' : ($module == 'CO' ? '42' : '1,200') }}
    </p>
  </div>
</div>

<div class="mt-8 bg-white rounded-xl shadow p-6">
  <h3 class="text-lg font-semibold mb-4">Recent {{ $module == 'FI' ? 'Transactions' : ($module == 'CO' ? 'Reports' : 'Orders') }}</h3>
  <table class="w-full text-left border-collapse">
    <thead>
      <tr class="text-gray-600 text-sm border-b">
        <th class="py-2">{{ $module == 'FI' ? 'Invoice ID' : ($module == 'CO' ? 'Report ID' : 'Order ID') }}</th>
        <th class="py-2">{{ $module == 'FI' ? 'Client' : ($module == 'CO' ? 'Department' : 'Vendor') }}</th>
        <th class="py-2">Amount</th>
        <th class="py-2">Status</th>
      </tr>
    </thead>
    <tbody class="text-sm">
      <tr class="border-b hover:bg-gray-50">
        <td class="py-2">#{{ $module }}001</td>
        <td class="py-2">{{ $module == 'FI' ? 'Acme Corp' : ($module == 'CO' ? 'Finance Dept' : 'Samsung') }}</td>
        <td class="py-2">{{ $module == 'FI' ? '$1,200' : ($module == 'CO' ? '$5,000' : '$950') }}</td>
        <td class="py-2">
          <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Completed</span>
        </td>
      </tr>
      <tr class="border-b hover:bg-gray-50">
        <td class="py-2">#{{ $module }}002</td>
        <td class="py-2">{{ $module == 'FI' ? 'Beta Ltd' : ($module == 'CO' ? 'R&D Dept' : 'LG') }}</td>
        <td class="py-2">{{ $module == 'FI' ? '$950' : ($module == 'CO' ? '$8,500' : '$1,500') }}</td>
        <td class="py-2">
          <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Pending</span>
        </td>
      </tr>
    </tbody>
  </table>
</div>
@endsection
