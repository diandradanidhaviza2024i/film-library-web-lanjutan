<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FilmVault</title>
    <!-- Memanggil Tailwind langsung dari Internet (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased">

    <!-- Container Utama -->
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center relative" style="background-image: url('https://images.unsplash.com/photo-1574267432553-4b4628081524?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        
        <!-- Overlay Gelap -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/90 via-black/60 to-black/90"></div> 
        
        <!-- Card Form Login -->
        <div class="relative z-10 w-full max-w-[450px] bg-black/85 p-10 sm:p-14 rounded-lg shadow-[0_0_50px_rgba(0,0,0,0.9)] border border-white/5 backdrop-blur-sm mx-4">
            
            <!-- Judul -->
            <div class="text-center mb-10">
                <h1 class="text-4xl sm:text-5xl font-black tracking-widest text-[#E50914] mb-2 drop-shadow-lg">FILMVAULT</h1>
                <p class="text-gray-400 font-medium">Sign In to start watching</p>
            </div>
            
            <!-- Form Login Laravel -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Menampilkan Error jika login salah -->
                @if ($errors->any())
                    <div class="mb-4 text-[#E50914] text-sm bg-red-900/20 p-3 rounded">
                        Email atau password salah.
                    </div>
                @endif
                
                <!-- Input Email -->
                <div class="mb-5">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Email or phone number"
                        class="w-full bg-[#333333] border-none text-white rounded-[4px] px-4 py-4 focus:outline-none focus:ring-2 focus:ring-[#E50914] focus:bg-[#454545] transition-colors placeholder-gray-500">
                </div>

                <!-- Input Password -->
                <div class="mb-8">
                    <input id="password" type="password" name="password" required placeholder="Password"
                        class="w-full bg-[#333333] border-none text-white rounded-[4px] px-4 py-4 focus:outline-none focus:ring-2 focus:ring-[#E50914] focus:bg-[#454545] transition-colors placeholder-gray-500">
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="w-full bg-[#E50914] hover:bg-[#c11119] text-white font-bold rounded-[4px] py-3.5 transition duration-300 text-lg shadow-[0_4px_14px_rgba(229,9,20,0.3)] hover:shadow-[0_6px_20px_rgba(229,9,20,0.5)]">
                    Sign In
                </button>
                
                <!-- Remember Me & Forgot Password -->
                <div class="flex justify-between items-center mt-5 text-sm text-[#b3b3b3]">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="rounded-[2px] bg-[#737373] border-none text-[#E50914] focus:ring-0 focus:ring-offset-0 cursor-pointer">
                        <span class="group-hover:text-white transition">Remember me</span>
                    </label>
                    <a href="#" class="hover:underline hover:text-white transition">Need help?</a>
                </div>
            </form>
            
            <div class="mt-16 text-[#8c8c8c] text-sm">
                New to FilmVault? 
                <a href="{{ route('register') }}" class="text-white hover:underline text-base font-medium ml-1">Sign up now.</a>
            </div>
            
        </div>
    </div>
</body>
</html>