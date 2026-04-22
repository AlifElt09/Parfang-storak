<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-white text-black">
    <div class="flex min-h-screen items-center justify-center px-6 py-10">
        <div class="w-full max-w-md">
            <h1 class="text-5xl font-bold tracking-tight text-[#111827]">Welcome back</h1>
            <p class="mt-4 text-lg text-black/55">Welcome back! Please enter your details.</p>

            <form action="{{ route('login.store') }}" method="POST" class="mt-10 space-y-6">
                @csrf

                <div class="space-y-3">
                    <label class="text-base font-semibold text-[#111827] mb-3">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input h-14 w-full rounded-xl border border-black/15 bg-white px-4 text-base text-black placeholder:text-black/30 focus:border-black" placeholder="Enter your email" required autofocus>
                    @error('email')
                        <p class="text-sm text-black">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3">
                    <label class="text-base font-semibold text-[#111827] mb-3">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" class="input h-14 w-full rounded-xl border border-black/15 bg-white px-4 pr-16 text-base text-black placeholder:text-black/30 focus:border-black" placeholder="Password" required>
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-black/45"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>

                <div>
                    <a href="#" class="text-base font-semibold text-[#111827]">Forgot password</a>
                </div>

                <button type="submit" class="btn h-14 w-full rounded-xl border-0 bg-[#111827] text-base font-semibold text-white hover:bg-[#0b1220]">Login</button>
            </form>

            <a href="{{ route('google.redirect') }}" class="btn mt-4 flex h-14 w-full items-center justify-center gap-3 rounded-xl border border-black/15 bg-white text-base font-semibold text-[#111827] hover:bg-neutral-50">
                <i class="fa-brands fa-google text-xl"></i>
                <span>Sign in with Google</span>
            </a>

            <p class="mt-10 text-center text-base text-black/55">
                Don’t have an account?
                <span class="font-semibold text-[#111827]">Sign up for free</span>
            </p>
        </div>
    </div>

    <script>
        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const hidden = password.type === 'password';
            password.type = hidden ? 'text' : 'password';
            togglePassword.innerHTML = hidden ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
        });
    </script>
</body>
</html>
