@extends('layouts.guest_layout')
@section('content')
        <div>
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Succès!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                        <svg class="fill-current h-6 w-6 text-green-500" role="button"
                            onclick="this.parentElement.parentElement.style.display='none';" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20">
                            <title>Fermer</title>
                            <path
                                d="M14.348 5.652a1 1 0 00-1.414 0L10 8.586 7.066 5.652a1 1 0 10-1.414 1.414L8.586 10l-2.934 2.934a1 1 0 101.414 1.414L10 11.414l2.934 2.934a1 1 0 001.414-1.414L11.414 10l2.934-2.934a1 1 0 000-1.414z" />
                        </svg>
                    </span>
                </div>
            @endif
        </div>
        </h2>
        <div class="flex items-center justify-center p-4 min-h-screen">
            <div class="bg-white shadow-lg rounded-xl w-full max-w-2xl p-8 text-center">
                <!-- Welcoming Message -->
                <h1 class="text-3xl font-bold text-blue-600 mb-6">Bienvenue sur notre plateforme!</h1>
                <p class="text-gray-600 mb-8">Choisissez une option pour commencer votre création.</p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('clients.create', 'avec_support') }}"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 transition">
                        Créer avec support
                    </a>
                    <a href="{{ route('clients.create', 'son_support') }}"
                        class="px-6 py-3 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 transition">
                        Création son support
                    </a>
                </div>
            </div>
        </div>
@endsection

