<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - EATERY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Skema Biru-Putih
                        'primary': '#0EA5E9',       /* Sky Blue - Warna Aksi Utama */
                        'secondary': '#38BDF8',     /* Light Blue - Gradasi / Hover */
                        'accent': '#1D4ED8',        /* Dark Blue - Untuk Teks Penting */
                        'bg-light': '#F8FAFC',      /* Off White / Background */
                        'text-dark': '#1F2937',     /* Dark Grayish Blue - Teks Kontras */
                        'input-border': '#E5E7EB',  /* Light Gray - Border Input */
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'rameetto': ['Rameetto One', 'cursive'],
                    },
                    boxShadow: {
                        'custom': '0 25px 50px -12px rgba(30, 64, 175, 0.25)',
                        'button-blue': '0 10px 15px -3px rgba(14, 165, 233, 0.4)',
                        'button-hover': '0 20px 25px -5px rgba(14, 165, 233, 0.5)',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Rameetto+One&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* CSS kustom untuk animasi dan pseudo-elements */
        @keyframes float {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-30px) translateX(20px); }
        }

        body::before {
            content: '';
            position: absolute;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            top: -350px;
            right: -250px;
            animation: float 8s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(30, 64, 175, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -300px;
            left: -200px;
            animation: float 10s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: slideUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex;
            flex-direction: column; /* MEMASTIKAN TATA LETAK KOLOM */
        }

        .logo-circle {
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .logo-circle:hover {
            transform: scale(1.1) rotate(5deg);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-5 relative overflow-hidden font-sans bg-white">

    <div id="welcome" class="container bg-white/95 backdrop-blur-sm rounded-[30px] p-12 max-w-lg w-full shadow-custom relative z-10 border border-primary/30">
        <div class="logo text-center mb-10">
            <h1 class="font-rameetto text-4xl text-accent mb-5 tracking-wider leading-tight">SELAMAT DATANG</h1>
            <div class="logo-circle w-28 h-28 mx-auto bg-white rounded-full flex items-center justify-center shadow-md shadow-accent/20 border-4 border-primary/50">
                <div class="logo-placeholder w-20 h-20 flex flex-col items-center justify-center">
                    <img src="{{asset("assets/img/LOGO EATERY.png")}}" alt="EATERY Logo" class="w-full h-full object-contain"/>
                </div>
            </div>
        </div>

        <h2 class="text-center text-text-dark text-2xl font-bold mb-8">Masuk Sebagai?</h2>

        <div class="buttons flex flex-col gap-5 mb-8">
            <button onclick="showLoginForm('Penyumbang')" class="bg-gradient-to-r from-primary to-secondary text-white py-4 px-8 text-lg font-bold rounded-xl shadow-button-blue transition-all duration-300 hover:translate-y-[-3px] hover:shadow-button-hover active:translate-y-0 active:opacity-90">
                Penyumbang
            </button>
            <button onclick="showLoginForm('Mahasiswa')" class="bg-gradient-to-r from-primary to-secondary text-white py-4 px-8 text-lg font-bold rounded-xl shadow-button-blue transition-all duration-300 hover:translate-y-[-3px] hover:shadow-button-hover active:translate-y-0 active:opacity-90">
                Mahasiswa
            </button>
        </div>

        <div class="footer text-center text-text-dark text-sm mt-6">
            Belum daftar Eatery? <a href="../register/register.html" class="text-primary font-bold transition duration-300 hover:text-accent hover:underline">Register Akun</a>
        </div>
    </div>

    <div id="student-login" class="container bg-white/95 backdrop-blur-sm rounded-[30px] p-12 max-w-lg w-full shadow-custom relative z-10 border border-primary/30 hidden">
        <div class="logo text-center mb-10">
             <h1 class="font-rameetto text-4xl text-accent mb-5 tracking-wider leading-tight">SELAMAT DATANG</h1>
            <div class="logo-circle w-28 h-28 mx-auto bg-white rounded-full flex items-center justify-center shadow-md shadow-accent/20 border-4 border-primary/50 mb-6">
                <div class="logo-placeholder w-20 h-20 flex flex-col items-center justify-center">
                    <img src="{{asset("assets/img/LOGO EATERY.png")}}" alt="EATERY Logo" class="w-full h-full object-contain"/>
                </div>
            </div>
             <h2 class="text-center text-text-dark text-2xl font-bold">Login Mahasiswa</h2>
        </div>

        <form action="{{ Route("login") }}" method="post" class="form flex flex-col gap-5 mt-4">
            @csrf
            <label for="student-email" class="text-text-dark font-medium text-sm">Email UM:</label>
            <input type="email" id="student-email" name="email" placeholder="nama@students.um.ac.id" required
                   class="p-4 border-2 border-input-border rounded-xl text-base transition-all duration-300 font-sans bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/20 placeholder-gray-400">

            <label for="student-pass" class="text-text-dark font-medium text-sm">Password:</label>
            <input type="password" id="student-pass" name="password" placeholder="Masukkan password Anda" required
                   class="p-4 border-2 border-input-border rounded-xl text-base transition-all duration-300 font-sans bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/20 placeholder-gray-400">

            <button type="submit" class="bg-gradient-to-r from-primary to-secondary text-white py-4 text-lg font-bold rounded-xl cursor-pointer transition-all duration-300 mt-4 shadow-button-blue hover:translate-y-[-3px] hover:shadow-button-hover active:translate-y-0 active:opacity-90">
                Masuk
            </button>
            <button type="button" class="back-button bg-gray-100 text-text-dark border border-gray-300 py-3 px-6 text-sm font-semibold rounded-xl transition-all duration-300 hover:bg-gray-200 hover:border-accent/50" onclick="showWelcome()">
                ← Kembali
            </button>
        </form>
    </div>

    <div id="contributor-login" class="container bg-white/95 backdrop-blur-sm rounded-[30px] p-12 max-w-lg w-full shadow-custom relative z-10 border border-primary/30 hidden">
        <div class="logo text-center mb-10">
             <h1 class="font-rameetto text-4xl text-accent mb-5 tracking-wider leading-tight">SELAMAT DATANG</h1>
            <div class="logo-circle w-28 h-28 mx-auto bg-white rounded-full flex items-center justify-center shadow-md shadow-accent/20 border-4 border-primary/50 mb-6">
                <div class="logo-placeholder w-20 h-20 flex flex-col items-center justify-center">
                    <img src="{{asset("assets/img/LOGO EATERY.png")}}" alt="EATERY Logo" class="w-full h-full object-contain"/>
                </div>
            </div>
            <h2 class="text-center text-text-dark text-2xl font-bold">Login Penyumbang</h2>
        </div>

        <form action="{{ Route("login") }}" method="post" class="form flex flex-col gap-5 mt-4">
            @csrf
            <label for="contributor-email" class="text-text-dark font-medium text-sm">Email:</label>
            <input type="email" id="contributor-email" name="email" placeholder="email@example.com" required
                   class="p-4 border-2 border-input-border rounded-xl text-base transition-all duration-300 font-sans bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/20 placeholder-gray-400">

            <label for="contributor-pass" class="text-text-dark font-medium text-sm">Password:</label>
            <input type="password" id="contributor-pass" name="password" placeholder="Masukkan password Anda" required
                   class="p-4 border-2 border-input-border rounded-xl text-base transition-all duration-300 font-sans bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/20 placeholder-gray-400">

            <button type="submit" class="bg-gradient-to-r from-primary to-secondary text-white py-4 text-lg font-bold rounded-xl cursor-pointer transition-all duration-300 mt-4 shadow-button-blue hover:translate-y-[-3px] hover:shadow-button-hover active:translate-y-0 active:opacity-90">
                Masuk
            </button>
            <button type="button" class="back-button bg-gray-100 text-text-dark border border-gray-300 py-3 px-6 text-sm font-semibold rounded-xl transition-all duration-300 hover:bg-gray-200 hover:border-accent/50" onclick="showWelcome()">
                ← Kembali
            </button>
        </form>
    </div>

    <script>
        function showLoginForm(role) {
            document.getElementById('welcome').style.display = 'none';
            if (role === 'Mahasiswa') {
                document.getElementById('student-login').style.display = 'flex';
                document.getElementById('contributor-login').style.display = 'none';
            } else if (role === 'Penyumbang') {
                document.getElementById('contributor-login').style.display = 'flex';
                document.getElementById('student-login').style.display = 'none';
            }
        }

        function showWelcome() {
            document.getElementById('welcome').style.display = 'flex';
            document.getElementById('student-login').style.display = 'none';
            document.getElementById('contributor-login').style.display = 'none';
        }
    </script>
</body>
</html>
