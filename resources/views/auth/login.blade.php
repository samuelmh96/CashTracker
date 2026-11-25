@extends('layouts.auth')
@section('title')
    Iniciar Sesión
@endsection

@section('auth-contents')
    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
    <form method="POST" action="{{ route('login.store') }}" class="mt-14 space-y-5" novalidate>
        <div class="flex flex-col gap-2">
            <label class="font-bold text-sm" for="email">Email</label>

            <input id="email" type="email" placeholder="Email de Registro"
                class="w-full border border-gray-300 p-3 rounded-lg" name="email" tabindex="1"
                value="{{ old('email') }}" />
            <x-input-error field="email" />
        </div>

        <div class="flex flex-col gap-2">
            <div class="flex  items-center justify-between">
                <label class="font-bold text-sm">Password</label>
                <a href="#" class="text-indigo-950" tabindex="3">¿Olvidaste tu Contraseña?</a>
            </div>
            <input type="password" placeholder="Password de Registro" class="w-full border border-gray-300 p-3 rounded-lg"
                name="password" tabindex="2" />
            <x-input-error field="password" />
        </div>
         {{--remember me--}}
        <div class="flex items-center">
            <input type="checkbox" id="remember" name="remember" class="mr-2" />
            <label for="remember" class="text-sm">Recordarme</label>
        </div>

        <input type="submit" value='Iniciar Sesión'
            class="bg-green-950 hover:bg-green-800 w-full p-3 rounded-lg text-white font-bold  text-xl cursor-pointer" />
    </form>
@endsection
