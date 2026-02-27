@extends('layouts.app')

@section('title', 'Web Porto')

@section('content')

<!-- NAVBAR -->
<header class="sticky top-0 z-50 backdrop-blur bg-slate-900/90">
  <nav class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4 text-white">

    <div class="text-2xl font-bold tracking-wide">Brandkita</div>

    <button id="menu-btn" class="md:hidden">
      <span class="material-symbols-outlined">menu</span>
    </button>

    <!-- MENU DESKTOP -->
    <ul class="hidden md:flex gap-6">
      <li><a href="#hero" class="hover:text-blue-400">Home</a></li>
      <li><a href="#about" class="hover:text-blue-400">About</a></li>
      <li><a href="#portfolio" class="hover:text-blue-400">Portofolio</a></li>
      <li><a href="#contact" class="hover:text-blue-400">Kontak</a></li>
      <li>
        <a href="{{ url('data') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold transition">Login</a>
      </li>
    </ul>

  </nav>

  <!-- MENU MOBILE -->
  <div id="menu" class="hidden md:hidden bg-slate-800 px-6 pb-4 text-white">
    <ul class="flex flex-col gap-4 text-right">
      <li><a href="#hero" class="hover:text-blue-400">Home</a></li>
      <li><a href="#about" class="hover:text-blue-400">About</a></li>
      <li><a href="#portfolio" class="hover:text-blue-400">Portofolio</a></li>
      <li><a href="#contact" class="hover:text-blue-400">Kontak</a></li>
      <li>
        <a href="{{ url('data') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-center font-semibold transition">Login</a>
      </li>
    </ul>
  </div>
</header>

<!-- HERO -->
<section id="hero" class="relative h-[85vh] bg-[url('{{ asset('website.jpeg') }}')] bg-cover bg-center flex items-center justify-center">
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative text-center px-4 max-w-3xl">
    <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">Halo, Saya <span class="text-blue-400">Muhammad Nur Rizzik</span></h1>
    <p class="text-gray-200 mb-8">Siswa SMK Kosgoro yang tertarik pada Web Development & UI/UX Design</p>
    <div class="flex justify-center gap-4">
      <a href="#about" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition">Tentang Saya</a>
      <a href="#portfolio" class="border border-white text-white hover:bg-white hover:text-black px-8 py-3 rounded-lg font-semibold transition">Lihat Portofolio</a>
    </div>
    <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-white">
      <div><span class="text-2xl font-bold text-blue-400">50+</span><br>Project Selesai</div>
      <div><span class="text-2xl font-bold text-blue-400">5+</span><br>Tahun Pengalaman</div>
      <div><span class="text-2xl font-bold text-blue-400">100%</span><br>Klien Puas</div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="px-6 py-16 bg-white">
  <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

    <div class="bg-gray-100 p-8 rounded-xl shadow">
      <h2 class="text-3xl font-bold mb-4">Tentang Saya</h2>
      @foreach ($about['intro'] as $item)
        <p class="text-gray-700 mb-4">{{ $item }}</p>
      @endforeach
    </div>

    <div class="space-y-6">

      <div class="bg-gray-100 p-8 rounded-xl shadow">
        <h3 class="text-xl font-semibold mb-2">Visi Saya</h3>
        @foreach ($about['visi'] as $item)
          <p class="text-gray-600 mb-3">{{ $item }}</p>
        @endforeach
      </div>

      <div class="bg-gray-100 p-8 rounded-xl shadow">
        <h3 class="text-xl font-semibold mb-4">Nilai yang Saya Pegang</h3>
        <ul class="space-y-2 text-gray-700">
          <li>✔ Desain modern & responsif</li>
          <li>✔ Kode bersih dan terstruktur</li>
          <li>✔ Fokus pada user experience</li>
          <li>✔ Selalu ingin belajar hal baru</li>
        </ul>
      </div>

    </div>

  </div>
</section>

