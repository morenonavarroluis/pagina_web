<?php include "content/header.php" ?>
<body class="bg-gray-950 text-gray-200 font-s antialiased">

    <!-- NAVBAR / HEADER con efecto blur y sticky -->
      
      <?php include "content/navbar.php" ?>
       
      <?php include "content/content.php" ?>
    
      <?php include "content/footer.php" ?>

    <!-- Scripts AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });
    </script>
    <!-- Pequeño script para navbar backdrop (ya está) -->
</body>
</html>