@php
    if (!isset($setting)) {
        $setting = \App\Models\PengaturanSitus::getSetting();
    }
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head')
</head>

<body>

    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <a href="#" class="btn back-to-top" style="display:none;"><i class="bi bi-arrow-up"></i></a>
    @include('partials.script')

</body>
</html>
