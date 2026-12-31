<?php

use App\Models\Permintaan;
use App\Models\PermintaanItem;
use App\Models\Spmb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

/* ---------- Login ---------- */
Route::redirect('/', '/dashboard');
Route::view('/login', 'login')->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate(['username' => 'required', 'password' => 'required']);

    if (! Auth::attempt($data + ['aktif' => 1], $request->boolean('remember'))) {
        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    $request->session()->regenerate();

$user = Auth::user();
$nama = $user->name;
$unit = \App\Models\Bagian::find($user->bagian_id)?->nama;

    return redirect()->intended('/dashboard')->with('toast', [
        'type'    => 'success',
        'title'   => 'Berhasil Masuk',
        'message' => 'Selamat datang, ' . $nama . ($unit ? " ($unit)." : '.'),
    ]);
})->middleware(['guest', 'throttle:5,1']);

/* ---------- Semua pengguna yang login ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $u = auth()->user();
        if ($u->role !== 'seksi') return view('dashboard');

        $dasar = Permintaan::where('bagian_id', $u->bagian_id);
        return view('seksi.beranda', [
            'total' => (clone $dasar)->count(),
            'menunggu' => (clone $dasar)->where('status', 'menunggu')->count(),
            'disetujui' => (clone $dasar)->where('status', 'disetujui')->count(),
            'ditolak' => (clone $dasar)->where('status', 'ditolak')->count(),
            'requestMenunggu' => \App\Models\RequestBarang::where('bagian_id', $u->bagian_id)->where('status', 'menunggu')->count(),
            'terbaru' => Permintaan::with(['bagian', 'user', 'items.barang'])
                ->where('bagian_id', $u->bagian_id)->latest()->limit(5)->get(),
        ]);
    });

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('toast', [
            'type'    => 'info',
            'title'   => 'Keluar dari Sistem',
            'message' => 'Sesi Anda telah berakhir.',
        ]);
    });

    Route::post('/password', function (Request $request) {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'password_lama.current_password' => 'Password saat ini salah.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);
        $request->user()->update(['password' => $data['password']]);
        return back()->with('info', 'Password berhasil diganti.');
    });

    /* Seksi: ajukan permintaan */
    Route::get('/ajukan', function () {
        abort_unless(auth()->user()->role === 'seksi', 403);
        return view('ajukan', ['barangs' => \App\Models\Barang::orderBy('nama')->get()]);
    });

    Route::post('/ajukan', function (Request $request) {
        $user = $request->user();
        abort_unless($user->role === 'seksi' && $user->bagian_id, 403);
        $data = $request->validate([
            'keperluan' => 'required|max:200',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|distinct|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], ['items.*.barang_id.distinct' => 'Barang yang sama dipilih lebih dari sekali.']);

        $baris = [];
        foreach ($data['items'] as $item) {
            $b = \App\Models\Barang::find($item['barang_id']);
            if ($item['jumlah'] > $b->saldo) {
                return back()->withInput()->withErrors(['items' => "Saldo {$b->nama} tinggal {$b->saldo} {$b->satuan}."]);
            }
            $baris[] = ['barang_id' => $b->id, 'satuan' => $b->satuan, 'jumlah' => $item['jumlah']];
        }

        DB::transaction(function () use ($user, $data, $baris) {
            Permintaan::create([
                'bagian_id' => $user->bagian_id,
                'user_id' => $user->id,
                'keperluan' => $data['keperluan'],
                'status' => 'menunggu',
            ])->items()->createMany($baris);
        });

        return redirect('/riwayat')->with('info', 'Permintaan berhasil diajukan. Mohon tunggu persetujuan admin.');
    });

                Route::get('/notifikasi/hitung', function (Request $request) {
        $u = $request->user();
        $Cache = \Illuminate\Support\Facades\Cache::class;
        $Rb = \App\Models\RequestBarang::class;

        // tanda perubahan: berubah kalau ada data baru atau statusnya diproses
        $tanda = fn ($q) => md5(json_encode($q->selectRaw('COUNT(*) as n, MAX(updated_at) as t')->first()));

        if ($u->role === 'admin') {
            return response()->json([
                'permintaan' => Permintaan::where('status', 'menunggu')->count(),
                'request-barang' => DB::table('request_barangs')->where('status', 'menunggu')->count(),
                'versi' => md5($tanda(Permintaan::query()).$tanda($Rb::query())),
            ]);
        }

        // jumlah yang baru diproses admin sejak terakhir dilihat
        $baca = function (string $kunci, bool $tandai, $query) use ($Cache) {
            $terakhir = $Cache::get($kunci);
            if ($tandai || ! $terakhir) {
                $Cache::forever($kunci, now()->toDateTimeString());
                return 0;
            }
            return $query->where('updated_at', '>', $terakhir)->count();
        };

        $riwayat = 0; $request_baru = 0;
        if ($u->bagian_id) {
            $riwayat = $baca('riwayat_dilihat_'.$u->id, $request->boolean('riwayat'),
                Permintaan::where('bagian_id', $u->bagian_id)->whereIn('status', ['disetujui', 'ditolak']));
            $request_baru = $baca('request_dilihat_'.$u->id, $request->boolean('request'),
                $Rb::where('bagian_id', $u->bagian_id)->whereIn('status', ['disetujui', 'ditolak']));
        }

        return response()->json([
            'riwayat' => $riwayat,
            'request-barang' => $request_baru,
            'versi' => md5($tanda(Permintaan::where('bagian_id', $u->bagian_id)).$tanda($Rb::where('bagian_id', $u->bagian_id))),
        ]);
    });
    
     Route::get('/riwayat', function (Request $request) {
        $u = auth()->user();
        abort_unless($u->role === 'seksi', 403);
        \Illuminate\Support\Facades\Cache::forever('riwayat_dilihat_'.$u->id, now()->toDateTimeString());
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);

        $status = $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'menunggu', 'disetujui', 'ditolak', 'dibatalkan'], true)) $status = 'semua';
        $q = trim((string) $request->query('q', ''));
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');
        $per = (int) $request->query('per', 8);
        if (! in_array($per, [5, 8, 10, 20], true)) $per = 8;

        $query = Permintaan::with(['items.barang', 'diprosesOleh', 'bagian', 'user'])
            ->where('bagian_id', $u->bagian_id)->latest();

        if ($status !== 'semua') $query->where('status', $status);
        if ($dari) $query->whereDate('created_at', '>=', $dari);
        if ($sampai) $query->whereDate('created_at', '<=', $sampai);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('keperluan', 'like', "%$q%")
                  ->orWhere('nomor_spb', 'like', "%$q%")
                  ->orWhereHas('items', fn ($i) => $i->where('nama_barang_baru', 'like', "%$q%")
                      ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%$q%")->orWhere('kode', 'like', "%$q%")));
                if (preg_match('/REQ-\d{4}-0*(\d+)/i', $q, $m)) $w->orWhere('id', (int) $m[1]);
            });
        }

        return view('riwayat', [
            'daftar' => $query->paginate($per)->withQueryString(),
            'status' => $status, 'q' => $q, 'dari' => $dari, 'sampai' => $sampai, 'per' => $per,
        ]);
    });

    Route::put('/riwayat/{permintaan}', function (Request $request, Permintaan $permintaan) {
        $u = $request->user();
        abort_unless($u->role === 'seksi' && $permintaan->bagian_id == $u->bagian_id, 403);

        $data = $request->validate([
            'keperluan' => 'required|max:200',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($permintaan, $data) {
            $p = Permintaan::with('items.barang')->where('id', $permintaan->id)->lockForUpdate()->firstOrFail();
            abort_unless($p->status === 'menunggu', 403);

            foreach ($p->items as $item) {
                if (! array_key_exists($item->id, $data['jumlah'])) continue;
                $jml = (int) $data['jumlah'][$item->id];
                if ($item->barang && $jml > (int) $item->barang->saldo) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah {$item->barang->nama} ({$jml}) melebihi saldo ({$item->barang->saldo}).",
                    ]);
                }
                $item->update(['jumlah' => $jml, 'jumlah_disetujui' => null]);
            }
            $p->update(['keperluan' => $data['keperluan']]);
        });

        return back()->with('info', 'Permintaan berhasil diubah.');
    });

    Route::post('/riwayat/{permintaan}/batal', function (Request $request, Permintaan $permintaan) {
        $u = $request->user();
        abort_unless($u->role === 'seksi' && $permintaan->bagian_id == $u->bagian_id, 403);

        DB::transaction(function () use ($permintaan) {
            $p = Permintaan::where('id', $permintaan->id)->lockForUpdate()->firstOrFail();
            abort_unless($p->status === 'menunggu', 403);
            $p->update(['status' => 'dibatalkan']);
        });

        return back()->with('info', 'Permintaan dibatalkan.');
    });

    /* Request barang baru (seksi dan admin) */
    Route::get('/request-barang', function (Request $request) {
        $u = auth()->user();
        $status = $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'menunggu', 'disetujui', 'ditolak'], true)) $status = 'semua';
        $q = trim((string) $request->query('q', ''));
        $bagianId = $request->query('bagian');
        $per = (int) $request->query('per', 8);
        if (! in_array($per, [5, 8, 10, 20], true)) $per = 8;

        $query = \App\Models\RequestBarang::with(['bagian', 'user'])->latest();
        if ($u->role !== 'admin') $query->where('bagian_id', $u->bagian_id);
        if ($status !== 'semua') $query->where('status', $status);
        if ($bagianId) $query->where('bagian_id', $bagianId);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nama_barang', 'like', "%$q%")
                  ->orWhere('keperluan', 'like', "%$q%")
                  ->orWhereHas('bagian', fn ($b) => $b->where('nama', 'like', "%$q%"));
            });
        }

        return view('admin.request-barang', [
            'daftar' => $query->paginate($per)->withQueryString(),
            'status' => $status, 'q' => $q, 'bagianId' => $bagianId, 'per' => $per,
            'bagians' => \App\Models\Bagian::orderBy('nama')->get(),
        ]);
    });

    Route::post('/request-barang', function (Request $request) {
        $u = $request->user();
        abort_unless($u->role === 'seksi' && $u->bagian_id, 403);
        $data = $request->validate([
            'nama_barang' => 'required|max:150',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|max:20',
            'keperluan' => 'nullable|max:200',
        ]);
        \App\Models\RequestBarang::create($data + [
            'bagian_id' => $u->bagian_id,
            'user_id' => $u->id,
            'satuan' => strtoupper($data['satuan']),
            'status' => 'menunggu',
        ]);
        return back()->with('info', 'Request barang baru berhasil dikirim.');
    });
});

