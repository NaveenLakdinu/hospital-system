<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — MediCare24</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/40 to-sky-50/40 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Brand Header -->
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center gap-2 mb-2 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <span class="font-display font-extrabold text-2xl tracking-tight text-slate-800">
                    MediCare<span class="text-emerald-600">24</span>
                </span>
            </a>
            <p class="text-xs font-semibold tracking-wider uppercase text-slate-500">Family Care Medical Center & Pharmacy</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10">
            <!-- Header Icon & Security Badge -->
            <div class="text-center mb-6">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-3 shadow-inner">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Verified Clinical Security
                </div>
                <h1 class="font-display font-bold text-2xl text-slate-800">Set New Password</h1>
                <p class="text-sm text-slate-500 mt-1">Choose a secure password for your account</p>
            </div>

            <form method="POST"
                  action="{{ route('password.store') }}"
                  x-data="{
                      submitting: false,
                      showPass: false,
                      showConfirm: false,
                      password: '',
                      confirmation: '',
                      get hasLength() { return this.password.length >= 8; },
                      get hasMixed() { return /[a-z]/.test(this.password) && /[A-Z]/.test(this.password); },
                      get hasNumber() { return /[0-9]/.test(this.password); },
                      get strength() {
                          let score = 0;
                          if (this.hasLength) score++;
                          if (this.hasMixed) score++;
                          if (this.hasNumber) score++;
                          return score;
                      },
                      get isMatch() {
                          return this.confirmation.length > 0 && this.password === this.confirmation;
                      },
                      get isMismatch() {
                          return this.confirmation.length > 0 && this.password !== this.confirmation;
                      }
                  }"
                  @submit="submitting = true"
                  class="space-y-5">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-700 tracking-wide uppercase">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email', $request->email) }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full pl-11 pr-4 py-3 bg-slate-50/70 border @error('email') border-rose-300 bg-rose-50/30 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-emerald-500/20 @enderror rounded-xl text-sm placeholder:text-slate-400 transition-all focus:outline-none focus:ring-4 shadow-sm" />
                    </div>
                    @error('email')
                        <div class="flex items-center gap-1.5 mt-1.5 text-xs text-rose-600 font-medium">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700 tracking-wide uppercase">
                        New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password"
                               :type="showPass ? 'text' : 'password'"
                               name="password"
                               x-model="password"
                               required
                               autocomplete="new-password"
                               placeholder="Minimum 8 characters"
                               class="w-full pl-11 pr-11 py-3 bg-slate-50/70 border @error('password') border-rose-300 bg-rose-50/30 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-emerald-500/20 @enderror rounded-xl text-sm placeholder:text-slate-400 transition-all focus:outline-none focus:ring-4 shadow-sm" />
                        <button type="button"
                                @click="showPass = !showPass"
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <template x-if="!showPass">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showPass">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>

                    <!-- Password Strength Meter -->
                    <div x-show="password.length > 0" x-cloak class="mt-2 space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500">
                            <span>Password Strength:</span>
                            <span :class="{
                                'text-rose-600': strength === 1,
                                'text-amber-600': strength === 2,
                                'text-emerald-600': strength === 3
                            }" x-text="strength === 3 ? 'Strong' : (strength === 2 ? 'Medium' : 'Weak')"></span>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 h-1.5">
                            <div class="rounded-full transition-colors duration-300"
                                 :class="strength >= 1 ? (strength === 1 ? 'bg-rose-500' : (strength === 2 ? 'bg-amber-500' : 'bg-emerald-500')) : 'bg-slate-200'"></div>
                            <div class="rounded-full transition-colors duration-300"
                                 :class="strength >= 2 ? (strength === 2 ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-slate-200'"></div>
                            <div class="rounded-full transition-colors duration-300"
                                 :class="strength === 3 ? 'bg-emerald-500' : 'bg-slate-200'"></div>
                        </div>
                        <div class="flex flex-wrap gap-2 text-[10px] text-slate-500 pt-1">
                            <span class="inline-flex items-center gap-1" :class="hasLength ? 'text-emerald-600 font-semibold' : 'text-slate-400'">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                8+ characters
                            </span>
                            <span class="inline-flex items-center gap-1" :class="hasMixed ? 'text-emerald-600 font-semibold' : 'text-slate-400'">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Upper & lowercase
                            </span>
                            <span class="inline-flex items-center gap-1" :class="hasNumber ? 'text-emerald-600 font-semibold' : 'text-slate-400'">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Number (0-9)
                            </span>
                        </div>
                    </div>

                    @error('password')
                        <div class="flex items-center gap-1.5 mt-1.5 text-xs text-rose-600 font-medium">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 tracking-wide uppercase">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <input id="password_confirmation"
                               :type="showConfirm ? 'text' : 'password'"
                               name="password_confirmation"
                               x-model="confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Re-enter new password"
                               class="w-full pl-11 pr-11 py-3 bg-slate-50/70 border @error('password_confirmation') border-rose-300 bg-rose-50/30 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:bg-white focus:ring-emerald-500/20 @enderror rounded-xl text-sm placeholder:text-slate-400 transition-all focus:outline-none focus:ring-4 shadow-sm" />
                        <button type="button"
                                @click="showConfirm = !showConfirm"
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <template x-if="!showConfirm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </template>
                            <template x-if="showConfirm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </template>
                        </button>
                    </div>

                    <!-- Live Password Match Indicator -->
                    <div x-show="confirmation.length > 0" x-cloak class="mt-2 text-xs">
                        <template x-if="isMatch">
                            <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Passwords match
                            </span>
                        </template>
                        <template x-if="isMismatch">
                            <span class="inline-flex items-center gap-1 text-rose-500 font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Passwords do not match
                            </span>
                        </template>
                    </div>

                    @error('password_confirmation')
                        <div class="flex items-center gap-1.5 mt-1.5 text-xs text-rose-600 font-medium">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Action Button -->
                <div class="pt-2">
                    <button type="submit"
                            :disabled="submitting"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                        <template x-if="submitting">
                            <span class="inline-flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Updating Password...</span>
                            </span>
                        </template>
                        <template x-if="!submitting">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Reset Password</span>
                            </span>
                        </template>
                    </button>
                </div>

                <!-- Back to Sign In Link -->
                <div class="pt-2 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Back to Sign In</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
