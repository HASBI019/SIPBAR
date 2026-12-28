<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $p->nomor_spb }}</title>
<style>
@@page{margin:18mm}
body{margin:0}
@include('admin._spb-css')
</style>
</head>
<body>
        @include('admin._spb', ['p' => $p, 'tetap' => true])
</body>
</html>