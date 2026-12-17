@extends($layout)

@section('content')
<div class="content-header pb-2">
    <div class="container-fluid">
        <div class="row align-items-center mb-2">
            <div class="col-sm-7 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle shadow-sm mr-3" style="width: 46px; height: 46px; font-size: 1.2rem; flex-shrink: 0;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h1 class="m-0 font-weight-bold text-dark" style="line-height: 1.2; font-size: 1.35rem;">Ganti Semester &amp; Arsip Periode</h1>
                    <p class="text-muted mt-1 mb-0" style="font-size: 0.85rem;">Kelola pergantian semester dan pengarsipan data periode sebelumnya tanpa menghapus riwayat database</p>
                </div>
            </div>
            <div class="col-sm-5">
                <ol class="breadcrumb float-sm-right bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/setting" class="text-primary">Pengaturan</a></li>
                    <li class="breadcrumb-item active">Ganti Semester</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('failed'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('failed') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <strong>Periksa kembali isian formulir:</strong>
                <ul class="mb-0 mt-1 pl-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row mb-4">
            <!-- Panel Kiri: Informasi Periode Aktif & Jumlah Data Aktif -->
            <div class="col-lg-5 mb-3 mb-lg-0">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                            <i class="fas fa-clock text-primary mr-2"></i>Periode Akademik Aktif
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="p-3 rounded mb-3" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="text-uppercase font-weight-bold" style="font-size: 0.72rem; color: #1e3a8a; letter-spacing: 0.04em;">Sedang Berjalan</div>
                            <div class="font-weight-bold text-dark mt-1" style="font-size: 1.3rem;">
                                {{ $activePeriode->tahun_ajaran }} &middot; Semester {{ $activePeriode->semester }}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.84rem;">
                                Mulai aktif: {{ $activePeriode->tanggal_mulai ? \Carbon\Carbon::parse($activePeriode->tanggal_mulai)->translatedFormat('d F Y') : '-' }}
                            </div>
                        </div>

                        <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.9rem;">Data Aktif pada Periode Ini</h6>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-user-check text-primary mr-2"></i>Absensi Siswa</span>
                                <span class="badge badge-primary badge-pill px-3 py-1">{{ number_format($activeCounts['absensi']) }} data</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-chalkboard-teacher text-info mr-2"></i>Absensi Guru</span>
                                <span class="badge badge-info badge-pill px-3 py-1">{{ number_format($activeCounts['absensi_guru']) }} data</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-exclamation-circle text-warning mr-2"></i>Poin Pelanggaran Siswa</span>
                                <span class="badge badge-warning badge-pill px-3 py-1">{{ number_format($activeCounts['point_siswa']) }} data</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-file-signature text-danger mr-2"></i>Surat Peringatan (SP)</span>
                                <span class="badge badge-danger badge-pill px-3 py-1">{{ number_format($activeCounts['surat_peringatan']) }} data</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-tools text-secondary mr-2"></i>Jadwal Praktik Kejuruan</span>
                                <span class="badge badge-secondary badge-pill px-3 py-1">{{ number_format($activeCounts['jadwal_praktik']) }} data</span>
                            </li>
                        </ul>

                        <div class="alert alert-light border mb-0" style="font-size: 0.83rem;">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            <strong>Catatan:</strong> Modul <strong>PKL &amp; Lock Device</strong> tidak diubah karena sudah berjalan otomatis mengikuti rentang tanggal penempatan masing-masing siswa. Data yang diarsipkan <strong>tidak dihapus</strong> dan dapat dilihat atau dipulihkan kapan saja.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan: Formulir Ganti Semester & Pilihan Arsip -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom py-3">
                        <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                            <i class="fas fa-exchange-alt text-success mr-2"></i>Proses Ganti Semester / Periode Baru
                        </h3>
                    </div>
                    <form method="POST" action="{{ route('admin.periode-akademik.ganti-semester') }}" id="form-ganti-semester">
                        @csrf
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group col-md-5">
                                    <label for="tahun_ajaran" class="font-weight-bold">Tahun Ajaran Tujuan</label>
                                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran', $suggestedTahunAjaran) }}" placeholder="Contoh: 2026/2027" required>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="semester" class="font-weight-bold">Semester Tujuan</label>
                                    <select class="form-control" id="semester" name="semester" required>
                                        <option value="Ganjil" {{ old('semester', $suggestedSemester) === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap" {{ old('semester', $suggestedSemester) === 'Genap' ? 'selected' : '' }}>Genap</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="tanggal_mulai" class="font-weight-bold">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', now()->toDateString()) }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold d-block mb-2">Pilih Data Periode Sebelumnya yang Ingin Diarsipkan</label>
                                <p class="text-muted mb-2" style="font-size: 0.83rem;">
                                    Centang modul yang ingin dimulai bersih pada semester baru. Data lama akan dipindahkan ke arsip periode <strong>{{ $activePeriode->label }}</strong>.
                                </p>

                                <div class="border rounded p-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="mod_absensi" name="archive_modules[]" value="absensi" checked>
                                        <label class="custom-control-label font-weight-bold text-dark" for="mod_absensi">
                                            Absensi Siswa &amp; Statistik Beranda ({{ number_format($activeCounts['absensi']) }} data)
                                        </label>
                                        <small class="form-text text-muted mt-0">Persentase kehadiran &amp; streak disiplin di aplikasi siswa dimulai segar pada semester baru.</small>
                                    </div>
                                </div>

                                <div class="border rounded p-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="mod_absensi_guru" name="archive_modules[]" value="absensi_guru" checked>
                                        <label class="custom-control-label font-weight-bold text-dark" for="mod_absensi_guru">
                                            Absensi Guru ({{ number_format($activeCounts['absensi_guru']) }} data)
                                        </label>
                                        <small class="form-text text-muted mt-0">Rekap kehadiran guru periode lama disimpan sebagai arsip semester sebelumnya.</small>
                                    </div>
                                </div>

                                <div class="border rounded p-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="mod_point_sp" name="archive_modules[]" value="point_sp">
                                        <label class="custom-control-label font-weight-bold text-dark" for="mod_point_sp">
                                            Poin Pelanggaran &amp; Surat Peringatan / SP ({{ number_format($activeCounts['point_siswa']) }} poin, {{ number_format($activeCounts['surat_peringatan']) }} SP)
                                        </label>
                                        <small class="form-text text-muted mt-0">Biarkan <strong>tidak dicentang</strong> jika kebijakan sekolah mengakumulasi poin selama 1 tahun ajaran penuh (Ganjil + Genap).</small>
                                    </div>
                                </div>

                                <div class="border rounded p-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="mod_jadwal_praktik" name="archive_modules[]" value="jadwal_praktik">
                                        <label class="custom-control-label font-weight-bold text-dark" for="mod_jadwal_praktik">
                                            Jadwal Praktik Kejuruan ({{ number_format($activeCounts['jadwal_praktik']) }} jadwal)
                                        </label>
                                        <small class="form-text text-muted mt-0">Centang jika jadwal praktik bengkel/lab berubah total pada semester baru.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="catatan" class="font-weight-bold">Catatan Transisi (Opsional)</label>
                                <input type="text" class="form-control" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Pembukaan Semester Genap Tahun Ajaran 2026/2027">
                            </div>

                            <div class="p-3 rounded mb-3" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="auto_backup" name="auto_backup" value="1" checked>
                                    <label class="custom-control-label font-weight-bold" style="color: #065f46;" for="auto_backup">
                                        Buat snapshot backup database (.sql) otomatis sebelum ganti semester
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2" onclick="return confirm('Apakah Anda yakin ingin mengaktifkan semester baru dan mengarsipkan modul yang dipilih? Data lama tetap aman tersimpan di arsip.');">
                                <i class="fas fa-check-circle mr-2"></i>Aktifkan Semester Baru &amp; Arsipkan Pilihan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Periode & Arsip -->
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3">
                <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                    <i class="fas fa-archive text-secondary mr-2"></i>Riwayat Periode &amp; Arsip Semester
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Periode Akademik</th>
                                <th>Rentang Tanggal</th>
                                <th>Status</th>
                                <th>Data Diarsipkan</th>
                                <th>Catatan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periodeList as $p)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ $p->tahun_ajaran }} - Semester {{ $p->semester }}</td>
                                    <td style="font-size: 0.86rem;">
                                        {{ $p->tanggal_mulai ? \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') : '-' }}
                                        s/d
                                        {{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') : 'Sekarang' }}
                                    </td>
                                    <td>
                                        @if($p->is_active)
                                            <span class="badge badge-success px-2 py-1">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary px-2 py-1">Diarsipkan</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 0.84rem;">
                                        @if($p->total_archived > 0)
                                            <span class="badge badge-light border mr-1">Absensi: {{ $p->archive_counts['absensi'] }}</span>
                                            <span class="badge badge-light border mr-1">Guru: {{ $p->archive_counts['absensi_guru'] }}</span>
                                            <span class="badge badge-light border mr-1">Poin: {{ $p->archive_counts['point_siswa'] }}</span>
                                            <span class="badge badge-light border mr-1">SP: {{ $p->archive_counts['surat_peringatan'] }}</span>
                                            <span class="badge badge-light border">Praktik: {{ $p->archive_counts['jadwal_praktik'] }}</span>
                                        @else
                                            <span class="text-muted">Belum ada data diarsipkan</span>
                                        @endif
                                    </td>
                                    <td class="text-muted" style="font-size: 0.84rem;">{{ $p->catatan ?: '-' }}</td>
                                    <td class="text-right">
                                        @if(!$p->is_active || $p->total_archived > 0)
                                            <a href="{{ route('admin.periode-akademik.arsip', $p->id_periode) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-folder-open mr-1"></i>Lihat Arsip
                                            </a>
                                        @else
                                            <span class="text-muted" style="font-size: 0.82rem;">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat periode akademik.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
