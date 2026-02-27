@extends('layouts.app')

@section('title', 'Data')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-8">

    <header class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">

        <h1 class="text-3xl font-bold text-gray-900">
            📩 Data pesan masuk
        </h1>

        <div class="flex gap-3 mt-4 md:mt-0">

            <a href="{{ route('home') }}"
               class="bg-gray-600 hover:bg-gray-500 text-white px-5 py-2 rounded-lg font-semibold transition">
                Kembali ke Beranda
            </a>

            <button onclick="logout()"
                    class="bg-red-600 hover:bg-red-500 text-white px-5 py-2 rounded-lg font-semibold transition">
                Logout
            </button>

        </div>

    </header>

    <section class="bg-white rounded-xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-800 text-white">

                    <tr>
                        <th class="px-4 py-3 text-center">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Pesan</th>
                    </tr>

                </thead>

                <tbody id="dataTable" class="divide-y"></tbody>

            </table>

        </div>

        <div id="emptyState" class="hidden text-center py-10 text-gray-500">
            Belum ada data pesan masuk
        </div>

    </section>

</div>

@endsection

@section('javascript')

<script>

// ================= CEK LOGIN =================

const auth = JSON.parse(localStorage.getItem("auth"));

if (!auth || auth.isLogin !== true) {

    window.location.href = "{{ route('login') }}";

}


// ================= LOAD DATA =================

const dataTable = document.getElementById("dataTable");
const emptyState = document.getElementById("emptyState");

const pesan = JSON.parse(localStorage.getItem("pesan")) || [];

if (pesan.length === 0) {

    emptyState.classList.remove("hidden");

} else {

    pesan.forEach((item, index) => {

        const row = document.createElement("tr");

        row.innerHTML = `
            <td class="px-4 py-3 text-center">${index + 1}</td>
            <td class="px-4 py-3">${item.nama}</td>
            <td class="px-4 py-3">${item.email}</td>
            <td class="px-4 py-3">${item.pesan}</td>
        `;

        dataTable.appendChild(row);

    });

}


// ================= LOGOUT =================

function logout() {

    localStorage.removeItem("auth");

    window.location.href = "{{ route('login') }}";

}

</script>

@endsection