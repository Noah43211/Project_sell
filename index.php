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
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@100;200;300;400;500;600;700&family=Itim&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;700&display=swap" rel="stylesheet">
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
      from { width: 0; }
      to { width: 100%; }
    }
    @keyframes blink-caret {
      from, to { border-color: transparent; }
      50% { border-color: #000; }
    }
  </style>
</head>

<body>
  <!-- Overlay -->
  <div id="overlay" class="fixed z-20 inset-0 bg-black bg-opacity-50 hidden"></div>

  <header class="fixed w-full h-auto z-10" style="transform: translateY(-100px);">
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
          <div class="flex items-center" style="font-family: 'Itim', cursive;">
            <img src="image/Dog.jpg" alt="Dog Logo" class="h-8 w-8 mr-2">
            <a href="index.php" class="text-xl sm:text-2xl font-bold text-gray-900">NK Pets Shop</a>
          </div>
          <div class="menu-sec hidden md:flex space-x-[40px] items-center" style="font-family: 'Itim', cursive; font-weight: bold;">
            <a href="index.php" class="text-gray-700 hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Home</a>
            <a href="index_product.php" class="text-gray-700 hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Products</a>
            <a href="index_contact.php" class="text-gray-700 hover:text-[#FFF] hover:bg-[#FFA500] h-full w-[100px] flex items-center justify-center">Contact us</a>
          </div>
          <div class="flex items-center space-x-4" style="font-family: 'Itim', cursive;">
            <div class="relative group">
              <button id="services-btn" class="text-gray-700 hover:text-[#0D92F4] focus:outline-none"></button>
              <button class="md:hidden focus:outline-none text-gray-700 hover:text-[#E85C0D]" id="navbar-toggle">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <!-- Login Form -->
  <div id="loginForm" style="font-family: 'Itim', cursive;" class="fixed font-semibold w-[270px] inset-y-0 left-0 sm:w-full h-full z-20 max-w-md bg-white p-6 transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto">
    <h2 class="text-xl font-semibold  mb-4 text-[#FFA500]">Wellcome</h2>
    <p>Login now</p>
    <?php if (isset($_SESSION['error_message'])): ?>
      <div role="alert" class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span><?php echo htmlspecialchars($_SESSION['error_message']); ?></span>
      </div>
      <?php unset($_SESSION['error_message']); ?>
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
    <?php if ($email_exists): ?>
      <div role="alert" class="alert alert-warning">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span>คุณมีบัญชีนี้เเล้ว !</span>
      </div>
    <?php endif; ?>

    <form id="registerFormHtml" action="./Loginregis/register.php" method="post" onsubmit="return validateRegisterForm()">
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Username</label>
        <input type="text" name="firstname" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your username" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Email</label>
        <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your email" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Phone Number</label>
        <input type="text" name="phoneNumber" id="phoneNumber" maxlength="10" pattern="\d{10}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="กรอกเบอร์โทรศัพท์ 10 หลัก" required>
        <span id="phoneError" class="text-red-500 text-sm"></span>
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Address</label>
        <textarea name="address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your address" required></textarea>
      </div>
      <div class="mb-4">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your password" required>
      </div>
      <div class="mb-4 hidden">
        <label class="block text-gray-600 text-sm font-semibold mb-2">Role</label>
        <input type="text" name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your role (optional)" value="user">
      </div>
      <button type="submit" class="w-full bg-[#FFA500] text-white py-2 rounded-lg hover:bg-neutral-900">Register</button>
    </form>
  </div>

  <!-- SweetAlert2 -->
  <?php if ($registration_success): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'สมัครสมาชิกสำเร็จ',
        text: 'คุณสามารถเข้าสู่ระบบได้แล้ว!',
        confirmButtonText: 'ตกลง'
      });
    </script>
  <?php endif; ?>

  <section class="bg-white py-12 w-full h-[500px] mt-[100px]" style="background-image: url('image/NK_Pets_Shop3.jpg'); background-size: cover; background-position: center;">
    <div class="banner-con max-w-[1140px] mx-auto px-6 lg:flex lg:items-center lg:justify-between">
      <div class="lg:w-1/2 lg:pr-12" data-aos="fade-up" data-aos-duration="500">
        <h2 class="text-5xl font-bold text-gray-800 max-w-[300px] typing-animation bounce-text">
          <span style="color:rgb(13, 244, 167);"> NK </span>
          <span style="color: #0D92F4;">Pets</span>
          <span style="color:rgb(244, 13, 186);">Shop.</span>
        </h2>
        <style>
          @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0);}
            40% {transform: translateY(-20px);}
            60% {transform: translateY(-15px);}
          }
          .bounce-text { display: inline-block; animation: bounce 2s infinite;}
        </style>
        <p class="text-4xl font-bold" style="font-family: 'Prompt', sans-serif; font-weight: bold; color:rgb(83, 115, 160); font-size: 24px;">
          <span style="color:rgb(0, 0, 0);"> "อาหารสัตว์ที่มีคุณค่าสารอาหารครบถ้วนเพื่อสัตว์เลี้ยงที่คุณรัก" </span>
        </p>
      </div>
      <div class="lg:w-1/2 mt-6 lg:mt-0" data-aos="fade-up" data-aos-duration="800" style="background-color: transparent;">
        <img src="image/sad.jpg" alt="Banner Image" class="rounded-lg shadow-lg w-full">
      </div>
    </div>
  </section>

  <div class="w-full h-auto bg-[#FFF] mt-[110px]">
    <section class="max-w-[1140px] h-auto category_list mx-auto px-5" style="font-family: 'Itim', system-ui;">
      <div class="headtextcate w-full h-[30px] flex items-center justify-between">
        <h1 class="text-black text-[30px] font-extrabold"><span class="text-[#FFA500]">Hot </span>sale <i class="fa-solid fa-grid-2-plus text-sm text-[#FFA500]"></i></h1>
        <div class="h-auto w-[50px] flex items-center justify-between">
          <div class="leftclick cursor-pointer w-[25px] text-white bg-[#FFA500] flex items-center justify-center px-[10px] py-[5px]"><i class="fa-solid fa-chevron-left"></i></div>
          <div class="rightclick cursor-pointer w-[25px] text-white bg-[#FFA500] flex items-center justify-center ml-[10px] px-[10px] py-[5px]"><i class="fa-solid fa-chevron-right"></i></div>
        </div>
      </div>
      <div class="swiper mySwiper w-full h-auto mt-[30px]">
        <div class="swiper-wrapper py-5">
          <?php while ($row = $result2->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="swiper-slide item__product relative m-4 flex w-full max-w-xs flex-col overflow-hidden rounded-lg border border-gray-100 bg-white shadow-md" data-aos="fade-up" data-aos-duration="1000">
              <a class="relative mx-3 mt-3 flex h-60 overflow-hidden rounded-xl" href="#">
                <img class="object-cover" src="<?= htmlspecialchars($row['image']); ?>" alt="product image" />
              </a>
              <div class="mt-4 px-5 pb-5">
                <a href="#">
                  <h5 class="text-md tracking-tight text-slate-900 font-semibold" style="font-family: 'IBM Plex Sans Thai', sans-serif;">
                    <?php
                    $name = $row["name"];
                    $max_length = 40;
                    if (strlen($name) > $max_length) {
                      $name = substr($name, 0, $max_length) . '...';
                    }
                    echo htmlspecialchars($name);
                    ?>
                  </h5>
                </a>
                <span style="font-family: 'IBM Plex Sans Thai', sans-serif;">
                  <?php
                  $description = $row["description"];
                  $max_length = 40;
                  if (strlen($description) > $max_length) {
                    $description = substr($description, 0, $max_length) . '...';
                  }
                  echo htmlspecialchars($description);
                  ?>
                </span>
                <div class="mt-2 mb-5 flex items-center justify-between" style="font-family: 'Itim', cursive;">
                  <p class="flex justify-between w-full h-auto items-center">
                    <span class="text-lg text-slate-900"><i class="fa-regular fa-baht-sign"></i> <?= number_format($row['price'], 2); ?></span>
                    <span class="text-[13px]">เหลือ <?= htmlspecialchars($row['stock']); ?> ชิ้น</span>
                  </p>
                </div>
              </div>
              <div class="bannerhotsale bg-[#FFA500] w-6 h-9 flex items-center justify-center" style="clip-path: polygon(0% 0%, 100% 0, 100% 100%, 50% 78%, 0 100%); position: absolute ; right: 0;">
                <i class="fa-regular fa-fire text-white"></i>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
  </div>

  <section class="auction-today w-full my-[100px]">
    <div class="head-auc max-w-[1140px] h-[50px] mx-auto mb-[70px] px-6" style="font-family: 'IBM Plex Sans Thai', sans-serif;" data-aos="fade-up" data-aos-duration="1000">
      <h1 class="text-[30px]" style="font-family: 'Itim', cursive; font-weight:bold ;"><span class="text-[#FFA500]">รายการ</span> สินค้า</h1>
      <p class="max-w-[550px]">"เติมเต็มพลังให้กับเพื่อนรักของคุณด้วยอาหารสัตว์ที่คัดสรรมาอย่างดี สูตรพิเศษเพื่อสุขภาพและความสุขของสัตว์เลี้ยงทุกตัว!"</p>
    </div>
    <div class="auc-con max-w-[1140px] px-6 mx-auto mt-[100px] grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 justify-items-center">
      <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
        <div class=" item__product relative m-4 flex w-full max-w-xs flex-col overflow-hidden rounded-lg border border-gray-100 bg-white shadow-md" data-aos="fade-up" data-aos-duration="1000">
          <a class="relative mx-3 mt-3 flex h-60 overflow-hidden rounded-xl" href="#">
            <img class="object-cover" src="<?= htmlspecialchars($row['image']); ?>" alt="product image" />
          </a>
          <div class="mt-4 px-5 pb-5">
            <a href="#">
              <h5 class="text-md tracking-tight text-slate-900 font-semibold hover:text-[#0D92F4]" style="font-family: 'IBM Plex Sans Thai', sans-serif;">
                <?php
                $name = $row["name"];
                $max_length = 20;
                if (strlen($name) > $max_length) {
                  $name = substr($name, 0, $max_length) . '...';
                }
                echo htmlspecialchars($name);
                ?>
              </h5>
            </a>
            <span style="font-family: 'IBM Plex Sans Thai', sans-serif;">
              <?php
              $description = $row["description"];
              $max_length = 40;
              if (strlen($description) > $max_length) {
                $description = substr($description, 0, $max_length) . '...';
              }
              echo htmlspecialchars($description);
              ?>
            </span>
            <div class="mt-2 mb-5 flex items-center justify-between" style="font-family: 'Itim', cursive;">
              <p class="flex justify-between w-full h-auto items-center">
                <span class="text-lg text-slate-900"><i class="fa-regular fa-baht-sign"></i> <?= number_format($row['price'], 2); ?></span>
                <span class="text-[13px]">เหลือ <?= htmlspecialchars($row['stock']); ?> ชิ้น</span>
              </p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="join grid grid-cols-2 max-w-[140px] mx-auto mt-[100px]" style="font-family: 'Itim', cursive;">
      <button class="join-item bg-neutral-900 btn btn-outline text-white text-[10px] hover:bg-[#E85C0D]"><i class="fa-solid fa-chevron-left"></i>Prev</button>
      <button class="join-item bg-neutral-900 btn btn-outline text-white text-[10px] hover:bg-[#E85C0D]">Next <i class="fa-solid fa-chevron-right"></i></button>
    </div>
  </section>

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
    // Validate Phone Number
    function validateRegisterForm() {
      const phoneInput = document.getElementById('phoneNumber');
      const phoneValue = phoneInput.value.trim();
      const phoneError = document.getElementById('phoneError');
      if (!/^\d{10}$/.test(phoneValue)) {
        phoneError.textContent = "กรุณากรอกเบอร์โทรศัพท์ 10 หลัก (ตัวเลขเท่านั้น)";
        phoneInput.focus();
        return false;
      } else {
        phoneError.textContent = "";
      }
      return true;
    }
  </script>
  <script>
    const topHead = document.getElementById('topHead');
    window.addEventListener('scroll', function() {
      const scrollPosition = 200;
      if (window.scrollY > scrollPosition) {
        topHead.style.display = 'none';
      } else {
        topHead.style.display = 'block';
      }
    });
  </script>
  <script>
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 4,
      spaceBetween: 10,
      navigation: {
        nextEl: ".rightclick",
        prevEl: ".leftclick",
      },
      loop: true,
      breakpoints: {
        375: { slidesPerView: 1, spaceBetween: 10 },
        640: { slidesPerView: 2, spaceBetween: 10 },
        1024: { slidesPerView: 4, spaceBetween: 20 }
      }
    });
  </script>
</body>
</html>
