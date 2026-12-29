<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $p->nomor_spmb }}</title>
<style>
@php
    $kertas = $kertas ?? 'a4';
    $pageW = ($kertas === 'f4') ? '215mm' : '210mm';
    $pageH = ($kertas === 'f4') ? '330mm' : '297mm';
@endphp
@@page{size:{{ $pageW }} {{ $pageH }}; margin: 20mm;}
body{margin:0;font-size:12pt}
@include('admin._spb-css')
</style>
</head>
<body onload="window.print()">
        @include('admin._spmb', ['p' => $p, 'tetap' => true])
</body>
</html>
