
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Meja Restoran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="text-center mb-4">
        <h1 class="fw-bold text-success">Reservasi Meja Restoran</h1>
        <p class="text-muted">Sistem Pemesanan Meja Restoran Online</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Formulir Reservasi</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('reservasi.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Meja</label>
                        <select name="meja_id" class="form-select" required>
                            <option value="">Pilih Meja</option>
                            @foreach($meja as $m)
                                <option value="{{ $m->id }}">
                                    {{ $m->nomor_meja }} - Kapasitas {{ $m->kapasitas }} orang
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Reservasi</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Reservasi</label>
                        <input type="time" name="jam" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Reservasi
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Daftar Reservasi</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Meja</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Jumlah Tamu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reservasi as $r)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $r->pelanggan->nama }}</td>
                            <td>{{ $r->meja->nomor_meja }}</td>
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ $r->jam }}</td>
                            <td>{{ $r->jumlah_tamu }}</td>
                            <td>
    <form action="{{ route('reservasi.updateStatus', $r->id) }}"
          method="POST">
        @csrf
        @method('PATCH')

        <select name="status" class="form-select form-select-sm"
                onchange="this.form.submit()">
            <option value="menunggu"
                {{ $r->status == 'menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="dikonfirmasi"
                {{ $r->status == 'dikonfirmasi' ? 'selected' : '' }}>
                Dikonfirmasi
            </option>

            <option value="dibatalkan"
                {{ $r->status == 'dibatalkan' ? 'selected' : '' }}>
                Dibatalkan
            </option>
        </select>
    </form>
</td>
                            <td>
                                <form action="{{ route('reservasi.destroy', $r->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data reservasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
