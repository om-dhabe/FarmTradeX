@props(['headers' => [], 'rows' => []])

<table class="email-table" style="width: 100%; margin: 20px 0; border: 1px solid #E5E7EB; border-radius: 6px; overflow: hidden;">
    @if(count($headers) > 0)
    <thead>
        <tr>
            @foreach($headers as $header)
            <th style="background-color: #F9FAFB; padding: 12px 16px; text-align: left; font-weight: 600; color: #111827; border-bottom: 1px solid #E5E7EB;">
                {{ $header }}
            </th>
            @endforeach
        </tr>
    </thead>
    @endif
    <tbody>
        {{ $slot }}
    </tbody>
</table>
