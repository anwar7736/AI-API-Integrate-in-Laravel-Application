<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
}; ?>
<div class="flex flex-col gap-6">
    <x-auth-header title="Log in to your account" description="Enter your email and password below to log in" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input wire:model="email" label="{{ __('Email address') }}" type="email" name="email" required autofocus
            autocomplete="email" placeholder="email@example.com" />

        <!-- Password -->
        <div class="relative">
            <flux:input wire:model="password" label="{{ __('Password') }}" type="password" name="password" required
                autocomplete="current-password" placeholder="Password" />

            @if (Route::has('password.request'))
                <x-text-link class="absolute right-0 top-0" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </x-text-link>
            @endif
        </div>

        <!-- Remember Me -->
        <flux:checkbox wire:model="remember" label="{{ __('Remember me') }}" />
        <div class="relative">
            <video id="video" class="w-full" height="240" autoplay></video>
            <canvas id="canvas" style="display:none;"></canvas>
            <br>
            <div class="flex items-center justify-end gap-3">
                <flux:button variant="primary" type="submit" class="w-full cursor-pointer">{{ __('Log in') }}
                </flux:button>
                <flux:button variant="danger" type="button" id="faceLoginBtn"
                    class="btn bg-purple-500 rounded-md px-3 py-2 cursor-pointer text-white hover:bg-purple-300 disabled:opacity-50 w-full cursor-pointer">
                    {{ __('Log in with Face') }}
                </flux:button>
            </div>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
        Don't have an account?
        <x-text-link href="{{ route('register') }}">Sign up</x-text-link>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
    $(document).ready(function() {

        const video = document.getElementById('video');
        let modelsLoaded = false;

        // start webcam
        navigator.mediaDevices.getUserMedia({
                video: true
            })
            .then(stream => {
                video.srcObject = stream;
            });

        // load models
        async function loadModels() {
            try {
                await Promise.all([
                    faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                    faceapi.nets.ssdMobilenetv1.loadFromUri('/models')
                ]);

                modelsLoaded = true;
                console.log('Models loaded');

            } catch (e) {
                console.error("MODEL LOAD ERROR:", e);
            }
        }

        loadModels();

        $('#faceLoginBtn').click(async function() {
            const $this = $(this);

            if (!modelsLoaded) {
                console.log('Models loading... wait');
            }

            const detections = await faceapi
                .detectSingleFace(video)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!detections) {
                alert('No face detected');
                return;
            }

            const descriptor = Array.from(detections.descriptor);

            $.ajax({
                url: '/face-login',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    face_descriptor: JSON.stringify(descriptor)
                },
                beforeSend: function() {
                    $this.attr('disabled', true);
                },
                success: function(res) {
                    $this.attr('disabled', false);
                    if (res.success) {
                        window.location.href = '/dashboard';
                    } else {
                        alert(res.message);
                    }
                },
                error: function(err) {
                    $this.attr('disabled', false);
                    console.error("AJAX ERROR:", err);
                }
            });

        });

    });
</script>
