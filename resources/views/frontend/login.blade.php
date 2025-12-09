<div class="casual">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="area mb-4">
                    <div class="area-topic">
                        <h2>Login to Your Account</h2>
                    </div>
                    <div class="area-content GreyArea">
                        <p>Enter your credentials to access all features.</p>
                    </div>
                </div>

                <div class="login-form-container">
                    <form action="{{ route('login.submit') }}" method="POST" class="modern-form">
                        @csrf
                        <input type="hidden" name="email" value="user1@gmail.com">
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror

                        <div class="form-group">
                            <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            @error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group remember-me">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">Remember me</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn-primary">
                                <i class="fa-solid fa-sign-in-alt"></i> Login
                            </button>
                        </div>

                        <!-- <div class="form-footer">
                            Don't have an account? <a href="{{ route('register') }}">Register here</a>
                        </div> -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .login-form-container {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 40px;
        margin-left: auto;
        margin-right: auto;
        max-width: 600px;
    }

    .modern-form .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .modern-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
        color: #444;
        font-size: 15px;
    }

    .modern-form label i {
        margin-right: 8px;
        color: #4285f4;
    }

    .modern-form input {
        width: 100%;
        padding: 14px 16px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f9f9f9;
    }

    .modern-form input:focus {
        border-color: #4285f4;
        outline: none;
        box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.2);
        background-color: #fff;
    }

    .remember-me {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: auto;
        margin-right: 8px;
    }

    .checkbox-wrapper label {
        display: inline;
        margin-bottom: 0;
    }

    .forgot-password {
        color: #4285f4;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: color 0.3s;
    }

    .forgot-password:hover {
        color: #3367d6;
        text-decoration: underline;
    }

    .btn-primary {
        width: 100%;
        background-color: #4285f4;
        color: white;
        border: none;
        padding: 16px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    .btn-primary:hover {
        background-color: #3367d6;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(66, 133, 244, 0.3);
    }

    .error-message {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 8px;
        display: block;
    }

    .form-footer {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 15px;
    }

    .form-footer a {
        color: #4285f4;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }

    .form-footer a:hover {
        color: #3367d6;
        text-decoration: underline;
    }

    .area-topic h2 {
        color: #333;
        text-align: center;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .area-content {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }

    .GreyArea {
        background-color: #f5f7fa;
        padding: 20px;
        border-radius: 6px;
    }
</style>
