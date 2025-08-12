@props(['url'])
<tr>
<td class="header">
@if (trim($slot) === 'Laravel')
<h1 style="color: white; text-align: center;">Welcome to EASYLIFE SOLUTION</h1>

@else
{{ $slot }}
@endif
</a>
</td>
</tr>
