<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\HasilSeleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminUptSuratPenerimaanController extends Controller
{
    /**
     * Menampilkan daftar Surat Penerimaan peserta UPT TIKP.
     */
    public function index(Request $request)
    {
        $admin = auth('petugas')->user();

        $query = Pengajuan::with([
            'peserta',
            'periode',
            'hasilSeleksi',
            'suratPenerimaan',
        ])
            ->where('tujuan_magang', 'UPT TIKP')
            ->where(function ($q) {
                $q->whereHas('jadwalWawancara', function ($jadwal) {
                    $jadwal->where('status_kehadiran', 'Terkonfirmasi')
                        ->where('status_pelaksanaan', '!=', 'Dibatalkan');
                })
                ->orWhereHas('hasilSeleksi');
            });

        // Filter pencarian peserta.
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('peserta', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nama_instansi', 'like', "%{$cari}%");
            });
        }

        // Filter jenjang pendidikan.
        if ($request->filled('jenjang') && $request->jenjang !== 'SEMUA') {
            $query->whereHas('peserta', function ($q) use ($request) {
                $q->where('jenjang_pendidikan', $request->jenjang);
            });
        }

        // Filter kategori hasil seleksi.
        if ($request->filled('kategori')) {
            if ($request->kategori === 'DISETUJUI') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Diterima')
                        ->where('keputusan_pimpinan', 'Disetujui / ACC');
                });
            } elseif ($request->kategori === 'DITOLAK') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Ditolak');
                });
            } elseif ($request->kategori === 'PERLU_SURAT') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Diterima')
                        ->where('keputusan_pimpinan', 'Disetujui / ACC');
                })->whereDoesntHave('suratPenerimaan');
            }
        }

        $daftarPeserta = $query
            ->orderByDesc('id_pengajuan')
            ->get();

        // Ringkasan statistik.
        $pengajuanDiproses = Pengajuan::where('tujuan_magang', 'UPT TIKP')
            ->whereHas('hasilSeleksi');

        $totalDiprosesPimpinan = (clone $pengajuanDiproses)->count();

        $totalDisetujui = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Diterima')
                    ->where('keputusan_pimpinan', 'Disetujui / ACC');
            })->count();

        $totalDitolak = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Ditolak');
            })->count();

        $totalDokumenAktif = (clone $pengajuanDiproses)
            ->whereHas('suratPenerimaan')
            ->count();

        $totalPerluSurat = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Diterima')
                    ->where('keputusan_pimpinan', 'Disetujui / ACC');
            })
            ->whereDoesntHave('suratPenerimaan')
            ->count();

        return view('admin.upt.surat-penerimaan', compact(
            'admin',
            'daftarPeserta',
            'totalDiprosesPimpinan',
            'totalDisetujui',
            'totalDitolak',
            'totalDokumenAktif',
            'totalPerluSurat'
        ));
    }

    /**
     * Menampilkan halaman kelola hasil akhir dan Surat Penerimaan.
     */
    public function create($id)
    {
        $pengajuan = Pengajuan::with([
            'peserta',
            'periode',
            'hasilSeleksi',
            'suratPenerimaan',
            'jadwalWawancara',
        ])
            ->where('tujuan_magang', 'UPT TIKP')
            ->where(function ($query) {
                // Peserta yang sudah konfirmasi wawancara.
                $query->whereHas('jadwalWawancara', function ($jadwal) {
                    $jadwal->where('status_kehadiran', 'Terkonfirmasi')
                        ->where('status_pelaksanaan', '!=', 'Dibatalkan');
                })

                // Peserta yang sudah diterima dan perlu mengelola surat.
                ->orWhereHas('hasilSeleksi', function ($hasil) {
                    $hasil->where('status', 'Diterima')
                        ->where('keputusan_pimpinan', 'Disetujui / ACC');
                });
            })
            ->findOrFail($id);

        return view('admin.upt.kelola-surat-penerimaan', compact(
            'pengajuan'
        ));
    }

    /**
     * Menetapkan peserta diterima sekaligus menyimpan Surat Penerimaan.
     */
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:255'],
            'tanggal_terbit' => ['required', 'date'],
            'file_surat' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $admin = auth('petugas')->user();

        $pengajuan = Pengajuan::where('id_pengajuan', $id)
            ->where('tujuan_magang', 'UPT TIKP')
            ->firstOrFail();

        // Pastikan peserta sudah mengonfirmasi kehadiran.
        $jadwal = $pengajuan->jadwalWawancara()
            ->where('status_kehadiran', 'Terkonfirmasi')
            ->where('status_pelaksanaan', '!=', 'Dibatalkan')
            ->orderByDesc('id_jadwal')
            ->first();

        if (!$jadwal) {
            return back()->withErrors([
                'file_surat' => 'Peserta belum mengonfirmasi kehadiran wawancara.',
            ]);
        }

        if ($pengajuan->hasilSeleksi()->where('status', 'Ditolak')->exists()) {
            return back()->withErrors([
                'file_surat' => 'Peserta sudah ditetapkan tidak diterima.',
            ]);
        }

        if ($pengajuan->suratPenerimaan()->exists()) {
            return back()->withErrors([
                'file_surat' => 'Surat Penerimaan untuk peserta ini sudah diunggah.',
            ]);
        }

        // Simpan file PDF.
        $filePath = $request->file('file_surat')->store(
            'surat-penerimaan',
            'public'
        );

        try {
            DB::transaction(function () use (
                $pengajuan,
                $jadwal,
                $admin,
                $validated,
                $filePath
            ) {
                // Simpan hasil seleksi sebagai Diterima.
                HasilSeleksi::updateOrCreate(
                    ['id_pengajuan' => $pengajuan->id_pengajuan],
                    [
                        'id_petugas_input' => $admin->id_petugas,
                        'keputusan_pimpinan' => 'Disetujui / ACC',
                        'catatan_disposisi' => null,
                        'status' => 'Diterima',
                        'tanggal_penetapan' => now()->toDateString(),
                    ]
                );

                // Perbarui status pengajuan.
                $pengajuan->update([
                    'status_pengajuan' => 'Diterima',
                ]);

                // Tandai wawancara sudah terlaksana.
                $jadwal->update([
                    'status_pelaksanaan' => 'Terlaksana',
                ]);

                // Simpan informasi Surat Penerimaan.
                $pengajuan->suratPenerimaan()->create([
                    'nomor_surat' => $validated['nomor_surat'],
                    'tanggal_terbit' => $validated['tanggal_terbit'],
                    'id_petugas_unggah' => $admin->id_petugas,
                    'file_path' => $filePath,
                    'tanggal_unggah' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($filePath);
            throw $e;
        }

        return redirect()
            ->route('admin-upt.surat-penerimaan')
            ->with('success', 'Peserta berhasil ditetapkan diterima dan Surat Penerimaan berhasil diunggah.');
    }

    /**
     * Menetapkan peserta tidak diterima.
     */
    public function tolak($id)
    {
        $admin = auth('petugas')->user();

        $pengajuan = Pengajuan::where('id_pengajuan', $id)
            ->where('tujuan_magang', 'UPT TIKP')
            ->firstOrFail();

        // Pastikan peserta sudah mengonfirmasi kehadiran wawancara.
        $jadwal = $pengajuan->jadwalWawancara()
            ->where('status_kehadiran', 'Terkonfirmasi')
            ->where('status_pelaksanaan', '!=', 'Dibatalkan')
            ->orderByDesc('id_jadwal')
            ->first();

        if (!$jadwal) {
            return back()->withErrors([
                'status' => 'Peserta belum mengonfirmasi kehadiran wawancara.',
            ]);
        }

        // Jangan mengubah peserta yang sudah memiliki Surat Penerimaan.
        if ($pengajuan->suratPenerimaan()->exists()) {
            return back()->withErrors([
                'status' => 'Surat Penerimaan sudah diterbitkan. Keputusan tidak dapat diubah.',
            ]);
        }

        // Jangan mengubah keputusan Diterima menjadi Ditolak.
        if ($pengajuan->hasilSeleksi()->where('status', 'Diterima')->exists()) {
            return back()->withErrors([
                'status' => 'Peserta sudah ditetapkan diterima.',
            ]);
        }

        DB::transaction(function () use ($pengajuan, $jadwal, $admin) {
            HasilSeleksi::updateOrCreate(
                ['id_pengajuan' => $pengajuan->id_pengajuan],
                [
                    'id_petugas_input' => $admin->id_petugas,
                    'keputusan_pimpinan' => 'Ditolak',
                    'catatan_disposisi' => null,
                    'status' => 'Ditolak',
                    'tanggal_penetapan' => now()->toDateString(),
                ]
            );

            // Perbarui status pengajuan.
            $pengajuan->update([
                'status_pengajuan' => 'Ditolak',
            ]);

            // Tandai wawancara sudah terlaksana.
            $jadwal->update([
                'status_pelaksanaan' => 'Terlaksana',
            ]);
        });

        return redirect()
            ->route('admin-upt.surat-penerimaan')
            ->with('success', 'Peserta berhasil ditetapkan tidak diterima.');
    }
}
