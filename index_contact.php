<?php
require_once './Condatabase/database_shop.php';
session_start();


$registration_success = isset($_SESSION['registration_success']) ? $_SESSION['registration_success'] : false;
$email_exists = isset($_SESSION['email_exists']) ? $_SESSION['email_exists'] : false;

// เคลียร์ค่า session หลังจากแสดงผลแล้ว
unset($_SESSION['registration_success']);
unset($_SESSION['email_exists']);

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

$sql = "SELECT * FROM products";
$result2 = $conn->query($sql);




?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NK</title>

  <link rel="stylesheet" href="https://poseidon-code.github.io/supacons/dist/supacons.all.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />

  <!------AOS ANIMATION  -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!------ SWIPER JS ------->

  <!-- นำเข้า Swiper CSS -->
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

  <!-- นำเข้า Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>


  <!----------FONT ----------->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@100;200;300;400;500;600;700&family=Itim&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">


  <style>
    @import url('https://fonts.googleapis.com/css2?family=Itim&display=swap');

    .typing-animation {
      white-space: nowrap;
      overflow: hidden;
      border-right: 3px solid;
      font-family: 'Itim', cursive;
      animation: typing 5s steps(30, end) infinite, blink-caret 0.75s step-end infinite;
    }

    @keyframes typing {
      from {
        width: 0;
      }

      to {
        width: 100%;
      }
    }

    @keyframes blink-caret {

      from,
      to {
        border-color: transparent;
      }

      50% {
        border-color: #000;
      }
    }
  </style>

</head>

<body>
  <!-- Overlay -->
  <div id="overlay" class="fixed z-20 inset-0 bg-black bg-opacity-50 hidden"></div>

  <header class=" w-full h-auto z-10" style="transform: translateY(0px);">
         <nav id="topHead" class="top-head w-full h-[38px]" style="font-family: 'Itim', cursive; background-color: #FFA500;">
            <div class="top-head-con max-w-[1100px] h-[38px] mx-auto flex justify-between items-center px-4 text-white">
                <div class="text-name text-[10px] sm:text-[15px]">
                    <h6>NK Pets Shop</h6>
                </div>
                <div class="icon-user text-[10px] sm:text-[15px] flex items-center space-x-5">
          <a href="#" id="loginLink" class="text-white hover:underline">Login</a>
          <span class="text-gray-400">|</span>
          <a href="#" id="registerLink" class="text-white hover:underline">Register</a>
          <i class="fa-solid fa-user ml-[10px] text-white"></i>
        </div>
            </div>
        </nav>

      
        <nav class="bg-white border-b border-gray-200  w-full z-10">
            <div class="max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo Section -->
                    <div class="flex items-center" style="font-family: 'Itim', cursive;">
  <!-- โลโก้ -->
  <img src="image/Dog.jpg" alt="Dog Logo" class="h-8 w-8 mr-2">
  <!-- ข้อความ -->
  <a href="index.php" class="text-xl sm:text-2xl font-bold text-gray-900">NK Pets Shop</a>
