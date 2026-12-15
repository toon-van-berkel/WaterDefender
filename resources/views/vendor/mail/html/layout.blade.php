<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<title>{{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
{!! $head ?? '' !!}
</head>
<body>

<table class="wrapper" width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#f0f6f9" role="presentation">
<tr>
<td align="center">

<!--[if mso]>
<table width="570" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td>
<![endif]-->

<table class="content" width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
{!! $header ?? '' !!}

<tr>
<td class="body">
<table class="inner-body" width="100%" align="center" cellpadding="0" cellspacing="0" bgcolor="#ffffff" role="presentation">
<tr>
<td class="content-cell" align="left">
{!! Illuminate\Mail\Markdown::parse($slot) !!}

{!! $subcopy ?? '' !!}
</td>
</tr>
</table>
</td>
</tr>

{!! $footer ?? '' !!}
</table>

<!--[if mso]>
</td>
</tr>
</table>
<![endif]-->

</td>
</tr>
</table>
</body>
</html>