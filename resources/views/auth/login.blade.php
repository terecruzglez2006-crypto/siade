@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 w-full max-w-md">
        <div class="text-center mb-6">
            <h2 class="text-xl font-extrabold text-gray-900">Iniciar Sesión - SIADE 2026</h2>
            <p class="text-xs text-gray-500 mt-1">Sistema Integral de Administración de Desayunos Escolares</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Correo Electrónico</label>
                <input type="email" name="email" required value="crystal@siade.gob.mx" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-xl outline-none focus:border-difPrimary font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Contraseña</label>
                <input type="password" name="password" required value="12345678" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-xl outline-none focus:border-difPrimary font-medium">
            </div>

            <button type="submit" class="w-full bg-difDark hover:bg-emerald-900 text-white font-bold py-2.5 rounded-xl text-xs transition shadow">
                Entrar al Sistema
            </button>
        </form>
    </div>
</div>
@endsection