</div>
                    
                    <!-- Menu Section -->
                    <div class="menu-sec hidden md:flex space-x-[40px] items-center" style="font-family: 'IBM Plex Sans Thai', sans-serif; font-weight: bold;">
                        <a href="index.php" class="text-gray-700  hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Home</a>
                        <a href="index_product.php" class="text-gray-700  hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Products</a>

                        <a href="index_contact.php" class="text-gray-700  hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Contact us</a>
                    </div>

                    <!-- Cart Icon Section -->
                    <div class="flex items-center space-x-4" style="font-family: 'Itim', cursive;">
                       
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
           
        </nav>
        <ul class="breadcrumb">
            <div class="conbred mx-auto max-w-[1080px]" style="font-family: 'IBM Plex Sans Thai', sans-serif;">
                <li class="font-semibold text-neutral-800 ml-[20px]"><a href="index.php">Home</a></li>
                <li class="font-semibold text-neutral-800"><a href="index_contact.php">Contact us</a></li>



            </div>
        </ul>
    </header>

  <!-- Login Form -->
  <div id="loginForm" style="font-family: 'Itim', cursive;" class="fixed font-semibold w-[270px] inset-y-0 left-0 sm:w-full h-full z-20 max-w-md bg-white p-6 transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto">
    <h2 class="text-xl font-semibold  mb-4 text-[#FFA500]">Wellcome</h2>
    <p>Login now</p>
    <?php if (isset($_SESSION['error_message'])): ?>
      <div role="alert" class="alert alert-error">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-6 w-6 shrink-0 stroke-current"
          fill="none"
          viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span><?php echo htmlspecialchars($_SESSION['error_message']); ?></span>
      </div>
      <?php unset($_SESSION['error_message']); // ลบข้อความ error หลังแสดง 
      ?>
    <?php else: ?>

    <?php endif; ?>



    <br>
    <form action="./Loginregis/login.php" method="post">
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Email</label>
        <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your email">
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your password">
      </div>
      <button type="submit" class="w-full bg-[#FFA500] text-white py-2 rounded-lg hover:bg-neutral-900">Login</button>
    </form>
  </div>

  <!-- Register Form -->
  <div id="registerForm" style="font-family: 'Itim', cursive;" class="fixed font-semibold  w-[270px] inset-y-0 left-0 sm:w-full z-20 max-w-md bg-white p-6 transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto">
    <h2 class="text-xl font-semibold  mb-4 text-[#FFA500]">Wellcome</h2>
    <p>Register now</p>
    <?php if ($registration_success): ?>
      <div class="alert alert-success mt-3">
        สมัครสมาชิกสำเร็จ
      </div>
    <?php endif; ?>

    <?php if ($email_exists): ?>
      <div role="alert" class="alert alert-warning">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-6 w-6 shrink-0 stroke-current"
          fill="none"
          viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span>คุณมีบัญชีนี้เเล้ว !</span>
      </div>
    <?php endif; ?>
    <br>
    <form action="./Loginregis/register.php" method="post">
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Username</label>
        <input type="text" name="firstname" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your username">
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Email</label>
        <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your email">
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your password">
      </div>
      <div class="mb-4 hidden">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Role</label>
        <input type="text" name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your role (optional)" value="user">
      </div>
      <button type="submit" class="w-full bg-[#FFA500] text-white py-2 rounded-lg hover:bg-neutral-900">Register</button>
    </form>

  </div>



  <div class="contact-page w-full h-auto">
        <div class="container max-w-[1140px] h-full my-12 mx-auto px-2 md:px-4">

            <div class="map w-full rounded-sm overflow-hidden">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d475.2799922555996!2d100.11092068412724!3d17.638791432378433!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30df3100288c03f3%3A0x1b135784a7986f83!2sNK%20Pets%20Shop!5e0!3m2!1sth!2sth!4v1734099582740!5m2!1sth!2sth" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <section class="mt-10 shadow-lg p-10">

            <div class="flex justify-center ">
    <div class="text-center px-8">
        <h2 class="mb-7 text-3xl font-bold">
            Contact us
        </h2>
    </div>
</div>