/* ---------- Khusus admin ---------- */
Route::middleware(['auth', 'can:admin'])->group(function () {

    /* Permintaan masuk */
    Route::get('/permintaan', function (Request $request) {
        $status = $request->query('status', 'semua');
        if (! in_array($status, ['menunggu', 'disetujui', 'ditolak', 'semua'], true)) $status = 'semua';
        $q = trim((string) $request->query('q', ''));
        $bagianId = $request->query('bagian');

        $per = (int) $request->query('per', 8);
        if (! in_array($per, [5, 8, 10, 20], true)) $per = 8;
        $query = Permintaan::with(['bagian', 'user', 'diprosesOleh', 'items.barang'])
            ->orderByDesc('created_at')->orderByDesc('id');

        if ($status !== 'semua') $query->where('status', $status);
        if ($bagianId) $query->where('bagian_id', $bagianId);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('keperluan', 'like', "%$q%")
                  ->orWhere('nomor_spb', 'like', "%$q%")
                  ->orWhereHas('bagian', fn ($b) => $b->where('nama', 'like', "%$q%"))
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%"))
                  ->orWhereHas('items.barang', fn ($b) => $b->where('nama', 'like', "%$q%")->orWhere('kode', 'like', "%$q%"));
            });
        }

        return view('admin.permintaan', [
            'permintaans' => $query->paginate($per)->withQueryString(),
            'per' => $per,
            'status' => $status,
            'q' => $q,
            'bagianId' => $bagianId,
            'bagians' => \App\Models\Bagian::orderBy('nama')->get(),
        ]);
    })->name('permintaan.index');

    Route::post('/permintaan/{permintaan}/jumlah', function (Request $request, Permintaan $permintaan) {
        if ($permintaan->status !== 'menunggu') {
            return back()->with('galat', 'Hanya permintaan berstatus menunggu yang jumlahnya dapat diubah.');
        }

        $validated = $request->validate([
            'jumlah_disetujui' => ['required', 'array', 'min:1'],
            'jumlah_disetujui.*' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah_disetujui.required' => 'Data jumlah barang wajib diisi.',
            'jumlah_disetujui.*.integer' => 'Jumlah disetujui harus berupa bilangan bulat.',
            'jumlah_disetujui.*.min' => 'Jumlah disetujui minimal 1.',
        ]);

        DB::transaction(function () use ($permintaan, $validated) {
            $locked = Permintaan::where('id', $permintaan->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Permintaan ini sudah diproses sebelumnya.']);
            }

            foreach ($locked->items()->get() as $item) {
                if (! array_key_exists($item->id, $validated['jumlah_disetujui'])) continue;
                $qtyBaru = (int) $validated['jumlah_disetujui'][$item->id];

                if ($item->barang_id) {
                    $barang = DB::table('barangs')->where('id', $item->barang_id)->lockForUpdate()->first();
                    if (! $barang) {
                        throw ValidationException::withMessages(['jumlah_disetujui' => 'Barang tidak ditemukan di master data.']);
                    }
                    if ((int) $barang->saldo < $qtyBaru) {
                        throw ValidationException::withMessages([
                            'jumlah_disetujui' => "Jumlah disetujui untuk {$barang->nama} ({$qtyBaru}) melebihi saldo tersedia ({$barang->saldo} {$barang->satuan}).",
                        ]);
                    }
                }
                $item->update(['jumlah_disetujui' => $qtyBaru]);
            }
        });

        return back()->with('sukses', 'Jumlah barang disetujui berhasil disimpan.');
    })->name('permintaan.jumlah');

    Route::post('/permintaan/{permintaan}/setujui', function (Request $request, Permintaan $permintaan) {
        $validated = $request->validate([
            'jumlah_disetujui' => ['nullable', 'array'],
            'jumlah_disetujui.*' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah_disetujui.*.integer' => 'Jumlah disetujui harus berupa bilangan bulat.',
            'jumlah_disetujui.*.min' => 'Jumlah disetujui minimal 1.',
        ]);

        $peringatan = null;

        $nomorTerbit = DB::transaction(function () use ($permintaan, $validated, &$peringatan) {
            $locked = Permintaan::where('id', $permintaan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Permintaan ini sudah diproses dan tidak dapat disetujui ulang.']);
            }

            $items = PermintaanItem::where('permintaan_id', $locked->id)
                ->orderBy('barang_id')->orderBy('id')->lockForUpdate()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Permintaan ini tidak memiliki daftar barang.']);
            }

            $sekarang = now();
            $tahun = (int) $sekarang->format('Y');
            $bulan = (int) $sekarang->format('m');
            $tanggal = (int) $sekarang->format('d');
            $tanggalSql = $sekarang->toDateString();

            $bagian = $locked->bagian ?? \App\Models\Bagian::find($locked->bagian_id);
            $seksi = $bagian?->nama ?? '';

            $format = $bagian?->format_nomor_spb;
            $nomorUrut = (int) (Permintaan::where('tahun', $tahun)->where('bagian_id', $locked->bagian_id)->lockForUpdate()->max('nomor_urut') ?? 0) + 1;
            if ($bagian && $bagian->nomor_mulai && $bagian->nomor_mulai > $nomorUrut) {
                $nomorUrut = (int) $bagian->nomor_mulai;
            }
            // pastikan nomor_spb dan kombinasi tahun+nomor_urut unik (hindari duplikat)
            $coba = $nomorUrut;
            while (true) {
                $nomorSpbCoba = empty($format)
                    ? sprintf('SPB-%02d/%s', $coba, $sekarang->format('Ymd'))
                    : str_replace(
                        ['{urut}', '{tahun}', '{bulan}', '{tanggal}', '{seksi}'],
                        [str_pad((string) $coba, 2, '0', STR_PAD_LEFT), (string) $tahun, str_pad((string) $bulan, 2, '0', STR_PAD_LEFT), str_pad((string) $tanggal, 2, '0', STR_PAD_LEFT), $seksi],
                        $format
                    );
                $ada = \App\Models\Permintaan::where('nomor_spb', $nomorSpbCoba)->exists()
                    || \App\Models\Permintaan::where('tahun', $tahun)->where('nomor_urut', $coba)->exists();
                if (! $ada) {
                    $nomorUrut = $coba;
                    break;
                }
                $coba++;
            }

            $nomorSpb = empty($format)
                ? sprintf('SPB-%02d/%s', $nomorUrut, $sekarang->format('Ymd'))
                : str_replace(
                    ['{urut}', '{tahun}', '{bulan}', '{tanggal}', '{seksi}'],
                    [str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT), (string) $tahun, str_pad((string) $bulan, 2, '0', STR_PAD_LEFT), str_pad((string) $tanggal, 2, '0', STR_PAD_LEFT), $seksi],
                    $format
                );

            $inputJumlah = $validated['jumlah_disetujui'] ?? [];
            $rencana = [];

            foreach ($items as $item) {
                if (! $item->barang_id) {
                    throw ValidationException::withMessages(['items' => 'Terdapat item barang baru yang belum terdaftar di Data Barang.']);
                }

                $qty = array_key_exists($item->id, $inputJumlah)
                    ? (int) $inputJumlah[$item->id]
                    : (int) ($item->jumlah_disetujui ?? $item->jumlah);

                if ($qty < 1) {
                    throw ValidationException::withMessages(['jumlah_disetujui' => 'Jumlah barang yang disetujui harus minimal 1.']);
                }

                $barang = DB::table('barangs')->where('id', $item->barang_id)->lockForUpdate()->first();
                if (! $barang) {
                    throw ValidationException::withMessages(['items' => 'Salah satu barang tidak ditemukan.']);
                }
                if ((int) $barang->saldo < $qty) {
                    throw ValidationException::withMessages([
                        'saldo' => "Saldo {$barang->nama} tidak mencukupi (tersedia {$barang->saldo} {$barang->satuan}, akan disetujui {$qty} {$barang->satuan}). Saldo tidak boleh minus.",
                    ]);
                }
                $rencana[] = ['item' => $item, 'qty' => $qty];
            }

            foreach ($rencana as $row) {
                $item = $row['item'];
                $qty = $row['qty'];

                $segar = DB::table('barangs')->where('id', $item->barang_id)->lockForUpdate()->first();
                if ((int) $segar->saldo < $qty) {
                    throw ValidationException::withMessages(['saldo' => "Saldo {$segar->nama} tidak mencukupi untuk total permintaan."]);
                }
                $saldoSetelah = (int) $segar->saldo - $qty;

                DB::table('barangs')->where('id', $segar->id)->update(['saldo' => $saldoSetelah, 'updated_at' => $sekarang]);
                $item->update(['jumlah_disetujui' => $qty]);

                DB::table('stok_mutasis')->insert([
                    'barang_id' => $segar->id,
                    'jenis' => 'keluar',
                    'jumlah' => -$qty,
                    'saldo_setelah' => $saldoSetelah,
                    'permintaan_id' => $locked->id,
                    'tanggal' => $tanggalSql,
                    'keterangan' => "Pengeluaran barang sesuai {$nomorSpb}",
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }

            $locked->update([
                'status' => 'disetujui',
                'nomor_urut' => $nomorUrut,
                'tahun' => $tahun,
                'nomor_spb' => $nomorSpb,
                'tanggal_disetujui' => $tanggalSql,
                'diproses_oleh' => Auth::id(),
            ]);

            $kasie = $locked->user;
            if (! $kasie?->nip || ! $kasie?->jabatan) {
                $peringatan = 'NIP Kepala Seksi belum diisi, lengkapi di Bagian & Akun.';
            }

            try {
                Spmb::terbitkan($locked, Auth::user());
            } catch (\Throwable $e) {
                report($e);
                throw ValidationException::withMessages(['spmb' => 'SPMB gagal dibuat, persetujuan dibatalkan.']);
            }

            return $nomorSpb;
        });

        $pesan = "Permintaan disetujui. SPB diterbitkan dengan nomor {$nomorTerbit}.";
        if ($peringatan) {
            $pesan .= ' ' . $peringatan;
        }
        return back()->with('sukses', $pesan);
    })->name('permintaan.setujui');

    Route::post('/permintaan/{permintaan}/terbitkan-spmb', function (Request $request, Permintaan $permintaan) {
        abort_unless($permintaan->status === 'disetujui', 403);
        abort_unless(! $permintaan->spmb, 403);

        $request->validate([
            'tanggal_dikeluarkan' => 'nullable|date',
            'tanggal_surat' => 'nullable|date',
        ]);

        try {
            Spmb::terbitkan(
                $permintaan->load(['user', 'bagian']),
                Auth::user(),
                $request->tanggal_dikeluarkan,
                $request->tanggal_surat
            );
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['spmb' => 'SPMB gagal dibuat: '.$e->getMessage()]);
        }

        return back()->with('sukses', 'SPMB berhasil diterbitkan.');
    })->name('permintaan.terbitkan-spmb');

    Route::put('/spmb/{spmb}/tanggal', function (Request $request, Spmb $spmb) {
        $data = $request->validate([
            'tanggal_dikeluarkan' => 'required|date',
            'tanggal_surat' => 'required|date',
        ]);
        $spmb->update($data);
        return back()->with('sukses', 'Tanggal SPMB berhasil diperbarui.');
    })->name('spmb.tanggal');

    Route::post('/permintaan/{permintaan}/tolak', function (Request $request, Permintaan $permintaan) {
        $validated = $request->validate([
            'alasan_tolak' => ['required', 'string', 'max:255'],
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi.',
            'alasan_tolak.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($permintaan, $validated) {
            $locked = Permintaan::where('id', $permintaan->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Permintaan ini sudah diproses sebelumnya.']);
            }
            $locked->update([
                'status' => 'ditolak',
                'alasan_tolak' => trim($validated['alasan_tolak']),
                'diproses_oleh' => Auth::id(),
            ]);
        });

        return back()->with('sukses', 'Permintaan berhasil ditolak beserta alasannya.');
    })->name('permintaan.tolak');

    /* Request barang baru: proses admin */
    Route::post('/request-barang/{rb}/setujui', function (Request $request, \App\Models\RequestBarang $rb) {
        abort_unless($rb->status === 'menunggu', 403);
        $data = $request->validate(['catatan_admin' => 'required|max:255']);
        $rb->update(['status' => 'disetujui', 'catatan_admin' => $data['catatan_admin']]);
        return back()->with('info', 'Request disetujui.');
    });

    Route::post('/request-barang/{rb}/tolak', function (Request $request, \App\Models\RequestBarang $rb) {
        abort_unless($rb->status === 'menunggu', 403);
        $data = $request->validate(['catatan_admin' => 'required|max:255']);
        $rb->update(['status' => 'ditolak', 'catatan_admin' => $data['catatan_admin']]);
        return back()->with('info', 'Request ditolak.');
    });

    /* Data barang */
    Route::get('/barang', function (Request $request) {
        $status = $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'tersedia', 'menipis', 'habis'], true)) $status = 'semua';
        $q = trim((string) $request->query('q', ''));
        $per = (int) $request->query('per', 10);
        if (! in_array($per, [5, 8, 10, 20], true)) $per = 10;

        $query = \App\Models\Barang::orderBy('kode');
        if ($q !== '') {
            $query->where(fn ($w) => $w->where('kode', 'like', "%$q%")
                ->orWhere('nama', 'like', "%$q%")->orWhere('satuan', 'like', "%$q%"));
        }
        if ($status === 'tersedia') $query->whereColumn('saldo', '>', 'stok_minimum');
        if ($status === 'menipis') $query->where('saldo', '>', 0)->whereColumn('saldo', '<=', 'stok_minimum');
        if ($status === 'habis') $query->where('saldo', 0);

        return view('admin.barang', [
            'barangs' => $query->paginate($per)->withQueryString(),
            'status' => $status,
            'q' => $q,
            'per' => $per,
        ]);
    });
    
    Route::post('/barang', function (Request $request) {
        $data = $request->validate([
            'kode' => 'required|alpha_num|max:20|unique:barangs,kode',
            'nama' => 'required|max:150',
            'satuan' => 'required|max:20',
            'saldo' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);
        $data['satuan'] = strtoupper($data['satuan']);
        \App\Models\Barang::create($data);
        return back()->with('info', 'Barang ditambahkan.');
    });

    Route::put('/barang/{barang}', function (Request $request, \App\Models\Barang $barang) {
        $data = $request->validate([
            'kode' => 'required|alpha_num|max:20|unique:barangs,kode,'.$barang->id,
            'nama' => 'required|max:150',
            'satuan' => 'required|max:20',
            'saldo' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);
        $data['satuan'] = strtoupper($data['satuan']);

        DB::transaction(function () use ($barang, $data) {
            $lama = (int) $barang->saldo;
            $barang->update($data);
            if ((int) $data['saldo'] !== $lama) {
                DB::table('stok_mutasis')->insert([
                    'barang_id' => $barang->id,
                    'jenis' => 'koreksi',
                    'jumlah' => (int) $data['saldo'] - $lama,
                    'saldo_setelah' => (int) $data['saldo'],
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Koreksi manual oleh admin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
        return back()->with('info', 'Barang diperbarui.');
    });

    Route::delete('/barang/{barang}', function (\App\Models\Barang $barang) {
        DB::transaction(fn () => $barang->hapusPermanen());
        return back()->with('info', 'Barang dihapus.');
    });

    Route::post('/barang/import', function (Request $request) {
        $request->validate(['file' => 'required|file|mimes:xlsx|max:5120']);
        $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->file('file')->getRealPath())
            ->getActiveSheet()->toArray(null, true, false, false);

        $kolom = null; $sukses = 0; $gagal = 0; $lewat = 0;
        foreach ($rows as $row) {
            if (! $kolom) {
                $h = array_map(fn ($v) => strtolower(trim((string) $v)), $row);
                if (! array_diff(['kode barang', 'nama barang', 'satuan', 'saldo di sistem'], $h)) $kolom = array_flip($h);
                continue;
            }
            $asli = $row[$kolom['kode barang']];
            if ($asli === null || $asli === '') continue;
            $kode = is_string($asli) ? preg_replace('/\D/', '', $asli) : '';
            $nama = trim((string) $row[$kolom['nama barang']]);
            $satuan = strtoupper(trim((string) $row[$kolom['satuan']]));
            $saldo = $row[$kolom['saldo di sistem']];

            if ($kode === '' || strlen($kode) > 20 || $nama === '' || $satuan === '' || ! is_numeric($saldo) || $saldo < 0) {
                $gagal++;
                continue;
            }
            if ($request->input('mode') === 'saldo' && (float) $saldo <= 0) { $lewat++; continue; }
            \App\Models\Barang::updateOrCreate(['kode' => $kode], compact('nama', 'satuan', 'saldo'));
            $sukses++;
        }

        if (! $kolom) return back()->withErrors(['file' => 'Judul kolom tidak ditemukan.']);
        return back()->with('info', "$sukses barang masuk, $lewat dilewati (saldo kosong), $gagal baris tidak valid.");
    });

    Route::get('/barang/export', function () {
        $tengah = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
        $kanan  = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT;
        $tipis  = \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN;
        $tebal  = \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM;

        $ss = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $ws = $ss->getActiveSheet();
        $ws->setTitle('Bahan Opname');
        $ws->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        // Judul
        $ws->mergeCells('A1:F1');
        $ws->setCellValue('A1', 'BAHAN OPNAME');
        $ws->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $ws->mergeCells('A2:F2');
        $ws->setCellValue('A2', 'NO : ..................................................');
        $ws->getStyle('A1:A2')->getAlignment()->setHorizontal($tengah);

        // Kop
        $ws->mergeCells('A4:D4');
        $ws->setCellValue('A4', 'KODE UAKPB : 015.08.1200.527141.000.KD');
        $ws->mergeCells('A5:D5');
        $ws->setCellValue('A5', 'UAKPB : KANTOR PELAYANAN PERBENDAHARAAN NEGARA TASIKMALAYA');
        $ws->setCellValue('E4', 'Tanggal Cetak :');
        $ws->setCellValue('F4', now()->format('d/m/Y H.i.s'));
        $ws->setCellValue('E5', 'Tanggal Opnam :');
        $ws->setCellValue('F5', '......................................');

        // Judul kolom
        $head = 8;
        $ws->fromArray(['No.', 'Kode Barang', 'Nama Barang', 'Satuan', 'Saldo di Sistem', 'Hasil Opsik'], null, "A$head");
        $ws->getStyle("A$head:F$head")->getAlignment()->setHorizontal($tengah)->setVertical($tengah);
        $ws->getStyle("A$head:F$head")->getBorders()->getAllBorders()->setBorderStyle($tebal);
        $ws->getRowDimension($head)->setRowHeight(24);

        // Data
        $baris = $head + 1;
        foreach (\App\Models\Barang::orderBy('kode')->get() as $i => $b) {
            $ws->setCellValue("A$baris", $i + 1);
            $ws->setCellValueExplicit("B$baris", (string) $b->kode, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $ws->setCellValue("C$baris", $b->nama);
            $ws->setCellValue("D$baris", $b->satuan);
            $ws->setCellValue("E$baris", $b->saldo);
            $ws->getRowDimension($baris)->setRowHeight(18);
            $baris++;
        }
        $akhir = $baris - 1;

        if ($akhir >= $head + 1) {
            $ws->getStyle("A".($head + 1).":F$akhir")->getBorders()->getAllBorders()->setBorderStyle($tipis);
            $ws->getStyle("A".($head + 1).":B$akhir")->getAlignment()->setHorizontal($tengah);
            $ws->getStyle("D".($head + 1).":D$akhir")->getAlignment()->setHorizontal($tengah);
            $ws->getStyle("E".($head + 1).":E$akhir")->getAlignment()->setHorizontal($kanan);
            $ws->getStyle("A".($head + 1).":F$akhir")->getAlignment()->setVertical($tengah);
        }

        // Lebar kolom
        foreach (['A' => 7, 'B' => 22, 'C' => 42, 'D' => 12, 'E' => 18, 'F' => 22] as $k => $w) {
            $ws->getColumnDimension($k)->setWidth($w);
        }

        // Pengaturan cetak: F4 (Folio), judul kolom diulang, nomor halaman di bawah
        $ps = $ws->getPageSetup();
        $ps->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_FOLIO);
        $ps->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT);
        $ps->setFitToPage(true);
        $ps->setFitToWidth(1);
        $ps->setFitToHeight(0);
        $ps->setRowsToRepeatAtTopByStartAndEnd($head, $head);
        $ws->getHeaderFooter()->setOddFooter('&RHalaman &P dari &N');

        return response()->streamDownload(
            fn () => (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($ss))->save('php://output'),
            'bahan-opname-'.now()->format('Ymd').'.xlsx'
        );
    });

    Route::get('/barang/export-pdf', function () {
        $barangs = \App\Models\Barang::orderBy('kode')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.barang-pdf', compact('barangs'))
            ->setPaper([0, 0, 595.28, 841.89], 'portrait'); // A4 210x297 mm

        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->getFont('Helvetica', 'normal');
        $dompdf->getCanvas()->page_text(449, 93, '{PAGE_NUM} dari {PAGE_COUNT}', $font, 7.5, [0, 0, 0]);

        return $pdf->stream('data-barang-'.now()->format('Ymd').'.pdf');
    });

    /* Bagian & Akun (gabungan) */
    Route::redirect('/akun', '/bagian');

    Route::get('/bagian', function (Request $request) {
        $status = $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'aktif', 'nonaktif'], true)) $status = 'semua';
        $q = trim((string) $request->query('q', ''));

        $rows = collect();
        foreach (\App\Models\User::where('role', 'admin')->get() as $u) {
            $rows->push((object) ['bagian' => null, 'user' => $u, 'aktif' => (bool) $u->aktif]);
        }
        foreach (\App\Models\Bagian::with('users')->orderBy('nama')->get() as $b) {
            $rows->push((object) ['bagian' => $b, 'user' => $b->users->first(), 'aktif' => (bool) $b->aktif]);
        }

        if ($status === 'aktif') $rows = $rows->where('aktif', true);
        if ($status === 'nonaktif') $rows = $rows->where('aktif', false);
        if ($q !== '') {
            $rows = $rows->filter(function ($r) use ($q) {
                $teks = implode(' ', [$r->bagian?->kode, $r->bagian?->nama, $r->user?->username, $r->user?->name, $r->user?->nip, $r->user?->jabatan]);
                return str_contains(strtolower($teks), strtolower($q));
            });
        }

        return view('admin.bagian', ['rows' => $rows->values(), 'status' => $status, 'q' => $q]);
    });

            Route::post('/bagian', function (Request $request) {
        $data = $request->validate([
            'peran' => 'required|in:seksi,admin',
            'bagian_id' => 'nullable|required_if:peran,seksi|exists:bagians,id',
            'username' => 'required|alpha_dash|max:30|unique:users,username',
            'password' => 'required|min:6',
            'name' => 'required|max:100',
            'nip' => 'nullable|digits:18',
            'jabatan' => 'nullable|max:100',
        ]);

        \App\Models\User::create([
            'username' => $data['username'],
            'password' => $data['password'],
            'name' => $data['name'],
            'nip' => $data['nip'] ?? null,
            'jabatan' => $data['jabatan'] ?? null,
            'role' => $data['peran'],
            'bagian_id' => $data['peran'] === 'seksi' ? $data['bagian_id'] : null,
            'aktif' => true,
        ]);

        return back()->with('info', 'Akun berhasil ditambahkan.');
    });

    Route::put('/bagian/{bagian}', function (Request $request, \App\Models\Bagian $bagian) {
        $data = $request->validate([
            'kode' => 'required|alpha_num|max:20|unique:bagians,kode,'.$bagian->id,
            'nama' => 'required|max:100|unique:bagians,nama,'.$bagian->id,
            'unit' => 'nullable|max:200',
            'name' => 'nullable|max:100',
            'nip' => 'nullable|digits:18',
            'jabatan' => 'nullable|max:100',
            'username' => 'nullable|alpha_dash|max:30|unique:users,username',
            'format_nomor_spb' => 'nullable|string|max:100',
            'nomor_mulai' => 'nullable|integer|min:1',
        ]);
        $aktif = $request->boolean('aktif');
        $user = $bagian->users()->first();

        DB::transaction(function () use ($request, $data, $bagian, $user, $aktif) {
            $bagian->update([
                'kode' => strtoupper($data['kode']), 'nama' => $data['nama'],
                'unit' => $data['unit'] ?? null, 'aktif' => $aktif,
                'format_nomor_spb' => filled($data['format_nomor_spb'] ?? null) ? $data['format_nomor_spb'] : null,
                'nomor_mulai' => filled($data['nomor_mulai'] ?? null) ? (int) $data['nomor_mulai'] : null,
            ]);

            if ($user) {
                $user->update([
                    'name' => $data['name'] ?: $user->name,
                    'nip' => $data['nip'] ?? null, 'jabatan' => $data['jabatan'] ?? null, 'aktif' => $aktif,
                ]);
            } elseif (filled($data['username'] ?? null)) {
                $baru = $request->validate(['password' => 'required|min:6', 'name' => 'required|max:100']);
                \App\Models\User::create([
                    'username' => $data['username'], 'password' => $baru['password'], 'name' => $baru['name'],
                    'nip' => $data['nip'] ?? null, 'jabatan' => $data['jabatan'] ?? null,
                    'role' => 'seksi', 'bagian_id' => $bagian->id, 'aktif' => $aktif,
                ]);
            }
        });
        return back()->with('info', 'Data seksi diperbarui.');
    });

    Route::patch('/bagian/{bagian}/status', function (\App\Models\Bagian $bagian) {
        $baru = ! $bagian->aktif;
        $bagian->update(['aktif' => $baru]);
        $bagian->users()->update(['aktif' => $baru]);
        return back()->with('info', $baru ? 'Seksi diaktifkan.' : 'Seksi dan akunnya dinonaktifkan.');
    });

    Route::put('/bagian/{bagian}/penomoran', function (Request $request, \App\Models\Bagian $bagian) {
        $data = $request->validate([
            'format_nomor_spb' => 'nullable|string|max:100',
            'nomor_mulai' => 'nullable|integer|min:1',
            'format_nomor_spmb_dok' => 'nullable|string|max:100',
            'nomor_mulai_spmb' => 'nullable|integer|min:1',
        ]);

        if (filled($data['format_nomor_spmb_dok'] ?? null) && ! str_contains($data['format_nomor_spmb_dok'], '{urut}')) {
            return back()->withErrors(['format_nomor_spmb_dok' => 'Format SPMB harus mengandung placeholder {urut}.'])->withInput();
        }

        $bagian->update([
            'format_nomor_spb' => filled($data['format_nomor_spb'] ?? null) ? $data['format_nomor_spb'] : null,
            'nomor_mulai' => filled($data['nomor_mulai'] ?? null) ? (int) $data['nomor_mulai'] : null,
            'format_nomor_spmb_dok' => filled($data['format_nomor_spmb_dok'] ?? null) ? $data['format_nomor_spmb_dok'] : null,
            'nomor_mulai_spmb' => filled($data['nomor_mulai_spmb'] ?? null) ? (int) $data['nomor_mulai_spmb'] : null,
        ]);

        return back()->with('info', 'Penomoran SPB diperbarui.');
    });

    Route::put('/akun/{user}', function (Request $request, \App\Models\User $user) {
        $data = $request->validate([
            'peran' => 'required|in:seksi,admin',
            'bagian_id' => 'nullable|required_if:peran,seksi|exists:bagians,id',
            'name' => 'required|max:100',
            'nip' => 'nullable|digits:18',
            'jabatan' => 'nullable|max:100',
        ]);
        $aktif = $request->boolean('aktif');

        if ($user->id === auth()->id() && ($data['peran'] !== 'admin' || ! $aktif)) {
            return back()->withErrors(['akun' => 'Akun yang sedang dipakai tidak boleh diubah perannya atau dinonaktifkan.']);
        }

        $bagianId = $data['peran'] === 'seksi' ? $data['bagian_id'] : null;

        DB::transaction(function () use ($user, $data, $bagianId, $aktif) {
            $user->update([
                'role' => $data['peran'],
                'bagian_id' => $bagianId,
                'name' => $data['name'],
                'nip' => $data['nip'] ?? null,
                'jabatan' => $data['jabatan'] ?? null,
                'aktif' => $aktif,
            ]);
            if ($bagianId) {
                \App\Models\Bagian::where('id', $bagianId)->update(['aktif' => $aktif]);
            }
        });

        return back()->with('info', 'Akun diperbarui.');
    });

    Route::put('/akun/{user}/profil', function (Request $request, \App\Models\User $user) {
        abort_unless($user->role === 'admin', 403);
        $data = $request->validate([
            'name' => 'required|max:100',
            'nip' => 'nullable|digits:18',
            'jabatan' => 'nullable|max:100',
        ]);
        $user->update($data);
        return back()->with('info', 'Data admin diperbarui.');
    });

    Route::patch('/akun/{user}/password', function (Request $request, \App\Models\User $user) {
        $user->update($request->validate(['password' => 'required|min:6']));
        return back()->with('info', 'Password akun '.$user->username.' diganti.');
    });


Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::post('/barang/impor-pdf', function (Request $request) {
        $request->validate(['file' => 'required|file|mimes:pdf|max:10240']);

        try {
            $pdf = (new \Smalot\PdfParser\Parser())->parseFile($request->file('file')->getRealPath());
            $barisTeks = [];
            foreach ($pdf->getPages() as $halaman) {
                $kumpul = [];
                foreach ($halaman->getDataTm() as $item) {
                    $t = trim((string) $item[1]);
                    if ($t === '') continue;
                    $kumpul[(int) round(((float) $item[0][5]) / 3)][] = [(float) $item[0][4], $t];
                }
                krsort($kumpul);
                foreach ($kumpul as $sel) {
                    usort($sel, fn ($a, $b) => $a[0] <=> $b[0]);
                    $barisTeks[] = implode(' ', array_column($sel, 1));
                }
            }
            $teks = implode("\n", $barisTeks);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'PDF tidak dapat dibaca.']);
        }

        $rows = \App\Support\BacaBahanOpname::baca($teks);
        if (count($rows) === 0) {
            return back()->withErrors(['file' => 'Tabel barang tidak ditemukan. Pastikan ini PDF Bahan Opname hasil cetak sistem, bukan hasil scan.']);
        }

        $ada = \App\Models\Barang::whereIn('kode', array_column($rows, 'kode'))->get()->keyBy('kode');
        $baru = []; $ubah = []; $sama = 0;

        foreach ($rows as $r) {
            $b = $ada[$r['kode']] ?? null;
            if (! $b) { $baru[] = $r; continue; }
            if ((int) $b->saldo !== $r['saldo'] || $b->nama !== $r['nama'] || $b->satuan !== $r['satuan']) {
                $ubah[] = $r + ['lama' => (int) $b->saldo, 'nama_lama' => $b->nama];
            } else {
                $sama++;
            }
        }

        \Illuminate\Support\Facades\Cache::put('impor_pdf_'.$request->user()->id, $rows, now()->addMinutes(30));

        return view('admin.impor-pdf', [
            'total' => count($rows), 'baru' => $baru, 'ubah' => $ubah, 'sama' => $sama,
            'hapus' => \App\Models\Barang::whereNotIn('kode', array_column($rows, 'kode'))->get(),
            'nSaldo' => count(array_filter($rows, fn ($r) => $r['saldo'] > 0)),
            'hapusSaldo' => \App\Models\Barang::whereNotIn('kode', array_column(array_filter($rows, fn ($r) => $r['saldo'] > 0), 'kode'))->count(),
            'menunggu' => Permintaan::where('status', 'menunggu')->count(),
        ]);
    });

    Route::post('/barang/impor-pdf/simpan', function (Request $request) {
        $rows = \Illuminate\Support\Facades\Cache::pull('impor_pdf_'.$request->user()->id);
        if (! $rows) {
            return redirect('/barang')->withErrors(['file' => 'Pratinjau sudah kedaluwarsa. Unggah ulang PDF-nya.']);
        }
                if ($request->input('mode') === 'saldo') {
            $rows = array_values(array_filter($rows, fn ($r) => $r['saldo'] > 0));
            if (! $rows) {
                return redirect('/barang')->withErrors(['file' => 'Tidak ada barang yang punya saldo di PDF ini.']);
            }
        }

        $nBaru = 0; $nUbah = 0; $nHapus = 0;
        DB::transaction(function () use ($rows, &$nBaru, &$nUbah, &$nHapus) {
            $hariIni = now()->toDateString();
            foreach ($rows as $r) {
                $b = \App\Models\Barang::where('kode', $r['kode'])->lockForUpdate()->first();
                $lama = $b ? (int) $b->saldo : 0;

                if (! $b) {
                    $b = \App\Models\Barang::create(['kode' => $r['kode'], 'nama' => $r['nama'], 'satuan' => $r['satuan'], 'saldo' => $r['saldo']]);
                    $nBaru++;
                } else {
                    $berubah = $lama !== $r['saldo'] || $b->nama !== $r['nama'] || $b->satuan !== $r['satuan'];
                    $b->update(['nama' => $r['nama'], 'satuan' => $r['satuan'], 'saldo' => $r['saldo']]);
                    if ($berubah) $nUbah++;
                }

                if ($lama !== $r['saldo']) {
                    DB::table('stok_mutasis')->insert([
                        'barang_id' => $b->id, 'jenis' => 'impor', 'jumlah' => $r['saldo'] - $lama,
                        'saldo_setelah' => $r['saldo'], 'tanggal' => $hariIni,
                        'keterangan' => 'Impor PDF Bahan Opname', 'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }

            $kodeAda = array_column($rows, 'kode');
            foreach (\App\Models\Barang::whereNotIn('kode', $kodeAda)->get() as $lama) {
                $lama->hapusPermanen();
                $nHapus++;
            }
        });

        return redirect('/barang')->with('info', "Import selesai: $nBaru barang baru, $nUbah diperbarui, $nHapus dihapus (tidak ada di PDF).");
    });
});

});

