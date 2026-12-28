@extends('layouts.app')

@section('judul', 'Bagian & Akun')
@section('isi')
<style>
.panel{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.panel-atas{padding:24px}
.atas-baris{display:flex;justify-content:space-between;gap:24px;align-items:flex-start}
.panel-atas h2{margin:0;font-size:26px;color:#0f172a}
.kecil{color:#64748b;font-size:13px}
.btn{display:inline-flex;gap:8px;align-items:center;padding:9px 14px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-weight:600;cursor:pointer;text-decoration:none}
.btn svg{width:16px;height:16px}
.btn-biru{background:#102a4c;border-color:#102a4c;color:#fff}
.btn-emas{background:#fffbeb;border-color:#fde68a;color:#92400e}
.btn-merah{background:#fef2f2;border-color:#fecaca;color:#dc2626}
.btn-hijau{background:#f0fdf4;border-color:#bbf7d0;color:#15803d}
.cari{display:flex;gap:12px;margin-top:20px;justify-content:space-between;align-items:center}
.cari input{width:min(640px,100%)}
.tab{display:flex;gap:4px;background:#f1f5f9;border-radius:10px;padding:6px;flex-shrink:0}
.tab a{padding:8px 14px;border-radius:8px;text-decoration:none;color:#475569;font-weight:600}
.tab a.pilih{background:#fff;color:#0f172a;box-shadow:0 1px 3px rgba(0,0,0,.1)}
.panel table{font-size:14px}
.panel th,.panel td{padding:14px 16px;vertical-align:middle}
.mono{font-family:monospace;font-weight:700}
.st{font-weight:700;display:flex;gap:6px;align-items:center}
.st svg{width:16px;height:16px}
.st-aktif{color:#15803d}.st-mati{color:#dc2626}
dialog.m{border:0;border-radius:18px;padding:0;width:min(780px,94vw);max-height:94vh;overflow:auto;box-shadow:0 20px 50px rgba(15,23,42,.35)}
dialog::backdrop{background:rgba(15,23,42,.55)}
.m-kepala{background:#102a4c;color:#fff;padding:22px 30px;font-weight:700;font-size:20px;display:flex;justify-content:space-between;align-items:center}
.m-x{background:none;border:0;color:#fff;font-size:26px;line-height:1;padding:0 4px;cursor:pointer;opacity:.85}
.m-isi{padding:26px 30px 24px}
.m-isi label{display:block;margin:16px 0 8px;font-weight:700;font-size:15px;color:#334155}
.m-isi .dua>div>label:first-child,.m-isi>label:first-child{margin-top:0}
.m-isi input:not([type=checkbox]){width:100%;height:50px;padding:0 18px;border:1px solid #cbd5e1;border-radius:12px;font:inherit;font-size:16px;background:#fff}
.m-isi input:not([type=checkbox]):focus{outline:2px solid #0f172a;outline-offset:1px}
.m-isi input[name=username],.m-isi input[name=nip]{font-family:monospace}
.m-isi input::placeholder{color:#94a3b8}
.m-isi select{width:100%;height:50px;padding:0 14px;border:1px solid #cbd5e1;border-radius:12px;font:inherit;font-size:16px;background:#fff}
.m-isi select:focus{outline:2px solid #0f172a;outline-offset:1px}
.m-isi select:disabled{background:#f1f5f9;color:#94a3b8}
.dua{display:grid;grid-template-columns:1fr 1fr;gap:6px 20px}
#tambah .dua{margin-bottom:18px}
#tambah .m-isi>label{margin-top:0}
.m-kaki{display:flex;justify-content:flex-end;gap:12px;margin-top:26px;padding-top:20px;border-top:1px solid #e2e8f0}
.m-kaki button{height:46px;padding:0 24px;border-radius:12px;font-weight:700;font-size:15px}
.tutup{background:#fff;color:#0f172a;border:1px solid #cbd5e1}
.m-kaki .bahaya{margin-right:auto;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;display:inline-flex;gap:8px;align-items:center;cursor:pointer}
.m-kaki .hijau{margin-right:auto;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;display:inline-flex;gap:8px;align-items:center;cursor:pointer}
.m-kaki .bahaya svg,.m-kaki .hijau svg{width:16px;height:16px}
dialog.ed .dua{margin-bottom:18px}
dialog.ed .m-isi>label{margin-top:0}
</style>

<div class="panel">
    <div class="panel-atas">
        <div class="atas-baris">
            <div>
                <h2>Bagian &amp; Akun</h2>
                <div class="kecil" style="font-size:15px;margin-top:6px;max-width:620px">Kelola seksi pemohon beserta akun login, nama, NIP, dan jabatan petugasnya. Nama dan NIP ini dipakai sebagai penanda tangan SPB.</div>
            </div>
            <button type="button" class="btn btn-biru" onclick="document.getElementById('tambah').showModal()"><i data-lucide="plus"></i>Tambah Akun</button>
        </div>
        <form class="cari" method="GET" action="/bagian">
            <input type="hidden" name="status" value="{{ $status }}">
            <input name="q" value="{{ $q }}" placeholder="Cari kode, seksi, username, nama, atau NIP...">
            <div class="tab">
                @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $k => $n)
                    <a class="{{ $status === $k ? 'pilih' : '' }}" href="/bagian?{{ http_build_query(array_filter(['status' => $k, 'q' => $q])) }}">{{ $n }}</a>
                @endforeach
            </div>
        </form>
    </div>
    <table>
        <tr>
            <th>Bagian / Seksi</th><th>Nama Pegawai</th><th>NIP</th><th>Status</th><th style="text-align:right">Aksi</th>
        </tr>
        @forelse ($rows as $r)
            @php $b = $r->bagian; $u = $r->user; @endphp
            <tr>
                <td>
                    <b style="font-size:15px">{{ $b ? $b->nama : 'Pengelola BMN' }}</b>
                </td>
                <td>
                    <b>{{ $u->name ?? '-' }}</b>
                    @if ($u?->jabatan) <div class="kecil">{{ $u->jabatan }}</div> @endif
                </td>
                <td style="font-family:monospace">{{ $u->nip ?? '-' }}</td>
                <td>
                    <span class="st {{ $r->aktif ? 'st-aktif' : 'st-mati' }}">
                        <i data-lucide="{{ $r->aktif ? 'circle-check' : 'circle-x' }}"></i>{{ $r->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td style="text-align:right;white-space:nowrap">
                    <button type="button" class="btn" onclick="document.getElementById('{{ $u ? 'u'.$u->id : 'b'.$b->id }}').showModal()"><i data-lucide="pencil"></i>Edit</button>
                    @if ($u)
                        <button type="button" class="btn btn-emas" onclick="document.getElementById('r{{ $u->id }}').showModal()"><i data-lucide="key-round"></i>Reset Password</button>
                    @endif
                    @if ($b)
                        <button type="button" class="btn" onclick="document.getElementById('n{{ $b->id }}').showModal()"><i data-lucide="hash"></i>Atur Penomoran</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada data yang cocok.</td></tr>
        @endforelse
    </table>
</div>

{{-- ========== Dialog Tambah Akun ========== --}}
<dialog class="m" id="tambah">
    <form method="POST" action="/bagian" autocomplete="off">
        @csrf
        <div class="m-kepala">Tambah Akun Baru</div>
        <div class="m-isi">
            <div class="dua">
                <div><label>Username</label><input name="username" required maxlength="30" autocomplete="off" placeholder="contoh: umum"></div>
                <div><label>Password Awal</label><input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter"></div>
            </div>
            <div class="dua">
                <div>
                    <label>Bagian / Seksi</label>
             <select name="bagian_id" id="t-bagian">
    <option value="">-- Pilih Bagian --</option>
    @foreach (\App\Models\Bagian::where('aktif', true)
                ->orderByRaw("CASE WHEN nama = 'Sub Bagian Umum' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->get() as $bg)
        <option value="{{ $bg->id }}">{{ $bg->nama }}</option>
    @endforeach
</select>
                </div>
                <div>
                    <label>Peran Sistem</label>
                    <select name="peran" id="t-peran">
                        <option value="seksi">Seksi Pemohon</option>
                        <option value="admin">Admin (Pengelola BMN)</option>
                    </select>
                </div>
            </div>
            <div class="dua" id="t-baru" style="display:none">
                <div><label>Kode Seksi</label><input name="kode" maxlength="20" placeholder="Contoh: Umum"></div>
                <div><label>Nama Seksi</label><input name="nama" maxlength="100" placeholder="Contoh: Sub Bagian Umum"></div>
            </div>
            <label>Nama Pegawai</label><input name="name" required maxlength="100" placeholder="Nama lengkap & gelar">
            <div class="dua" style="margin-top:18px">
                <div><label>NIP</label><input name="nip" maxlength="18" placeholder="18 digit NIP"></div>
                <div><label>Jabatan</label><input name="jabatan" maxlength="100" placeholder="Pelaksana / Kepala Seksi"></div>
            </div>
            <div class="m-kaki">
                <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                <button>Simpan Akun</button>
            </div>
        </div>
    </form>
</dialog>

@php
    $semuaBagian = \App\Models\Bagian::orderByRaw("CASE WHEN nama = 'Sub Bagian Umum' THEN 0 ELSE 1 END")->orderBy('id')->get();
@endphp

@foreach ($rows as $r)
    @php $b = $r->bagian; $u = $r->user; @endphp

    @if ($u)
    {{-- ===== Edit akun (sudah punya akun) ===== --}}
    <dialog class="m ed" id="u{{ $u->id }}">
        <form method="POST" action="/akun/{{ $u->id }}">
            @csrf @method('PUT')
            <input type="hidden" name="aktif" value="{{ $r->aktif ? 1 : 0 }}">
            <div class="m-kepala">Edit Akun ({{ $u->username }})</div>
            <div class="m-isi">
                <div class="dua">
                    <div>
                        <label>Bagian / Seksi</label>
                        <select name="bagian_id" data-bagian>
                            <option value="">-- Pilih Bagian --</option>
                            @foreach ($semuaBagian as $bg)
                                <option value="{{ $bg->id }}" @selected($u->bagian_id == $bg->id)>{{ $bg->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Peran Sistem</label>
                        <select name="peran" data-peran>
                            <option value="seksi" @selected($u->role === 'seksi')>Seksi Pemohon</option>
                            <option value="admin" @selected($u->role === 'admin')>Admin (Pengelola BMN)</option>
                        </select>
                    </div>
                </div>
                <label>Nama Pegawai</label><input name="name" value="{{ $u->name }}" required maxlength="100">
                <div class="dua" style="margin-top:18px">
                    <div><label>NIP</label><input name="nip" value="{{ $u->nip }}" maxlength="18"></div>
                    <div><label>Jabatan</label><input name="jabatan" value="{{ $u->jabatan }}" maxlength="100"></div>
                </div>
                <div class="m-kaki">
                    @if ($b)
                        <button type="submit" form="s{{ $b->id }}" class="{{ $b->aktif ? 'bahaya' : 'hijau' }}">
                            <i data-lucide="power"></i>{{ $b->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    @endif
                    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                    <button>Simpan Akun</button>
                </div>
            </div>
        </form>
        @if ($b)
            <form id="s{{ $b->id }}" method="POST" action="/bagian/{{ $b->id }}/status" style="display:none"
                  onsubmit="return confirm('{{ $b->aktif ? 'Nonaktifkan seksi dan akunnya?' : 'Aktifkan seksi ini kembali?' }}')">
                @csrf @method('PATCH')
            </form>
        @endif
    </dialog>
    @else
    {{-- ===== Buat akun untuk seksi yang belum punya akun ===== --}}
    <dialog class="m ed" id="b{{ $b->id }}">
        <form method="POST" action="/bagian" autocomplete="off">
            @csrf
            <div class="m-kepala">Buat Akun Login ({{ $b->nama }})</div>
            <div class="m-isi">
                <div class="dua">
                    <div><label>Username</label><input name="username" required maxlength="30" autocomplete="off" placeholder="contoh: umum"></div>
                    <div><label>Password Awal</label><input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter"></div>
                </div>
                <div class="dua">
                    <div>
                        <label>Bagian / Seksi</label>
                        <select name="bagian_id" data-bagian>
                            <option value="">-- Pilih Bagian --</option>
                            @foreach ($semuaBagian as $bg)
                                <option value="{{ $bg->id }}" @selected($b->id == $bg->id)>{{ $bg->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Peran Sistem</label>
                        <select name="peran" data-peran>
                            <option value="seksi">Seksi Pemohon</option>
                            <option value="admin">Admin (Pengelola BMN)</option>
                        </select>
                    </div>
                </div>
                <label>Nama Pegawai</label><input name="name" required maxlength="100" placeholder="Nama lengkap & gelar">
                <div class="dua" style="margin-top:18px">
                    <div><label>NIP</label><input name="nip" maxlength="18" placeholder="18 digit NIP"></div>
                    <div><label>Jabatan</label><input name="jabatan" maxlength="100" placeholder="Pelaksana / Kepala Seksi"></div>
                </div>
                <div class="m-kaki">
                    <button type="submit" form="s{{ $b->id }}" class="{{ $b->aktif ? 'bahaya' : 'hijau' }}">
                        <i data-lucide="power"></i>{{ $b->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                    <button>Simpan Akun</button>
                </div>
            </div>
        </form>
        <form id="s{{ $b->id }}" method="POST" action="/bagian/{{ $b->id }}/status" style="display:none"
              onsubmit="return confirm('{{ $b->aktif ? 'Nonaktifkan seksi ini?' : 'Aktifkan seksi ini kembali?' }}')">
            @csrf @method('PATCH')
        </form>
    </dialog>
    @endif

    @if ($u)
    <dialog class="m" id="r{{ $u->id }}" style="width:min(460px,94vw)">
        <form method="POST" action="/akun/{{ $u->id }}/password">
            @csrf @method('PATCH')
            <div class="m-isi">
                <h3 style="margin:0">Reset Password "{{ $u->username }}"?</h3>
                <div class="kecil" style="margin-top:6px">Masukkan password baru untuk akun ini. Pengguna dapat mengubahnya sendiri setelah login.</div>
                <label>Password Baru</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter">
                <div class="m-kaki">
                    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                    <button style="background:#c99d25">Simpan Password Baru</button>
                </div>
            </div>
        </form>
    </dialog>
    @endif

    @if ($b)
    <dialog class="m" id="n{{ $b->id }}">
        <form method="POST" action="/bagian/{{ $b->id }}/penomoran">
            @csrf @method('PUT')
            <div class="m-kepala">Atur Penomoran SPB ({{ $b->nama }})</div>
            <div class="m-isi">
                <label>Format Nomor SPB</label>
                <input name="format_nomor_spb" value="{{ $b->format_nomor_spb }}" maxlength="100" placeholder="SPB-{urut}/{seksi}/{tahun}">
                <div class="kecil" style="margin-top:8px">Placeholder yang tersedia: {urut}, {tahun}, {bulan}, {tanggal}, {seksi}. Kosongkan untuk memakai format lama (SPB-01/YYYYMMDD).</div>
                <label style="margin-top:18px">Nomor Mulai</label>
                <input type="number" name="nomor_mulai" value="{{ $b->nomor_mulai }}" min="1" placeholder="1">
                <div class="m-kaki">
                    <button type="button" class="tutup" onclick="this.closest('dialog').close()">Batal</button>
                    <button>Simpan</button>
                </div>
            </div>
        </form>
    </dialog>
    @endif
@endforeach

<script>
document.querySelectorAll('dialog.m .m-kepala').forEach(function (h) {
    var x = document.createElement('button');
    x.type = 'button'; x.className = 'm-x'; x.innerHTML = '&times;';
    x.onclick = function () { h.closest('dialog').close(); };
    h.appendChild(x);
});

(function () {
    const peran = document.getElementById('t-peran');
    const bag = document.getElementById('t-bagian');
    function atur() { bag.disabled = peran.value === 'admin'; }
    peran.onchange = atur;
    atur();
})();
</script>
<script>
document.querySelectorAll('dialog.ed select[data-peran]').forEach(function (p) {
    var bag = p.closest('form').querySelector('select[data-bagian]');
    function atur() { bag.disabled = p.value === 'admin'; }
    p.onchange = atur;
    atur();
});
</script>
@endsection