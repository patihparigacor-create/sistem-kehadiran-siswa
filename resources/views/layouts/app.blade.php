<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Kehadiran Siswa</title>
    <script>if (sessionStorage.getItem('tirai')) { document.documentElement.classList.add('tiba'); sessionStorage.removeItem('tirai'); }</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --tua: #075152; --tuah: #053f40; --muda: #e6f0ef; --teks: #0b3b3c; }
        body { --tunda: .25s; font-family: 'Montserrat', system-ui, sans-serif; color: var(--teks); min-height: 100vh;
            background: linear-gradient(160deg, #c9d6d5, #eaf1f0 60%, #d7e3e2); accent-color: var(--tua); }
        body.masuk { --tunda: 1.6s; }
        a { color: var(--tua); }
        h1, h2 { font-weight: 800; color: var(--tua); }
        h2.h5 { letter-spacing: .12em; text-transform: uppercase; font-size: .85rem !important; }

        /* Bentuk neumorphism: permukaan pucat dengan bayangan lembut */
        .card, .table-responsive, .alert, .list-group-item { background: var(--muda); border: 0; border-radius: 30px 30px 30px 10px;
            box-shadow: 10px 12px 26px rgba(5, 60, 60, .2), -8px -8px 20px rgba(255, 255, 255, .75); }
        .table-responsive { padding: .5rem 1.2rem; }
        .table { --bs-table-bg: transparent; --bs-table-color: var(--teks); --bs-table-border-color: rgba(7, 81, 82, .14); margin: 0; }
        .table th { text-transform: uppercase; letter-spacing: .1em; font-size: .75rem; color: var(--tua); }
        .form-control, .form-select { background-color: #f3f8f7; border: 0; border-radius: 16px; padding: .7rem 1rem;
            box-shadow: inset 3px 3px 8px rgba(5, 60, 60, .15), inset -3px -3px 8px #fff; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(7, 81, 82, .35); }
        .btn { border-radius: 999px; font-weight: 700; letter-spacing: .06em; padding: .55rem 1.3rem; }
        .btn-sm { padding: .3rem .9rem; }
        .btn-utama { background: var(--tua); color: #fff; box-shadow: 0 8px 16px rgba(5, 60, 60, .3); text-transform: uppercase; font-size: .8rem; }
        .btn-utama:hover { background: var(--tuah); color: #fff; }
        .page-link { color: var(--tua); border: 0; border-radius: 999px !important; margin: 0 2px; background: var(--muda); }
        .page-item.active .page-link { background: var(--tua); color: #fff; }

        /* Header dan menu */
        .atas { margin: 1rem; padding: .7rem 1.6rem; border-radius: 999px; background: var(--tua); color: #fff;
            box-shadow: 0 12px 26px rgba(5, 60, 60, .35); display: flex; justify-content: space-between; align-items: center; }
        .atas strong { letter-spacing: .25em; text-transform: uppercase; font-size: .85rem; }
        .menu { background: var(--tua); border-radius: 32px; box-shadow: 0 14px 30px rgba(5, 60, 60, .35); }
        .menu a { display: flex; align-items: center; gap: .8rem; padding: .75rem 1.1rem; border-radius: 999px; color: #dcebea; text-decoration: none;
            text-transform: uppercase; letter-spacing: .09em; font-size: .78rem; font-weight: 600; transition: background .25s, color .25s; }
        .menu a:hover { background: rgba(255, 255, 255, .13); }
        .menu a.aktif { background: var(--muda); color: var(--tua); box-shadow: 4px 6px 12px rgba(0, 0, 0, .25); }
        .menu i { font-size: 1.1rem; }
        @media (min-width: 768px) { .menu { width: 250px; margin-left: 1rem; align-self: flex-start; position: sticky; top: 1rem; } }
        @media (max-width: 767.98px) {
            .atas { margin: .5rem; padding: .6rem 1.1rem; }
            .menu { display: flex; justify-content: space-around; position: sticky; top: .5rem; z-index: 10; margin: .5rem; padding: .4rem !important; border-radius: 999px; }
            .menu a { padding: .55rem .9rem; font-size: 1.3rem; }
            .menu span { display: none; }
        }

        /* Halaman login/daftar: kartu pucat di atas panel hijau */
        .tamu { max-width: 520px; margin: 6vh auto; background: var(--tua); border-radius: 44px; box-shadow: 0 24px 50px rgba(5, 60, 60, .4); }
        .tamu .card { margin-top: 0 !important; }

        /* Latar aesthetic: aurora hijau dan bintang kecil */
        body { background: #04292b; }
        body::before { content: ''; position: fixed; inset: -10%; z-index: -2; filter: blur(30px);
            background: radial-gradient(40% 35% at 15% 20%, rgba(52, 190, 170, .55), transparent 70%),
                        radial-gradient(35% 40% at 85% 15%, rgba(20, 120, 140, .6), transparent 70%),
                        radial-gradient(45% 40% at 70% 90%, rgba(60, 200, 150, .35), transparent 70%),
                        radial-gradient(30% 30% at 5% 85%, rgba(10, 100, 100, .7), transparent 70%);
            animation: melayang 22s ease-in-out infinite alternate; }
        body::after { content: ''; position: fixed; inset: 0; z-index: -1; opacity: .7;
            background-image: radial-gradient(1.5px 1.5px at 12% 18%, #fff, transparent), radial-gradient(1px 1px at 28% 72%, #cfeee9, transparent),
                radial-gradient(1.5px 1.5px at 47% 33%, #fff, transparent), radial-gradient(1px 1px at 63% 80%, #fff, transparent),
                radial-gradient(1.5px 1.5px at 78% 45%, #cfeee9, transparent), radial-gradient(1px 1px at 91% 12%, #fff, transparent),
                radial-gradient(1px 1px at 35% 8%, #fff, transparent), radial-gradient(1.5px 1.5px at 8% 55%, #cfeee9, transparent),
                radial-gradient(1px 1px at 55% 60%, #fff, transparent), radial-gradient(1px 1px at 95% 88%, #fff, transparent); }
        @keyframes melayang { to { transform: translate(4%, 3%) scale(1.08); } }

        /* Header dan menu seperti kaca di atas latar gelap */
        .atas, .menu { background: rgba(7, 81, 82, .7); backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, .2); }
        .menu a.aktif { background: #f6faf9; }

        /* Panel putih untuk isi halaman */
        .panel { flex: 1; min-width: 0; margin: 0 1rem 1rem; padding: 2rem; border-radius: 36px; background: #f6faf9;
            box-shadow: 0 24px 50px rgba(0, 0, 0, .3); min-height: calc(100vh - 120px); }
        .panel > h1::after { content: ''; display: block; width: 56px; height: 5px; margin-top: .5rem; border-radius: 9px; background: linear-gradient(90deg, var(--tua), #5fd3c2); }
        .tamu { background: rgba(7, 81, 82, .6) !important; backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, .25); }
        @media (max-width: 767.98px) { .panel { margin: 0 .5rem .5rem; padding: 1.2rem; border-radius: 28px; } }

        /* Dashboard */
        @property --p { syntax: '<number>'; inherits: false; initial-value: 0; }
        .hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem; padding: 1.8rem 2rem; margin-bottom: 1.5rem;
            color: #fff; border-radius: 32px 32px 32px 10px; box-shadow: 0 16px 34px rgba(5, 60, 60, .35);
            background: radial-gradient(circle at 88% 15%, rgba(95, 211, 194, .5), transparent 45%), linear-gradient(135deg, #075152, #0b7a73); }
        .hero h1 { color: #fff; font-size: 1.7rem; }
        .hero p { margin: .3rem 0 1rem; opacity: .85; }
        .cincin { --p: 0; flex-shrink: 0; width: 130px; height: 130px; border-radius: 50%; display: grid; place-items: center; text-align: center;
            background: conic-gradient(#ffd166 calc(var(--p) * 1%), rgba(255, 255, 255, .2) 0); animation: isi 1.6s .9s cubic-bezier(.2, .8, .2, 1) both; }
        .cincin div { width: 102px; height: 102px; border-radius: 50%; display: grid; place-content: center; background: #0a615f; line-height: 1.1; }
        .cincin b { font-size: 1.6rem; } .cincin small { font-size: .65rem; letter-spacing: .1em; text-transform: uppercase; }
        @keyframes isi { from { --p: 0; } }
        .stat { transition: transform .3s; } .stat:hover { transform: translateY(-5px); }
        .stat .ikon { width: 46px; height: 46px; border-radius: 50%; display: grid; place-items: center; font-size: 1.3rem; color: #fff; margin-bottom: .6rem; }

        /* Dropdown buatan sendiri (pengganti daftar bawaan browser) */
        .pilih { position: relative; }
        .pilih-tombol { display: flex; align-items: center; justify-content: space-between; gap: 1rem; width: 100%; min-width: 190px; text-align: left; cursor: pointer; }
        .pilih-tombol.kosong span { color: #6b8c8b; }
        .pilih-tombol i { transition: transform .3s; color: var(--tua); }
        .pilih.buka .pilih-tombol i { transform: rotate(180deg); }
        .pilih-daftar { position: absolute; z-index: 60; top: calc(100% + 8px); left: 0; min-width: 100%; max-height: 280px; overflow-y: auto; margin: 0; padding: .45rem; list-style: none;
            background: #f6faf9; border: 1px solid rgba(7, 81, 82, .15); border-radius: 22px 22px 22px 8px; box-shadow: 0 20px 44px rgba(5, 60, 60, .35);
            opacity: 0; visibility: hidden; transform: translateY(-8px) scale(.97); transform-origin: top left; transition: opacity .2s, transform .25s cubic-bezier(.2, .8, .2, 1), visibility .2s; }
        .pilih.buka .pilih-daftar { opacity: 1; visibility: visible; transform: none; }
        .pilih-daftar li { display: flex; justify-content: space-between; gap: 1rem; padding: .6rem 1rem; border-radius: 14px; cursor: pointer; white-space: nowrap; font-weight: 500; transition: background .15s, color .15s; }
        .pilih-daftar li.terpilih { background: rgba(7, 81, 82, .12); font-weight: 700; }
        .pilih-daftar li.terpilih::after { content: '\F26E'; font-family: bootstrap-icons; color: var(--tua); }
        .pilih-daftar li:hover, .pilih-daftar li.sorot { background: var(--tua); color: #fff; }
        .pilih-daftar li:hover::after, .pilih-daftar li.sorot::after { color: #fff; }
        .di-atas { position: relative; z-index: 40; }

        /* Hiasan bertema belajar: ikon transparan yang melayang pelan */
        .hiasan { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
        .hiasan i { position: absolute; left: var(--x); top: var(--y); font-size: min(var(--s), 18vw); color: rgba(255, 255, 255, .11);
            text-shadow: 0 0 40px rgba(95, 211, 194, .35); transform: rotate(var(--r)); animation: apung var(--d) ease-in-out infinite alternate; }
        @keyframes apung { to { transform: translateY(-28px) rotate(calc(var(--r) + 9deg)); } }
        .panel { position: relative; isolation: isolate; }
        .marka { position: absolute; z-index: -1; right: 2rem; bottom: 1.5rem; font-size: 11rem; line-height: 1; color: rgba(7, 81, 82, .06); pointer-events: none; }
        .hero { position: relative; overflow: hidden; }
        .hero > * { position: relative; z-index: 1; }
        .hero > .dekor { position: absolute; z-index: 0; color: rgba(255, 255, 255, .12); pointer-events: none; }
        .hero > .dekor.buku { right: 14%; bottom: -2rem; font-size: 11rem; transform: rotate(-14deg); }
        .hero > .dekor.pensil { right: 32%; top: -.8rem; font-size: 4.5rem; transform: rotate(30deg); }
        @media (max-width: 767.98px) { .hero > .dekor.buku { right: -1rem; } .marka { font-size: 7rem; } }
        @media (prefers-reduced-motion: reduce) { .hiasan i { animation: none; } }

        /* Pilihan kelas berbentuk chip */
        .chip { position: relative; display: inline-block; margin: 0 .4rem .5rem 0; }
        .chip input { position: absolute; opacity: 0; }
        .chip span { display: inline-block; padding: .45rem 1.1rem; border-radius: 999px; cursor: pointer; font-weight: 600; background: #f3f8f7;
            box-shadow: inset 3px 3px 7px rgba(5, 60, 60, .15), inset -3px -3px 7px #fff; transition: background .2s, color .2s; }
        .chip input:checked + span { background: var(--tua); color: #fff; box-shadow: 0 6px 12px rgba(5, 60, 60, .3); }
        .chip input:focus-visible + span { outline: 3px solid rgba(7, 81, 82, .4); }
        .jadwal-item { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: .7rem 0; border-top: 1px solid rgba(7, 81, 82, .14); }
        .lencana { background: #ffd166; color: var(--tuah); border-radius: 999px; padding: .15rem .7rem; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }

        /* Ikon mata untuk melihat sandi */
        .sandi { position: relative; }
        .sandi .form-control { padding-right: 3.4rem; }
        .sandi button { position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; border: 0; border-radius: 50%;
            background: transparent; color: var(--tua); font-size: 1.25rem; transition: background .2s; }
        .sandi button:hover, .sandi button:focus-visible { background: rgba(7, 81, 82, .12); outline: 0; }

        /* Profil di header bisa diklik */
        .profil-chip { display: flex; align-items: center; gap: .6rem; padding: .3rem 1rem .3rem .5rem; border-radius: 999px; color: #fff; text-decoration: none; transition: background .25s; }
        .profil-chip:hover, .profil-chip.aktif { background: rgba(255, 255, 255, .18); color: #fff; }
        .profil-chip i { font-size: 1.6rem; line-height: 1; }
        .profil-chip span { display: flex; flex-direction: column; line-height: 1.15; font-weight: 600; }
        .profil-chip small { font-weight: 400; font-size: .7rem; opacity: .8; }
        @media (max-width: 575.98px) { .profil-chip small { display: none; } }

        /* Tabel rekap 20 pertemuan */
        .rekap { font-size: .8rem; text-align: center; }
        .rekap th, .rekap td { padding: .45rem .25rem !important; }
        .rekap .nama { text-align: left; white-space: nowrap; padding-left: .6rem !important; }
        .rekap th small { display: block; font-weight: 400; font-size: .62rem; opacity: .7; letter-spacing: 0; }
        .rekap .jml { background: rgba(7, 81, 82, .07); }
        .l-H, .l-S, .l-I, .l-A { font-weight: 800; }
        .l-H { color: #1f9d6b; } .l-S { color: #d98e00; } .l-I { color: #1387a9; } .l-A { color: #d94a5a; }
        .legenda { display: flex; flex-wrap: wrap; gap: .4rem 1.4rem; margin-top: 1rem; font-size: .85rem; }
        fieldset:disabled .table-responsive { opacity: .8; }

        /* Grafik batang per kelas */
        .bar-baris { display: flex; align-items: center; gap: .8rem; margin-bottom: .75rem; }
        .bar-label { width: 86px; flex-shrink: 0; font-weight: 600; font-size: .85rem; }
        .bar { flex: 1; display: flex; height: 26px; overflow: hidden; border-radius: 999px; background: #c3d4d2; box-shadow: inset 2px 2px 5px rgba(5, 60, 60, .2); }
        .bar span { display: grid; place-items: center; min-width: 0; color: #fff; font-size: .7rem; font-weight: 700; transform-origin: left; animation: tumbuh .9s .5s cubic-bezier(.2, .8, .2, 1) both; }
        .bar-info { width: 62px; text-align: right; color: #5b7c7b; }
        .titik::before { content: ''; display: inline-block; width: .7rem; height: .7rem; margin-right: .35rem; border-radius: 50%; background: var(--w); }
        @keyframes tumbuh { from { transform: scaleX(0); } }

        /* Tombol kembali berbentuk panah */
        .btn-kembali { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--tua); color: #fff;
            font-size: 1.2rem; text-decoration: none; box-shadow: 0 8px 16px rgba(5, 60, 60, .3); transition: transform .25s, background .25s; }
        .btn-kembali:hover { background: var(--tuah); color: #fff; transform: translateX(-4px); }
        .keluar .sapa { display: none; }

        /* Transisi antarhalaman: dua panel membelah layar, bergeser berlawanan arah */
        .tirai { position: fixed; inset: 0; z-index: 3000; pointer-events: none; visibility: hidden; }
        .tiba .tirai, .keluar .tirai { visibility: visible; }
        .tirai-atas, .tirai-bawah { position: absolute; left: 0; width: 100%; height: 50.5%; background: var(--tua); }
        .tirai-atas { top: 0; border-bottom: 5px solid #cfe3e1; transform: translateX(-101%); }
        .tirai-bawah { bottom: 0; border-top: 5px solid #cfe3e1; transform: translateX(101%); }
        .tirai-logo { position: absolute; inset: 0; display: grid; grid-template-columns: minmax(0, 1fr); align-content: center; justify-items: center; gap: 1rem; padding: 0 1.25rem; text-align: center; color: #fff; opacity: 0; }
        .tirai-logo i { display: grid; place-items: center; width: 96px; height: 96px; border-radius: 50%; font-size: 2.6rem;
            background: var(--muda); color: var(--tua); box-shadow: 0 0 0 10px rgba(230, 240, 239, .25); }
        .tirai-logo p { margin: 0; max-width: 100%; text-align: center; font-weight: 700; letter-spacing: .25em; padding-left: .25em; text-transform: uppercase; overflow-wrap: anywhere; }
        @media (max-width: 575.98px) { .tirai-logo p { font-size: .9rem; letter-spacing: .12em; padding-left: .12em; } }
        .tiba .tirai-atas { transform: none; animation: ke-kiri .85s cubic-bezier(.77, 0, .18, 1) var(--tunda) forwards; }
        .tiba .tirai-bawah { transform: none; animation: ke-kanan .85s cubic-bezier(.77, 0, .18, 1) var(--tunda) forwards; }
        .tiba .tirai-logo { opacity: 1; animation: logo-pergi .45s var(--tunda) forwards; }
        .keluar .tirai-atas { animation: dari-kiri .55s cubic-bezier(.77, 0, .18, 1) forwards; }
        .keluar .tirai-bawah { animation: dari-kanan .55s cubic-bezier(.77, 0, .18, 1) forwards; }
        .keluar .tirai-logo { animation: logo-datang .4s .2s both; }
        .tiba main > *, .tiba .menu a { animation: naik .7s calc(var(--tunda) + .5s) cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes ke-kiri { to { transform: translateX(-101%); } }
        @keyframes ke-kanan { to { transform: translateX(101%); } }
        @keyframes dari-kiri { from { transform: translateX(-101%); } to { transform: none; } }
        @keyframes dari-kanan { from { transform: translateX(101%); } to { transform: none; } }
        @keyframes logo-pergi { to { opacity: 0; transform: scale(.6); } }
        @keyframes logo-datang { from { opacity: 0; transform: scale(.6); } to { opacity: 1; } }
        @keyframes naik { from { opacity: 0; transform: translateY(26px); } }
        @media (prefers-reduced-motion: reduce) { .tirai { display: none; } .tiba main > *, .tiba .menu a { animation: none; } }
    </style>
</head>
<body class="{{ session('baru_masuk') ? 'masuk' : '' }}">
    <div class="hiasan" aria-hidden="true">
        <i class="bi bi-book" style="--x: 3%; --y: 66%; --s: 8rem; --d: 19s; --r: -12deg"></i>
        <i class="bi bi-mortarboard" style="--x: 13%; --y: 84%; --s: 5rem; --d: 15s; --r: 10deg"></i>
        <i class="bi bi-lightbulb" style="--x: 27%; --y: 14%; --s: 4.5rem; --d: 17s; --r: 8deg"></i>
        <i class="bi bi-calculator" style="--x: 87%; --y: 9%; --s: 5.5rem; --d: 21s; --r: 12deg"></i>
        <i class="bi bi-globe2" style="--x: 80%; --y: 76%; --s: 7rem; --d: 23s; --r: -8deg"></i>
        <i class="bi bi-pencil" style="--x: 55%; --y: 88%; --s: 5rem; --d: 16s; --r: 35deg"></i>
        <i class="bi bi-rulers" style="--x: 92%; --y: 45%; --s: 4.5rem; --d: 20s; --r: -25deg"></i>
    </div>

    <div class="tirai" aria-hidden="true">
        <div class="tirai-atas"></div><div class="tirai-bawah"></div>
        <div class="tirai-logo"><i class="bi bi-mortarboard-fill"></i>@if (session('baru_masuk') && auth()->check())<p class="sapa">Selamat datang, {{ auth()->user()->name }}</p>@endif</div>
    </div>

    @auth
    <header class="atas">
        <strong>Kehadiran Siswa</strong>
        <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-3 m-0">
            @csrf
            <a href="{{ route('profil.edit') }}" class="profil-chip {{ request()->routeIs('profil.*') ? 'aktif' : '' }}" title="Profil saya">
                <i class="bi bi-person-circle"></i>
                <span>{{ auth()->user()->name }}@if (auth()->user()->mata_pelajaran)<small>{{ auth()->user()->mata_pelajaran }}</small>@endif</span>
            </a>
            <button class="btn btn-outline-light btn-sm">Keluar</button>
        </form>
    </header>
    @endauth

    <div class="d-md-flex">
        @auth
        <aside class="menu p-3 flex-shrink-0">
            @foreach (['dashboard' => ['Dashboard', 'dashboard', 'speedometer2'], 'jadwal.index' => ['Jadwal', 'jadwal.*', 'calendar-week'], 'absensi.index' => ['Ambil Absensi', 'absensi.*', 'clipboard-check'], 'rekap' => ['Rekap Absensi', 'rekap', 'bar-chart'], 'siswa.index' => ['Data Siswa', 'siswa.*', 'people'], 'kelas.index' => ['Data Kelas', 'kelas.*', 'building']] as $rute => [$label, $pola, $ikon])
                <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}" title="{{ $label }}" aria-label="{{ $label }}"><i class="bi bi-{{ $ikon }}"></i><span>{{ $label }}</span></a>
            @endforeach
        </aside>
        @endauth
        <main class="{{ auth()->check() ? 'panel' : 'tamu' }}">
            @auth <i class="bi bi-journal-bookmark-fill marka" aria-hidden="true"></i> @endauth
            @if (session('pesan')) <div class="alert">{{ session('pesan') }}</div> @endif
            @yield('content')
        </main>
    </div>

    <script>
        const html = document.documentElement;
        const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
        function pergi(aksi) {
            if (diam) return aksi();
            sessionStorage.setItem('tirai', '1');
            html.classList.add('keluar');
            setTimeout(aksi, 600);
        }
        document.addEventListener('click', e => {
            const a = e.target.closest('a[href]');
            if (!a || e.defaultPrevented || a.target || a.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey) return;
            if (a.origin !== location.origin || (a.hash && a.pathname === location.pathname)) return;
            e.preventDefault();
            pergi(() => location.href = a.href);
        });
        document.addEventListener('submit', e => {
            if (e.defaultPrevented) return; // mis. konfirmasi hapus dibatalkan
            e.preventDefault();
            pergi(() => e.target.submit());
        });
        addEventListener('pageshow', e => { if (e.persisted) { html.classList.remove('keluar'); sessionStorage.removeItem('tirai'); } });
        // Ganti semua <select class="form-select"> dengan dropdown bergaya desain; select asli tetap dipakai untuk kirim data
        document.querySelectorAll('select.form-select').forEach(sel => {
            const bungkus = document.createElement('div');
            bungkus.className = ('pilih ' + sel.className.replace('form-select', '')).trim();
            bungkus.style.cssText = sel.style.cssText;
            const tombol = document.createElement('button');
            tombol.type = 'button'; tombol.className = 'pilih-tombol form-control';
            tombol.setAttribute('aria-haspopup', 'listbox');
            if (sel.getAttribute('aria-label')) tombol.setAttribute('aria-label', sel.getAttribute('aria-label'));
            const teks = document.createElement('span');
            const panah = document.createElement('i'); panah.className = 'bi bi-chevron-down';
            tombol.append(teks, panah);
            const daftar = document.createElement('ul'); daftar.className = 'pilih-daftar'; daftar.setAttribute('role', 'listbox');
            const item = [...sel.options].map(o => {
                const li = document.createElement('li'); li.textContent = o.text; li.dataset.nilai = o.value; li.setAttribute('role', 'option');
                li.addEventListener('click', () => { pilih(o.value); tutup(); });
                daftar.append(li); return li;
            });
            const kontainer = sel.closest('main > *');
            let sorot = -1;
            function sinkron() {
                teks.textContent = sel.options[sel.selectedIndex]?.text ?? '';
                tombol.classList.toggle('kosong', sel.value === '');
                item.forEach(li => li.classList.toggle('terpilih', li.dataset.nilai === sel.value));
            }
            function pilih(nilai) { sel.value = nilai; sinkron(); sel.dispatchEvent(new Event('change', { bubbles: true })); }
            function sorotKe(i) { sorot = (i + item.length) % item.length; item.forEach((li, n) => li.classList.toggle('sorot', n === sorot)); item[sorot].scrollIntoView({ block: 'nearest' }); }
            function buka() { document.querySelectorAll('.pilih.buka').forEach(p => p._tutup()); bungkus.classList.add('buka'); kontainer?.classList.add('di-atas'); sorotKe(sel.selectedIndex); }
            function tutup() { bungkus.classList.remove('buka'); kontainer?.classList.remove('di-atas'); item.forEach(li => li.classList.remove('sorot')); }
            bungkus._tutup = tutup; sel._sinkron = sinkron;
            tombol.addEventListener('click', () => bungkus.classList.contains('buka') ? tutup() : buka());
            tombol.addEventListener('keydown', e => {
                if (e.key === 'Escape') tutup();
                else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); bungkus.classList.contains('buka') ? sorotKe(sorot + (e.key === 'ArrowDown' ? 1 : -1)) : buka(); }
                else if (e.key === 'Enter' && bungkus.classList.contains('buka') && sorot >= 0) { e.preventDefault(); pilih(item[sorot].dataset.nilai); tutup(); }
            });
            sel.className = ''; sel.style.cssText = 'display: none';
            sel.before(bungkus); bungkus.append(tombol, daftar, sel);
            sinkron();
        });
        document.addEventListener('click', e => document.querySelectorAll('.pilih.buka').forEach(p => p.contains(e.target) || p._tutup()));
        addEventListener('pageshow', () => document.querySelectorAll('select').forEach(s => s._sinkron?.()));
        // Ikon mata di semua kolom sandi
        document.querySelectorAll('input[type=password]').forEach(input => {
            const bungkus = document.createElement('div');
            bungkus.className = 'sandi';
            const margin = [...input.classList].filter(c => /^m[btxy]?-\d$/.test(c));
            input.classList.remove(...margin); bungkus.classList.add(...margin);
            const tombol = document.createElement('button');
            tombol.type = 'button'; tombol.setAttribute('aria-label', 'Tampilkan sandi'); tombol.setAttribute('aria-pressed', 'false');
            tombol.innerHTML = '<i class="bi bi-eye"></i>';
            tombol.addEventListener('click', () => {
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan sandi' : 'Tampilkan sandi');
                tombol.setAttribute('aria-pressed', String(tampil));
                tombol.firstChild.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
            input.before(bungkus); bungkus.append(input, tombol);
        });
    </script>
</body>
</html>
