@extends('layouts.frontend')

@section('content')

<div class="w-full max-w-md mx-auto">
    <div class="bg-white shadow rounded px-8 pt-6 pb-8 mb-4">
        <h2 class="text-xl font-bold text-gray-800 mb-6">{{ __('Verify Your Email Address') }}</h2>

        @if (session('resent'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                {{ __('A fresh verification link has been sent to your email address.') }}
            </div>
        @endif

        <p class="text-gray-700">
            {{ __('Before proceeding, please check your email for a verification link.') }}
            {{ __('If you did not receive the email') }}, <a class="text-blue-500 hover:text-blue-700" href="{{ route('verification.resend') }}">{{ __('click here to request another') }}</a>.
        </p>
    </div>
</div>

@endsection
