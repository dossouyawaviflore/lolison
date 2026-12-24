@props(['headers' => [], 'actions' => true])

<div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                @foreach($headers as $header)
                    <th class="px-4 py-3 font-semibold text-gray-600">{{ $header }}</th>
                @endforeach
                @if($actions && ! in_array('Actions', $headers))
                    <th class="px-4 py-3 font-semibold text-gray-600 text-right">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            {{ $slot }}
        </tbody>
    </table>
</div>
