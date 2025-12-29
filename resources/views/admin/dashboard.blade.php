<x-layouts.app title="Dashboard Admin">
    <div class="container-fluid px-4">

        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Admin</li>
        </ol>

        <div class="row">

            {{-- TOTAL POLI --}}
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h3>{{ $totalPoli ?? 0 }}</h3>
                        <p class="mb-0">Jumlah Poli</p>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('polis.index') }}" class="small">
                            Lihat Poli
                        </a>
                    </div>
                </div>
            </div>

            {{-- TOTAL OBAT --}}
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h3>{{ $totalObat ?? 0 }}</h3>
                        <p class="mb-0">Jumlah Obat</p>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('obat.index') }}" class="small">
                            Data Obat
                        </a>
                    </div>
                </div>
            </div>

        </div>

        {{-- INFO STOK --}}
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-body">

                        @if(($totalStokMenipis ?? 0) > 0)
                            <p class="text-danger mb-0">
                                ⚠️ Terdapat {{ $totalStokMenipis }} obat dengan stok menipis.
                            </p>
                        @else
                            <p class="text-success mb-0">
                                ✔️ Stok obat masih aman.
                            </p>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>