Route::middleware('auth')->group(function () {
    Route::get('/spb/{permintaan}/cetak', function (Permintaan $permintaan) {
        abort_unless($permintaan->status === 'disetujui', 404);
        $u = auth()->user();
        abort_unless($u->role === 'admin' || $u->bagian_id == $permintaan->bagian_id, 403);
        return view('admin.spb-cetak', ['p' => $permintaan->load(['bagian', 'user', 'items.barang'])]);
    });

    Route::get('/spb/{permintaan}/excel', function (Permintaan $permintaan) {
        abort_unless($permintaan->status === 'disetujui', 404);
        $u = auth()->user();
        abort_unless($u->role === 'admin' || $u->bagian_id == $permintaan->bagian_id, 403);
        $permintaan->load(['bagian', 'user', 'items.barang']);
        return \App\Support\SpbExcel::unduh(
            \App\Support\SpbExcel::spb($permintaan),
            str_replace('/', '-', $permintaan->nomor_spb).'.xlsx'
        );
    });
});

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/laporan', function (Request $request) {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = \App\Support\Laporan::filter($request);
        $dasar = \App\Support\Laporan::query($f);

        $per = (int) $request->query('per', 10);
        if (! in_array($per, [5, 8, 10, 20], true)) $per = 10;

        $ids = (clone $dasar)->pluck('id');
        $items = PermintaanItem::whereIn('permintaan_id', $ids);

        return view('admin.laporan', [
            'daftar' => $dasar->paginate($per)->withQueryString(),
            'f' => $f,
            'per' => $per,
            'jumlahPermintaan' => $ids->count(),
            'jumlahItem' => (clone $items)->count(),
            'volume' => (int) (clone $items)->sum(DB::raw('COALESCE(jumlah_disetujui, jumlah)')),
            'bagians' => \App\Models\Bagian::orderBy('nama')->get(),
        ]);
    });

    Route::get('/laporan/export', function (Request $request) {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = \App\Support\Laporan::filter($request);
        return \App\Support\SpbExcel::unduh(
            \App\Support\SpbExcel::laporan(\App\Support\Laporan::query($f)->get(), $f),
            'laporan-'.$f['dari'].'-sd-'.$f['sampai'].'.xlsx'
        );
    });

    Route::get('/laporan/cetak', function (Request $request) {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = \App\Support\Laporan::filter($request);
        return view('admin.laporan-cetak', [
            'rows' => \App\Support\Laporan::query($f)->get(),
            'f' => $f,
            'bagian' => $f['bagian'] ? \App\Models\Bagian::find($f['bagian']) : null,
        ]);
    });
});
Route::middleware('auth')->group(function () {
    Route::get('/spb/{permintaan}/pdf', function (Permintaan $permintaan) {
        abort_unless($permintaan->status === 'disetujui', 404);
        $u = auth()->user();
        abort_unless($u->role === 'admin' || $u->bagian_id == $permintaan->bagian_id, 403);
        $permintaan->load(['bagian', 'user', 'items.barang']);
        $kertas = request()->query('kertas', 'a4');
        if (! in_array($kertas, ['f4', 'a4'], true)) $kertas = 'a4';
        return \App\Support\Dokumen::pdf(
            view('admin.spb-pdf', ['p' => $permintaan])->render(),
            str_replace('/', '-', $permintaan->nomor_spb).'.pdf',
            $kertas
        );
    });

    Route::get('/spb/{permintaan}/word', function (Permintaan $permintaan) {
        abort_unless($permintaan->status === 'disetujui', 404);
        $u = auth()->user();
        abort_unless($u->role === 'admin' || $u->bagian_id == $permintaan->bagian_id, 403);
        $permintaan->load(['bagian', 'user', 'items.barang']);
        $kertas = request()->query('kertas', 'a4');
        if (! in_array($kertas, ['f4', 'a4'], true)) $kertas = 'a4';
        return \App\Support\Dokumen::word(
            \App\Support\Dokumen::spbWord($permintaan),
            str_replace('/', '-', $permintaan->nomor_spb).'.docx',
            $kertas
        );
    });

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::get('/spmb/{spmb}/cetak', function (\App\Models\Spmb $spmb) {
            abort_unless($spmb->permintaan->status === 'disetujui', 404);
            $spmb->load(['permintaan.bagian', 'permintaan.user', 'permintaan.items.barang']);
            $kertas = request()->query('kertas', 'a4');
            if (! in_array($kertas, ['f4', 'a4'], true)) $kertas = 'a4';
            return view('admin.spmb-cetak', ['p' => $spmb, 'kertas' => $kertas]);
        });

        Route::get('/spmb/{spmb}/excel', function (\App\Models\Spmb $spmb) {
            abort_unless($spmb->permintaan->status === 'disetujui', 404);
            $spmb->load(['permintaan.bagian', 'permintaan.user', 'permintaan.items.barang']);
            return \App\Support\SpbExcel::unduh(
                \App\Support\SpbExcel::spmb($spmb),
                str_replace('/', '-', $spmb->nomor_spmb).'.xlsx'
            );
        });

        Route::get('/spmb/{spmb}/pdf', function (\App\Models\Spmb $spmb) {
            abort_unless($spmb->permintaan->status === 'disetujui', 404);
            $spmb->load(['permintaan.bagian', 'permintaan.user', 'permintaan.items.barang']);
            $kertas = request()->query('kertas', 'a4');
            if (! in_array($kertas, ['f4', 'a4'], true)) $kertas = 'a4';
            return \App\Support\Dokumen::pdf(
                view('admin.spmb-cetak', ['p' => $spmb])->render(),
                str_replace('/', '-', $spmb->nomor_spmb).'.pdf',
                $kertas
            );
        });

        Route::get('/spmb/{spmb}/word', function (\App\Models\Spmb $spmb) {
            abort_unless($spmb->permintaan->status === 'disetujui', 404);
            $spmb->load(['permintaan.bagian', 'permintaan.user', 'permintaan.items.barang']);
            $kertas = request()->query('kertas', 'a4');
            if (! in_array($kertas, ['f4', 'a4'], true)) $kertas = 'a4';
            return \App\Support\Dokumen::word(
                \App\Support\Dokumen::spmbWord($spmb),
                str_replace('/', '-', $spmb->nomor_spmb).'.docx',
                $kertas
            );
        });
    });
});

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/laporan/pdf', function (Request $request) {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = \App\Support\Laporan::filter($request);
        $html = view('admin.laporan-pdf', [
            'rows' => \App\Support\Laporan::query($f)->get(),
            'f' => $f,
            'bagian' => $f['bagian'] ? \App\Models\Bagian::find($f['bagian']) : null,
        ])->render();
        return \App\Support\Dokumen::pdf($html, 'laporan-'.$f['dari'].'-sd-'.$f['sampai'].'.pdf');
    });

    Route::get('/laporan/word', function (Request $request) {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = \App\Support\Laporan::filter($request);
        $bagian = $f['bagian'] ? \App\Models\Bagian::find($f['bagian']) : null;
        return \App\Support\Dokumen::word(
            \App\Support\Dokumen::laporanWord(\App\Support\Laporan::query($f)->get(), $f, $bagian),
            'laporan-'.$f['dari'].'-sd-'.$f['sampai'].'.docx'
        );
    });
});