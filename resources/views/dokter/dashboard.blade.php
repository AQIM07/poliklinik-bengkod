<x-layouts.app title="Dashboard Dokter">
    <div class="container-fluid px-4">

        <h1 class="mt-4">Dashboard Dokter</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                Selamat Datang, dr. {{ Auth::user()->name }}
            </li>
        </ol>

        <div class="row">

            {{-- PASIEN MENUNGGU --}}
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h2>{{ $pasienBelumDiperiksa ?? 0 }}</h2>
                        <p class="mb-0">Pasien Belum Diperiksa</p>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('periksa-pasien.index') }}" class="small">
                            Periksa Pasien
                        </a>
                    </div>
                </div>
            </div>

            {{-- PASIEN SELESAI --}}
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h2>{{ $pasienSudahDiperiksa ?? 0 }}</h2>
                        <p class="mb-0">Pasien Sudah Diperiksa</p>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('riwayat-pasien.index') }}" class="small">
                            Riwayat Pasien
                        </a>
                    </div>
                </div>
            </div>

        </div>

        {{-- STATUS --}}
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-body">
                        @if(($pasienBelumDiperiksa ?? 0) > 0)
                            <p class="text-danger mb-0">
                                Masih ada {{ $pasienBelumDiperiksa }} pasien yang belum diperiksa.
                            </p>
                        @else
                            <p class="text-success mb-0">
                                Semua pasien hari ini sudah diperiksa.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- MENU --}}
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4 text-center">
                    <div class="card-body">
                        <p class="fw-bold mb-1">Periksa Pasien</p>
                        <a href="{{ route('periksa-pasien.index') }}" class="small">
                            Buka Menu
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4 text-center">
                    <div class="card-body">
                        <p class="fw-bold mb-1">Riwayat Pasien</p>
                        <a href="{{ route('riwayat-pasien.index') }}" class="small">
                            Buka Menu
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4 text-center">
                    <div class="card-body">
                        <p class="fw-bold mb-1">Jadwal Dokter</p>
                        <a href="{{ route('jadwal-periksa.index') }}" class="small">
                            Buka Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
