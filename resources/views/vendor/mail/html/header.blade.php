@props(['url'])

<tr>
<td class="header" align="center">
<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center">
<a href="{{ $url }}">
<img src="{{ asset('images/email/logo.png') }}" alt="{{ config('app.name') }}" class="logo" width="240">
</a>
</td>
</tr>
</table>
</td>
</tr>