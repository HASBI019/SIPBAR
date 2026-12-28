<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $p->nomor_spb }}</title>
<style>
@@page{size:215mm 330mm;margin:20mm}
body{margin:0;font-size:12pt}
@include('admin._spb-css')
</style>
</head>
<body onload="window.print()">
        @include('admin._spb', ['p' => $p, 'tetap' => true])
</body>
</html>