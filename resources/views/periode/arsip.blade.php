@extends($layout)

@section('content')
<div class="content-header pb-2">
    <div class="container-fluid">
        <div class="row align-items-center mb-2">
            <div class="col-sm-7 d-flex align-items-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-secondary text-white rounded-circle shadow-sm mr-3" style="width: 46px; height: 46px; font-size: 1.2rem; flex-shrink: 0;">
                    <i class="fas fa-archive"></i>
                </div>
                <div>
                    <h1 class="m-0 font-weight-bold text-dark" style="line-height: 1.2; font-size: 1.35rem;">Arsip {{ $periode->label }}</h1>
                    <p class="text-muted mt-1 mb-0" style="font-size: 0.85rem;">Data historis tersimpan aman dan dapat dipulihkan kembali ke tampilan aktif kapan saja</p>
                </div>
            </div>
            <div class="col-sm-5 text-sm-right mt-2 mt-sm-0">
                <a href="{{ route('admin.periode-akademik.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Manajemen Periode
                </a>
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

        <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
            <div class="card-header bg-white border-bottom p-0">
                <ul class="nav nav-tabs border-bottom-0 px-3 pt-3 flex-nowrap" style="overflow-x: auto; overflow-y: hidden;">
                    <li class="nav-item text-nowrap">
                        <a class="nav-link {{ $tab === 'absensi' ? 'active font-weight-bold' : '' }}" href="{{ route('admin.periode-akademik.arsip', [$periode->id_periode, 'tab' => 'absensi']) }}">
                            Absensi Siswa <span class="badge badge-secondary ml-1">{{ number_format($counts['absensi']) }}</span>
                        </a>
                    </li>
                    <li class="nav-item text-nowrap">
                        <a class="nav-link {{ $tab === 'absensi_guru' ? 'active font-weight-bold' : '' }}" href="{{ route('admin.periode-akademik.arsip', [$periode->id_periode, 'tab' => 'absensi_guru']) }}">
                            Absensi Guru <span class="badge badge-secondary ml-1">{{ number_format($counts['absensi_guru']) }}</span>
                        </a>
                    </li>
                    <li class="nav-item text-nowrap">
                        <a class="nav-link {{ $tab === 'point_siswa' ? 'active font-weight-bold' : '' }}" href="{{ route('admin.periode-akademik.arsip', [$periode->id_periode, 'tab' => 'point_siswa']) }}">
                            Poin Siswa <span class="badge badge-secondary ml-1">{{ number_format($counts['point_siswa']) }}</span>
                        </a>
                    </li>
                    <li class="nav-item text-nowrap">
                        <a class="nav-link {{ $tab === 'surat_peringatan' ? 'active font-weight-bold' : '' }}" href="{{ route('admin.periode-akademik.arsip', [$periode->id_periode, 'tab' => 'surat_peringatan']) }}">
                            Surat Peringatan <span class="badge badge-secondary ml-1">{{ number_format($counts['surat_peringatan']) }}</span>
                        </a>
                    </li>
                    <li class="nav-item text-nowrap">
                        <a class="nav-link {{ $tab === 'jadwal_praktik' ? 'active font-weight-bold' : '' }}" href="{{ route('admin.periode-akademik.arsip', [$periode->id_periode, 'tab' => 'jadwal_praktik']) }}">
                            Jadwal Praktik <span class="badge badge-secondary ml-1">{{ number_format($counts['jadwal_praktik']) }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            @php
                $tabLabels = [
                    'absensi' => 'Absensi Siswa',
                    'absensi_guru' => 'Absensi Guru',
                    'point_siswa' => 'Poin Pelanggaran Siswa',
                    'surat_peringatan' => 'Surat Peringatan (SP)',
                    'jadwal_praktik' => 'Jadwal Praktik Kejuruan',
                ];
                $restoreModule = in_array($tab, ['point_siswa', 'surat_peringatan']) ? 'point_sp' : $tab;
                $hasRestoreData = $restoreModule === 'point_sp'
                    ? ($counts['point_siswa'] + $counts['surat_peringatan']) > 0
                    : ($counts[$tab] ?? 0) > 0;
            @endphp

            <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                <div class="text-muted" style="font-size: 0.86rem;">
                    Menampilkan arsip <strong class="text-dark">{{ $tabLabels[$tab] ?? 'Arsip' }}</strong>
                    ({{ number_format($counts[$tab] ?? 0) }} data tersimpan)
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    @if(!$periode->is_active && ($rearchivableCount ?? 0) > 0)
                        <form method="POST" action="{{ route('admin.periode-akademik.arsipkan-kembali', $periode->id_periode) }}" class="mb-0" onsubmit="return confirm('Arsipkan kembali {{ number_format($rearchivableCount) }} data lama ke {{ $periode->label }}? Data baru di semester aktif tetap aman.');">
                            @csrf
                            <input type="hidden" name="module" value="{{ $restoreModule }}">
                            <button type="submit" class="btn btn-sm btn-primary font-weight-bold">
                                <i class="fas fa-archive mr-1"></i>Arsipkan Kembali ({{ number_format($rearchivableCount) }})
                            </button>
                        </form>
                    @endif

                    @if($hasRestoreData)
                        <form method="POST" action="{{ route('admin.periode-akademik.pulihkan', $periode->id_periode) }}" class="mb-0" onsubmit="return confirm('Pulihkan data arsip modul ini kembali ke tampilan aktif?');">
                            @csrf
                            <input type="hidden" name="module" value="{{ $restoreModule }}">
                            <button type="submit" class="btn btn-sm btn-warning font-weight-bold text-dark">
                                <i class="fas fa-undo mr-1"></i>Pulihkan Modul Ini
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    @if($tab === 'absensi')
                        <table class="table table-hover mb-0 no-datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Kehadiran</th>
                                    <th>Jam Masuk / Pulang</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td class="text-nowrap">{{ $r->tanggal }}</td>
                                        <td class="font-weight-bold">{{ $r->siswa->nama_siswa ?? ('ID #' . $r->id_siswa) }}</td>
                                        <td class="text-nowrap">{{ $r->kelas->nama_kelas ?? '-' }}</td>
                                        <td><span class="badge badge-info">{{ strtoupper($r->kehadiran ?? '-') }}</span></td>
                                        <td class="text-nowrap">{{ $r->jam_masuk ?: '-' }} / {{ $r->jam_pulang ?: '-' }}</td>
                                        <td>{{ $r->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada arsip absensi siswa pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    @elseif($tab === 'absensi_guru')
                        <table class="table table-hover mb-0 no-datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Guru</th>
                                    <th>Kehadiran</th>
                                    <th>Jam Masuk / Pulang</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td>{{ $r->tanggal }}</td>
                                        <td class="font-weight-bold">{{ $r->guru->nama_guru ?? ('ID #' . $r->id_guru) }}</td>
                                        <td><span class="badge badge-info">{{ strtoupper($r->kehadiran ?? '-') }}</span></td>
                                        <td>{{ $r->jam_masuk ?: '-' }} / {{ $r->jam_pulang ?: '-' }}</td>
                                        <td>{{ $r->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada arsip absensi guru pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    @elseif($tab === 'point_siswa')
                        <table class="table table-hover mb-0 no-datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Pelanggaran / Poin</th>
                                    <th>Skor</th>
                                    <th>Pencatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td>{{ $r->tanggal_formatted }}</td>
                                        <td class="font-weight-bold">{{ $r->siswa->nama_siswa ?? ('ID #' . $r->id_siswa) }}</td>
                                        <td>{{ $r->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $r->point->nama_point ?? '-' }}</td>
                                        <td><span class="badge badge-warning">{{ $r->skor_point }}</span></td>
                                        <td>{{ $r->guru->nama_guru ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada arsip poin pelanggaran pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    @elseif($tab === 'surat_peringatan')
                        <table class="table table-hover mb-0 no-datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal Terbit</th>
                                    <th>Nomor Surat</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tingkat SP</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td>{{ $r->tanggal_terbit_formatted }}</td>
                                        <td>{{ $r->nomor_surat ?? '-' }}</td>
                                        <td class="font-weight-bold">{{ $r->siswa->nama_siswa ?? ('ID #' . $r->id_siswa) }}</td>
                                        <td>{{ $r->kelas->nama_kelas ?? '-' }}</td>
                                        <td><span class="badge badge-danger">{{ $r->tingkat_sp ?? '-' }}</span></td>
                                        <td>{{ $r->status ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada arsip surat peringatan pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    @else
                        <table class="table table-hover mb-0 no-datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Hari</th>
                                    <th>Kelas</th>
                                    <th>Mapel</th>
                                    <th>Lab / Bengkel</th>
                                    <th>Guru</th>
                                    <th>Tahun / Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td class="font-weight-bold">{{ $r->hari ?? '-' }}</td>
                                        <td>{{ $r->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $r->mapel->nama_mapel ?? '-' }}</td>
                                        <td>{{ $r->lab->nama_lab ?? '-' }}</td>
                                        <td>{{ $r->guru->nama_guru ?? '-' }}</td>
                                        <td>{{ $r->tahun_ajaran ?? '-' }} ({{ $r->semester ?? '-' }})</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada arsip jadwal praktik pada periode ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            @if($records->total() > 0)
                <div class="card-footer bg-white py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center w-100" style="gap: 10px;">
                        <div class="text-muted" style="font-size: 0.86rem;">
                            Menampilkan <strong>{{ $records->firstItem() ?? 0 }} - {{ $records->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($records->total()) }}</strong> data
                        </div>
                        <div class="ml-auto">
                            {{ $records->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
