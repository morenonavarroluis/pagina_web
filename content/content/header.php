<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Level · Desarrollo Web y Software a Medida</title>
    <meta name="description" content="En New Level elevamos tu negocio con aplicaciones web y software a medida. Más de 4 años de experiencia en soluciones digitales de alto rendimiento.">
  
  <meta name="keywords" content="desarrollo web, software a medida, New Level, programador venezuela, tailwind css">
    <!-- Tailwind via CDN + animations (añadimos clases personalizadas suaves) -->
    <link href="content/style/tailwindcss.css" rel="stylesheet">
    <!-- AOS (Animate On Scroll) para animaciones al hacer scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Animaciones personalizadas y estilos extra */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.5); }
            70% { box-shadow: 0 0 20px 10px rgba(37, 99, 235, 0.2); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }
        .glow-on-hover:hover {
            animation: pulse-glow 1.5s infinite;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #0b1120 0%, #1a1f2f 100%);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.5);
        }
        /* para retrasos en animaciones AOS personalizados */
        [data-aos-delay] {
            transition-delay: attr(data-aos-delay ms);
        }
    </style>
</head>