<!-- SKILLS / SERVICES -->
<section id="skills" class="px-6 py-16 bg-gray-100">
  <h2 class="text-3xl font-bold text-center mb-10">Layanan Kami</h2>
  <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach ($services as $service)
      <div class="bg-white p-8 rounded-xl shadow transition hover:shadow-xl hover:-translate-y-1">
        <div class="w-12 h-12 mb-4 flex items-center justify-center rounded-lg bg-{{ $service['color'] }}-100 text-{{ $service['color'] }}-600">
          {!! $service['icon'] !!}
        </div>
        <h3 class="text-xl font-semibold mb-2">{{ $service['title'] }}</h3>
        <p class="text-gray-600">{{ $service['subtitle'] }}</p>
      </div>
    @endforeach
  </div>
</section>

<!-- PORTOFOLIO -->
<!-- PORTOFOLIO -->
<section id="portfolio" class="px-6 py-16 bg-gray-100">
  <h2 class="text-3xl font-bold text-center mb-10">Portfolio Kami</h2>

  <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach ($portofolios as $item)
      <a href="{{ route('project_show', $item['slug']) }}"
         class="bg-white rounded-xl shadow overflow-hidden transition hover:shadow-xl hover:-translate-y-1 block">

        <!-- ✅ GAMBAR -->
        <img src="{{ asset($item['thumbnail']) }}"
             alt="{{ $item['title'] }}"
             class="w-full h-48 object-cover">

        <div class="p-6">
          <h3 class="text-xl font-semibold mb-2">{{ $item['title'] }}</h3>
          <p class="text-gray-600 mb-3">{{ $item['short_description'] }}</p>
          <p class="text-sm text-gray-500">
            Tech: {{ implode(', ', $item['tech_stack']) }}
          </p>
        </div>

      </a>
    @endforeach
  </div>
</section>
<!-- KONTAK -->
<section id="contact" class="px-6 py-16 bg-white">
  <h2 class="text-3xl font-bold text-center mb-10">Kontak Kami</h2>
  <form name="nameForm" class="max-w-xl mx-auto bg-gray-100 p-8 rounded-xl shadow space-y-4">
    <input name="nama" placeholder="Nama" class="w-full px-4 py-3 border rounded-lg">
    <input name="email" placeholder="Email" class="w-full px-4 py-3 border rounded-lg">
    <textarea name="pesan" placeholder="Pesan" class="w-full px-4 py-3 border rounded-lg"></textarea>
    <button class="w-full bg-blue-600 text-white py-3 rounded-lg">Kirim Pesan</button>
  </form>
</section>

<footer class="bg-slate-800 text-white text-center p-6">
  &copy; 2026 M Nur Rizzik
</footer>

@endsection

@section('javascript')
<script>
  // Toggle menu mobile
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('menu');
  btn.addEventListener('click', () => { menu.classList.toggle('hidden'); });

  // Validasi form
  function validateForm() {
    let nama = document.forms["nameForm"]["nama"].value;
    let email = document.forms["nameForm"]["email"].value;
    let pesan = document.forms["nameForm"]["pesan"].value;

    if (nama === "") { alert("Isi dulu namanya woy"); return false; }
    if (email === "") { alert("Isi dulu emailnya woy"); return false; }
    if (pesan === "") { alert("Isi dulu pesannya woy"); return false; }
  }

  // Simpan pesan ke localStorage
  document.forms["nameForm"].addEventListener("submit", function(e) {
    if (validateForm() === false) { e.preventDefault(); return; }
    e.preventDefault();

    const nama = document.forms["nameForm"]["nama"].value;
    const email = document.forms["nameForm"]["email"].value;
    const pesan = document.forms["nameForm"]["pesan"].value;

    const data = { nama, email, pesan };
    let listData = JSON.parse(localStorage.getItem("pesan")) || [];
    listData.push(data);
    localStorage.setItem("pesan", JSON.stringify(listData));

    document.forms["nameForm"].reset();
    alert("Pesan berhasil disimpan!");
  });
</script>
@endsection