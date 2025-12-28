@props([
    'headers' => [],
    'striped' => false,
    'hoverable' => true
])

<div class="table-container">
    <table {{ $attributes->merge(['class' => 'table']) }}>
        @if(count($headers) > 0)
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody class="{{ $striped ? 'divide-y divide-secondary-200 dark:divide-secondary-700' : '' }}">
            {{ $slot }}
        </tbody>
    </table>
</div>

