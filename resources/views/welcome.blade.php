<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Red Educativa | Inicio</title>
    <link rel="icon" type="image/png" href="https://i.ibb.co/6y4n5jL/logo-red-t.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        /* Glow rojo */
        .btn-glow {
            box-shadow: 0 0 15px rgba(185, 28, 28, .55);
            transition: all .3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 0 25px rgba(185, 28, 28, .85);
            transform: scale(1.05);
        }
        /* Contador rojo */
        .counter {
            font-size: 2.5rem;
            font-weight: 700;
            color: #B91C1C; /* rojo intenso */
        }
        /* WhatsApp flotante */
        .whatsapp {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 50;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR rojo oscuro -->
<nav class="fixed w-full bg-red-900/90 backdrop-blur shadow-md z-40">
    <div class="max-w-7xl mx-auto px-6 flex h-16 items-center justify-between">
        <a href="/" class="flex items-center space-x-2">
            <img src="{{asset('images/fondo.png')}}" alt="Logo Red Educativa" class="h-10">
            <span class="hidden sm:inline text-white font-bold">Red Educativa</span>
        </a>

        <div class="hidden md:flex space-x-6 text-sm font-medium text-white">
            <a href="#articulos" class="hover:text-red-200">Artículos</a>
            <a href="#revistas" class="hover:text-red-200">Revistas</a>
            <a href="#cursos"   class="hover:text-red-200">Cursos</a>
            <a href="#talleres" class="hover:text-red-200">Talleres</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="ml-4 bg-white text-red-900 px-4 py-2 rounded hover:bg-red-50">Dashboard</a>
            @else
                <a href="{{ route('login') }}"  class="hover:text-red-200">Login</a>
                <a href="{{ route('register')}}" class="ml-4 bg-white text-red-900 px-4 py-2 rounded hover:bg-red-50">Registro</a>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO degradado rojo -->
<!-- HERO con imagen institucional roja -->
<section class="relative h-screen flex items-center justify-center text-white bg-cover bg-center"
         style="background-image: linear-gradient(rgba(127,29,29,.6), rgba(127,29,29,.6)), url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1350&q=80')">
    <div data-aos="fade-up" class="text-center px-4">
        <h1 class="text-5xl md:text-7xl font-extrabold mb-4">Inspira tu Mente</h1>
        <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">Artículos, cursos y talleres diseñados para tu crecimiento personal y profesional.</p>
        <a href="#articulos" class="inline-block bg-red-700 text-white px-8 py-4 rounded-full btn-glow">Explorar ahora</a>
    </div>
</section>

<!-- CONTADORES -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center" data-aos="fade-up">
        <div><div class="counter" data-target="">0</div><p class="text-gray-600">Artículos</p></div>
        <div><div class="counter" data-target="24">0</div><p class="text-gray-600">Revistas</p></div>
        <div><div class="counter" data-target="15">0</div><p class="text-gray-600">Cursos</p></div>
        <div><div class="counter" data-target="30">0</div><p class="text-gray-600">Talleres</p></div>
    </div>
</section>

<!-- ARTÍCULOS -->
<section id="articulos" class="py-16 bg-red-50">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12 text-red-900" data-aos="fade-up">Últimos Artículos</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        </div>
        <div class="text-center mt-10">
            <a href="/articulos" class="inline-block bg-red-700 text-white px-6 py-3 rounded-full btn-glow">Ver todos los artículos</a>
        </div>
    </div>
</section>

<!-- TESTIMONIOS -->
@php
  $testimonios = [
      ['nombre'=>'Ana G.',     'texto'=>'Una fuente constante de inspiración y conocimiento.'],
      ['nombre'=>'Carlos M.',  'texto'=>'Los cursos me han ayudado a crecer profesionalmente.'],
      ['nombre'=>'Laura P.',   'texto'=>'La mejor revista digital que he encontrado.']
  ];
@endphp

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-6 text-center" data-aos="fade-up">
        <h2 class="text-4xl font-bold mb-8 text-red-900">Lo que dicen nuestros lectores</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($testimonios as $t)
                <div class="bg-red-50 p-6 rounded-xl shadow">
                    <p class="text-gray-700 mb-4">"{{ $t['texto'] }}"</p>
                    <h4 class="font-bold text-red-900">— {{ $t['nombre'] }}</h4>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FOOTER rojo oscuro -->
<footer class="bg-red-900 text-white py-10">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-4 gap-8 text-sm">
        <div class="flex items-center space-x-3">
            <img src="{{asset('images/fondo.png')}}" alt="Logo" class="h-10">
            <span class="font-bold">Red Educativa</span>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Enlaces</h4>
            <ul class="space-y-1 text-red-200">
                <li><a href="/articulos" class="hover:text-white">Artículos</a></li>
                <li><a href="/revistas" class="hover:text-white">Revistas</a></li>
                <li><a href="/cursos"   class="hover:text-white">Cursos</a></li>
                <li><a href="/talleres" class="hover:text-white">Talleres</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Contacto</h4>
            <p class="text-red-200">Robert.anyelo.71@gmail.com</p>
            <p class="text-red-200">73439152</p>
        </div>
        <div>
            <h4 class="font-semibold mb-2">Síguenos</h4>
            <div class="flex space-x-3">
                <a href="#"><img src="https://img.icons8.com/fluent/24/ffffff/facebook-new.png" alt="FB"></a>
                <a href="#"><img src="https://img.icons8.com/fluent/24/ffffff/twitter.png" alt="TW"></a>
                <a href="#"><img src="https://img.icons8.com/fluent/24/ffffff/instagram-new.png" alt="IG"></a>
            </div>
        </div>
    </div>
    <div class="text-center text-xs text-red-300 mt-8">
        &copy; 2025 Red Educativa – Docente Investigador. Todos los derechos reservados.
    </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/+59173439152" target="_blank" class="whatsapp">
    <img src="https://img.icons8.com/color/48/whatsapp--v1.png" alt="WhatsApp">
</a>

<script>
    AOS.init({once:true});
    /* Contador animado */
    document.querySelectorAll('.counter').forEach(el=>{
        const target=+el.getAttribute('data-target');
        const inc=target/100; let count=0;
        const update=()=>{
            if(count<target){count+=inc;el.innerText=Math.ceil(count);setTimeout(update,20);}
            else el.innerText=target;
        };
        update();
    });
</script>
</body>
</html>
