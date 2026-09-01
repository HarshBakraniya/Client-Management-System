<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Code — Clavio</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[var(--bg-main)] text-[var(--text-body)] antialiased">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">

            {{-- Brand --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[var(--primary-light)] border border-[var(--primary-border)] mb-4">
                    <span class="text-2xl font-black text-[var(--primary-text)]">C</span>
                </div>
                <h1 class="text-2xl font-black text-[var(--text-main)] tracking-tight">Verify your email</h1>
                <p class="text-sm text-[var(--text-muted)] mt-2">
                    Enter the 6-digit code we generated for your account.
                </p>
            </div>

            {{-- Card --}}
            <div class="clavio-card p-6 sm:p-8 space-y-5">

                {{-- Timer note --}}
                <div class="flex items-center justify-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[var(--text-muted)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[var(--primary-text)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span id="code-timer">Code valid for 90s</span>
                </div>

                {{-- Demo code (dev only) --}}
                <div id="demo-code-alert" class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 text-center">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider mb-1">Your verification code</p>
                    <p class="text-3xl font-mono font-black tracking-[0.35em] text-[var(--text-main)]">
                        {{ $demoCode }}
                    </p>
                </div>

                {{-- Errors --}}
                @if ($errors->any())
                    <div class="px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400 text-xs font-bold">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('verify.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1.5 text-center">
                            Verification code
                        </label>
                        <input type="text" name="code" maxlength="6" inputmode="numeric" pattern="[0-9]*" placeholder="000000" required autofocus autocomplete="one-time-code" class="w-full text-center text-2xl sm:text-3xl tracking-[0.4em] font-mono font-black px-4 py-3.5 rounded-xl clavio-input text-[var(--text-main)] placeholder:text-[var(--text-muted)]">
                    </div>

                    <button type="submit" class="w-full px-5 py-3 text-sm font-black rounded-xl btn-primary shadow-md">
                        Verify & Create Account
                    </button>
                </form>

                <p class="text-[11px] text-center text-[var(--text-muted)]">
                    Didn’t get a code?
                    <a href="{{ url()->previous() }}" class="font-bold text-[var(--primary-text)] hover:underline">
                        Go back
                    </a>
                </p>
            </div>

            <p class="text-[10px] text-center text-[var(--text-muted)] mt-6 font-mono">
                Clavio Client Platform · Secure verification
            </p>
        </div>
    </div>

    <script>
        setTimeout(function () {
            const alertBox = document.getElementById('demo-code-alert');
            if (!alertBox) return;
            alertBox.style.transition = 'opacity 0.3s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => alertBox.remove(), 300);
        }, 30000);

        (function () {
            let remaining = 90; // seconds
            const el = document.getElementById('code-timer');
            const input = document.querySelector('input[name="code"]');
            const submitBtn = document.querySelector('form button[type="submit"]');

            function render() {
                if (!el) return;

                if (remaining > 0) {
                    el.textContent = 'Code valid for ' + remaining + 's';
                    el.classList.remove('text-rose-500');
                } else {
                    el.textContent = 'Code expired';
                    el.classList.add('text-rose-500');

                    if (input) {
                        input.disabled = true;
                        input.classList.add('opacity-60', 'cursor-not-allowed');
                    }
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-60', 'cursor-not-allowed');
                    }
                }
            }

            render();

            const interval = setInterval(function () {
                remaining -= 1;
                render();
                if (remaining <= 0) clearInterval(interval);
            }, 1000);

            // optional: hide demo code after 30s (your existing logic)
            setTimeout(function () {
                const alertBox = document.getElementById('demo-code-alert');
                if (!alertBox) return;
                alertBox.style.transition = 'opacity 0.35s ease';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 350);
            }, 30000);
        })();
    </script>
</body>
</html>