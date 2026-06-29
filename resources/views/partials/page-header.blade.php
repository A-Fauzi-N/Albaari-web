{{--
  @param string $title   Judul halaman
  @param array  $crumbs  [['label','url'], ...] — item terakhir otomatis aktif
--}}
<div class="inner-page-hero">
    <div class="container position-relative" style="z-index:2;">
        <div class="text-center">
            <h1 class="inner-page-title">{{ $title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                    @foreach ($crumbs as $i => $c)
                        @if ($i < count($crumbs) - 1)
                            <li class="breadcrumb-item"><a href="{{ $c[1] }}">{{ $c[0] }}</a></li>
                        @else
                            <li class="breadcrumb-item active">{{ $c[0] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
    </div>
</div>
