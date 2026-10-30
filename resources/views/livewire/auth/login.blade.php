<div>

    <div class="login-container">

        <div class="login-card">

            <div class="login-header">

                <div class="material-logo">
                    <div class="logo-layers">
                        <div class="layer layer-1"></div>
                        <div class="layer layer-2"></div>
                        <div class="layer layer-3"></div>
                    </div>
                </div>

                <h2>
                    {{ $otpStep ? 'Verify Login' : 'Sign in' }}
                </h2>

                <p>
                    {{ $otpStep
                        ? 'Enter the verification code sent to your email'
                        : 'to continue to your account' }}
                </p>

            </div>

            {{-- Success Message --}}
            @if(session()->has('success'))

                <div style="
                    text-align:center;
                    font-size:14px;
                    color:green;
                    margin-bottom:20px;
                ">
                    {{ session('success') }}
                </div>

            @endif

            {{-- Error Message --}}
            @if(session()->has('error'))

                <div style="
                    text-align:center;
                    font-size:14px;
                    color:red;
                    margin-bottom:20px;
                ">
                    {{ session('error') }}
                </div>

            @endif


            {{-- ==============================================
                 LOGIN FORM
            ============================================== --}}

            @if(!$otpStep)

                <form
                    wire:submit.prevent="login"
                    class="login-form"
                    id="loginForm"
                >

                    {{-- Email --}}
                    <div class="form-group">

                        <div class="input-wrapper">

                            <input
                                wire:model.blur="email"
                                type="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="username"
                            >

                            <label for="email">
                                Email
                            </label>

                            <div class="input-line"></div>
                            <div class="ripple-container"></div>

                        </div>

                        @error('email')
                            <span class="error-message"
                                  style="display:block;color:red;">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- Password --}}
                    <div class="form-group">

                        <div class="input-wrapper password-wrapper">

                            <input
                                wire:model="password"
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                            >

                            <label for="password">
                                Password
                            </label>

                            <div class="input-line"></div>

                            <button
                                type="button"
                                class="password-toggle"
                                id="passwordToggle"
                                aria-label="Toggle password visibility"
                            >
                                <div class="toggle-ripple"></div>
                                <span class="toggle-icon"></span>
                            </button>

                            <div class="ripple-container"></div>

                        </div>

                        @error('password')
                            <span class="error-message"
                                  style="display:block;color:red;">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- Options --}}
                    <div class="form-options">

                        <div class="checkbox-wrapper">

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                            >

                            <label for="remember" class="checkbox-label">

                                <div class="checkbox-material">
                                    <div class="checkbox-ripple"></div>

                                    <svg class="checkbox-icon" viewBox="0 0 24 24">
                                        <path class="checkbox-path"
                                              d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                    </svg>

                                </div>

                                Keep me signed in

                            </label>

                        </div>

                        <a href="#" class="forgot-password">
                            Forgot password?
                        </a>

                    </div>


                    {{-- Login Button --}}
                    <button
                        type="submit"
                        class="login-btn material-btn"
                        wire:loading.attr="disabled"
                        wire:target="login"
                    >

                        <div class="btn-ripple"></div>

                        <span class="btn-text"
                              wire:loading.remove
                              wire:target="login">
                            SIGN IN
                        </span>

                        <span class="btn-text"
                              wire:loading
                              wire:target="login">
                            SENDING OTP...
                        </span>

                        <div class="btn-loader">
                            <svg class="loader-circle" viewBox="0 0 50 50">
                                <circle class="loader-path"
                                        cx="25"
                                        cy="25"
                                        r="12"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="3"/>
                            </svg>
                        </div>

                    </button>

                </form>

            @else

                {{-- ==============================================
                     OTP VERIFICATION FORM
                ============================================== --}}

                <form
                    wire:submit.prevent="verifyOtp"
                    class="login-form"
                >

                    <div style="
                        text-align:center;
                        margin-bottom:25px;
                    ">

                        <p>
                            We sent a 6-digit verification code to:
                        </p>

                        <strong>
                            {{ $maskedEmail }}
                        </strong>

                    </div>


                    {{-- OTP Input --}}
                    <div class="form-group">

                        <div class="input-wrapper">

                            <input
                                wire:model="otp"
                                type="text"
                                id="otp"
                                name="otp"
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                autocomplete="one-time-code"
                                required
                                style="
                                    text-align:center;
                                    font-size:24px;
                                    letter-spacing:8px;
                                "
                            >

                            <label for="otp">
                                Verification Code
                            </label>

                            <div class="input-line"></div>
                            <div class="ripple-container"></div>

                        </div>

                        @error('otp')
                            <span class="error-message"
                                  style="display:block;color:red;">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- Verify Button --}}
                    <button
                        type="submit"
                        class="login-btn material-btn"
                        wire:loading.attr="disabled"
                        wire:target="verifyOtp"
                    >

                        <span class="btn-text"
                              wire:loading.remove
                              wire:target="verifyOtp">
                            VERIFY & SIGN IN
                        </span>

                        <span class="btn-text"
                              wire:loading
                              wire:target="verifyOtp">
                            VERIFYING...
                        </span>

                    </button>


                    {{-- Resend OTP --}}
                    <div style="
                        text-align:center;
                        margin-top:20px;
                    ">

                        <button
                            type="button"
                            wire:click="resendOtp"
                            wire:loading.attr="disabled"
                            wire:target="resendOtp"
                            style="
                                background:none;
                                border:none;
                                color:#0d6efd;
                                cursor:pointer;
                                font-size:14px;
                            "
                        >
                            Resend Verification Code
                        </button>

                    </div>


                    {{-- Back to Login --}}
                    <div style="
                        text-align:center;
                        margin-top:15px;
                    ">

                        <button
                            type="button"
                            wire:click="backToLogin"
                            style="
                                background:none;
                                border:none;
                                color:#777;
                                cursor:pointer;
                                font-size:14px;
                            "
                        >
                            Back to Login
                        </button>

                    </div>

                </form>

            @endif


            {{-- Existing Success Animation --}}
            <div class="success-message" id="successMessage">

                <div class="success-elevation">

                    <div class="success-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>

                    </div>

                    <h3>
                        Welcome back!
                    </h3>

                    <p>
                        Signing you in...
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>