<div class="flex justify-center ml-2 sm:ml-10 lg:ml-20">



                    <div class="w-full shrink-0 grow-0 basis-auto lg:w-7/12">
                        <div class="flex flex-wrap">
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-teal-400-100 p-4 text-[#0D92F4]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
  <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
</svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold">
                                             Facebook
                                        </p>
                                        <p class="text-neutral-500 ">
                                             NK Pets Shop 
                                        </p>
                                    </div>
                                </div>
                            </div>



                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-teal-400-100 p-4 text-[#0D92F4]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-line" viewBox="0 0 16 16">
  <path d="M8 0c4.411 0 8 2.912 8 6.492 0 1.433-.555 2.723-1.715 3.994-1.678 1.932-5.431 4.285-6.285 4.645-.83.35-.734-.197-.696-.413l.003-.018.114-.685c.027-.204.055-.521-.026-.723-.09-.223-.444-.339-.704-.395C2.846 12.39 0 9.701 0 6.492 0 2.912 3.59 0 8 0M5.022 7.686H3.497V4.918a.156.156 0 0 0-.155-.156H2.78a.156.156 0 0 0-.156.156v3.486c0 .041.017.08.044.107v.001l.002.002.002.002a.15.15 0 0 0 .108.043h2.242c.086 0 .155-.07.155-.156v-.56a.156.156 0 0 0-.155-.157m.791-2.924a.156.156 0 0 0-.156.156v3.486c0 .086.07.155.156.155h.562c.086 0 .155-.07.155-.155V4.918a.156.156 0 0 0-.155-.156zm3.863 0a.156.156 0 0 0-.156.156v2.07L7.923 4.832l-.013-.015v-.001l-.01-.01-.003-.003-.011-.009h-.001L7.88 4.79l-.003-.002-.005-.003-.008-.005h-.002l-.003-.002-.01-.004-.004-.002-.01-.003h-.002l-.003-.001-.009-.002h-.006l-.003-.001h-.004l-.002-.001h-.574a.156.156 0 0 0-.156.155v3.486c0 .086.07.155.156.155h.56c.087 0 .157-.07.157-.155v-2.07l1.6 2.16a.2.2 0 0 0 .039.038l.001.001.01.006.004.002.008.004.007.003.005.002.01.003h.003a.2.2 0 0 0 .04.006h.56c.087 0 .157-.07.157-.155V4.918a.156.156 0 0 0-.156-.156zm3.815.717v-.56a.156.156 0 0 0-.155-.157h-2.242a.16.16 0 0 0-.108.044h-.001l-.001.002-.002.003a.16.16 0 0 0-.044.107v3.486c0 .041.017.08.044.107l.002.003.002.002a.16.16 0 0 0 .108.043h2.242c.086 0 .155-.07.155-.156v-.56a.156.156 0 0 0-.155-.157H11.81v-.589h1.525c.086 0 .155-.07.155-.156v-.56a.156.156 0 0 0-.155-.157H11.81v-.589h1.525c.086 0 .155-.07.155-.156Z"/>
</svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold">
                                            Line
                                        </p>
                                        <p class="text-neutral-500 ">
                                        095 174 9909
                                        </p>
                                      
                                    </div>
                                </div>
                                
                            </div>
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-teal-400-100 p-4 text-[#0D92F4]">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="h-6 w-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.25 9.75v-4.5m0 4.5h4.5m-4.5 0l6-6m-3 18c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 014.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 00-.38 1.21 12.035 12.035 0 007.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 011.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 01-2.25 2.25h-2.25z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold">
                                            Call us
                                        </p>
                                        <p class="text-neutral-500 ">
                                        095 174 9909
                                        </p>
                                    </div>
                                </div>
                            </div>


                           
                        </div>
                    </div>

                </div>
            </section>
        </div>


    </div>




  <footer class="bg-[#F3F2EE]" style="font-family: 'Itim', cursive;">
    <div class="px-4 pt-1 mx-auto sm:max-w-xl md:max-w-full lg:max-w-screen-xl md:px-24 lg:px-8">
     
      <div class="flex flex-col-reverse justify-between pt-5 pb-10 border-t lg:flex-row">
        <p class="text-sm text-gray-600">
          © Copyright 2024 Natthawut Meeda.
        </p>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script>
    const loginLink = document.getElementById('loginLink');
    const registerLink = document.getElementById('registerLink');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const overlay = document.getElementById('overlay');

    function closeForms() {
      loginForm.classList.add('-translate-x-full');
      registerForm.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    }

    loginLink.addEventListener('click', function(event) {
      event.preventDefault();
      loginForm.classList.remove('-translate-x-full');
      registerForm.classList.add('-translate-x-full');
      overlay.classList.remove('hidden');
    });

    registerLink.addEventListener('click', function(event) {
      event.preventDefault();
      registerForm.classList.remove('-translate-x-full');
      loginForm.classList.add('-translate-x-full');
      overlay.classList.remove('hidden');
    });

    overlay.addEventListener('click', closeForms);
  </script>

  <script>
    const topHead = document.getElementById('topHead');

    // เพิ่ม event listener สำหรับ scroll
    window.addEventListener('scroll', function() {
      // ตำแหน่งที่ต้องการให้ nav หายไป
      const scrollPosition = 200; // ตัวอย่างเช่น ต้องการให้หายไปเมื่อ scroll ลงมา 200px

      // ตรวจสอบ scroll position
      if (window.scrollY > scrollPosition) {
        // เปลี่ยน CSS property ของ nav เป็น none เพื่อให้หายไป
        topHead.style.display = 'none';
      } else {
        // เปลี่ยน CSS property ของ nav เป็น block เพื่อให้แสดงอีกครั้ง
        topHead.style.display = 'block';
      }
    });
  </script>

  <script>
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 4, // จำนวนไอเท็มที่แสดงในแนวนอน
      spaceBetween: 10, // ช่องว่างระหว่างไอเท็ม
      navigation: {
        nextEl: ".rightclick",
        prevEl: ".leftclick",
      },
      loop: true, // เลื่อนไปเรื่อยๆ ไม่มีสิ้นสุด
      breakpoints: {

        375: {
          slidesPerView: 1,
          spaceBetween: 10
        },
        640: {
          slidesPerView: 2,
          spaceBetween: 10
        },
        // เมื่อหน้าจอมีความกว้างตั้งแต่ 1024px ขึ้นไป (แท็บเล็ตและเดสก์ท็อป)
        1024: {
          slidesPerView: 4,
          spaceBetween: 20
        }
      }
    });
  </script>


</body>

</html>