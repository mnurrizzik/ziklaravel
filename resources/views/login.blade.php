@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="min-h-screen flex items-center justify-center">

    <form id="loginForm"
          class="bg-white p-8 rounded-xl shadow w-full max-w-md space-y-4">

        <h2 class="text-2xl font-bold text-center">
            Login
        </h2>

        <input type="text"
               id="username"
               placeholder="Username"
               class="w-full border px-4 py-2 rounded"
               required>

        <input type="password"
               id="password"
               placeholder="Password"
               class="w-full border px-4 py-2 rounded"
               required>

        <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded">
            Login
        </button>

    </form>

</div>

@endsection


@section('javascript')

<script>

document.getElementById("loginForm").addEventListener("submit", function(e){

    e.preventDefault();

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    if(username === "admin" && password === "123"){

        localStorage.setItem("auth", JSON.stringify({
            isLogin: true,
            username: username
        }));

        window.location.href = "{{ route('data') }}";

    }
    else{

        alert("Username atau password salah");

    }

});

</script>

@endsections