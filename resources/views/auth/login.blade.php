@extends('layouts.admin')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-md bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100">
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-slate-800">Admin Login</h2>
        <p class="text-slate-400 text-sm mt-1">Gunakan akun pengelola sistem</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border-slate-200 focus:ring-blue-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border-slate-200 focus:ring-blue-500 transition">
            </div>
            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl hover:bg-blue-600 transition shadow-lg mt-4">
                Masuk ke Panel
            </button>
        </div>
    </form>
</div>
@endsection