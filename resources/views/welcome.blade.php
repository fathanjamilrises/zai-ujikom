<!doctype html>
<html lang="en">
<head>
     <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>WEB SMKN 4 TASIKMALAYA</title>
</head>
<body class="dark:bg-gray-900 dark:text-white">

    




 <x-navbar></x-navbar>  

<!-- HERO -->
<section class="bg-[url('https://web-sekolah-tawny.vercel.app/_nuxt/brsma.C4Xe_xko.jpg')] bg-cover bg-center">
  <div class="h-screen flex items-center justify-center text-center text-white bg-black/40">
    <div class="w-3/4 md:w-2/4">
      <h3 class="text-5xl font-bold mb-5">SMKN 4 TASIKMALAYA</h3>
      <h3 class="text-3xl font-bold mb-5">"BISA HEBAT"</h3>
      <p class="mb-5">CAKAP BERIMTAK (cerdas, aktif, kompetitif, adaptif, produktif berlandaskan iman dan takwa)</p>
      <a href="berita.html" class="bg-blue-500 text-white py-2 px-5 rounded-xl hover:bg-blue-800">News</a>
    </div>
  </div>
</section>


<section id="Statistik" class="py-20 bg-white">
  <h3 class="text-5xl font-bold text-center mb-5">Statistik Data</h3>
  <p class="text-gray-500 mb-5 text-center"> Data Statistik SMKN 4 Tasikmalaya</p>
  <div class="grid grid-cols-2 md:grid-cols-4 w-11/12 md:container mx-auto gap-6">
    
    <!-- portofolio 1-->
    <div class="shadow-xl flex flex-col items-center justify-center text-center p-6 
                transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white rounded-2xl">
      <a href="">
        <h4 class="font-bold text-5xl">1560</h4>
        <div class="py-3 px-5">
          <h4 class="font-bold">Peserta Didik</h4>
        </div>
      </a>
    </div>

    <!-- portofolio 2-->
    <div class="shadow-xl flex flex-col items-center justify-center text-center p-6 
                transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white rounded-2xl">
      <a href="">
        <h4 class="font-bold text-5xl">100</h4>
        <div class="py-3 px-5">
          <h4 class="font-bold">Guru</h4>
        </div>
      </a>
    </div>

    <!-- portofolio 3-->
    <div class="shadow-xl flex flex-col items-center justify-center text-center p-6 
                transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white rounded-2xl">
      <a href="">
        <h4 class="font-bold text-5xl">45</h4>
        <div class="py-3 px-5">
          <h4 class="font-bold">Rombel</h4>
        </div>
      </a>
    </div>

    <!-- portofolio 4-->
    <div class="shadow-xl flex flex-col items-center justify-center text-center p-6 
                transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white rounded-2xl">
      <a href="">
        <h4 class="font-bold text-5xl">5</h4>
        <div class="py-3 px-5">
          <h4 class="font-bold">Jurusan</h4>
        </div>
      </a>
    </div>

  </div>
</section>






<div id="custom-controls-gallery" class="relative w-full" data-carousel="slide">
    <!-- Carousel wrapper -->
    <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
         <!-- Item 1 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS7-t3ck8HK65Y4oICwb1u6Sp917dpORAIa2w&s" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </div>
        <!-- Item 2 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
            <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-2.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </div>
        <!-- Item 3 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </div>
        <!-- Item 4 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-4.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </div>
        <!-- Item 5 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-5.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </div>
    </div>
    <div class="flex justify-center items-center pt-4">
        <button type="button" class="flex justify-center items-center me-4 h-full cursor-pointer group focus:outline-none" data-carousel-prev>
            <span class="text-gray-400 hover:text-gray-900 dark:hover:text-white group-focus:text-gray-900 dark:group-focus:text-white">
                <svg class="rtl:rotate-180 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button" class="flex justify-center items-center h-full cursor-pointer group focus:outline-none" data-carousel-next>
            <span class="text-gray-400 hover:text-gray-900 dark:hover:text-white group-focus:text-gray-900 dark:group-focus:text-white">
                <svg class="rtl:rotate-180 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div>
</div>



<section id="services" class="bg-gray-200 py-20">
  <div class="w-11/12 md:container mx-auto my-auto">
    <h3 class="text-5xl font-bold text-center mb-5">SAMBUTAN</h3>
    <p class="text-gray-500 text-center mb-5">
      sambutan dari kepala sekolah smk negeri 4 tasikmalaya
    </p>
    <div class="flex grid-cols-1 md:grid-cols-2 gap-8">
      <!-- service 1 -->
      <div class="bg-white rounded-xl p-8 flex flex-col md:flex-row items-start space-y-5 md:space-y-0 md:space-x-5">
        <!-- FOTO -->
        <div class="w-full md:w-auto">
          <img
            class="rounded-xl mx-auto md:mx-0"
            width="500"
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwXtIfItcyFoOkhVafsTe47EcbF8rO91GETw&s"
            alt="Profil Kepala Sekolah"
          />
        </div>
        <!-- TEKS DAN LINK -->
        <div class="flex flex-col justify-between h-full">
          <div>
            <h4 class="text-2xl font-bold mb-5">PROFIL SMKN4 TSM</h4>
            <p class="text-gray-500 mb-5">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?
              Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?
            </p>
          </div>
          <!-- LINK DIBUAT DI PALING BAWAH -->
          <div class="mt-3 ms-auto">
            <a href="profil_smkn4.html" class="text-blue-600 hover:text-gray-500">
              Profil Kepala Sekolah
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>




 <section id="services" class="bg-gray-200 py-20">
      <div class="w-11/12 md:container mx-auto">
        <h3 class="text-5xl font-bold text-center mb-5">Profil V4TAS</h3>
        <p class="text-gray-500 text-center mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi, odit.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- service 1-->
          <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU" />
            <div>
              <h4 class="text-2xl font-bold mb-5">PROFIL SMKN4 TSM</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="profil_smkn4.html" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>

          <!-- service 2-->
          <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://purbaqueen.github.io/pis/assets/img/logo/pplg.png" />
            <div>
              <h4 class="text-2xl font-bold mb-5">PPLG</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="profil_pplg.html" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>

          <!-- service 3-->
          <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://purbaqueen.github.io/pis/assets/img/logo/tkjt.png " />
            <div>
              <h4 class="text-2xl font-bold mb-5">TJKT</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>
          <!-- service 34-->
           <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://purbaqueen.github.io/pis/assets/img/logo/tbsm.png" />
            <div>
              <h4 class="text-2xl font-bold mb-5">TBSM</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>
           <!-- service 5-->
          <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtB_77JQho7BgVkJuwDw1vg65uCZ7qxfZLJg&s" />
            <div>
              <h4 class="text-2xl font-bold mb-5">DKV</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>
          <!-- service 6-->
          <div class="flex space-x-5 py-8 px-8 bg-white rounded-xl items-start">
            <img width="100px" class="items-center" src="https://purbaqueen.github.io/pis/assets/img/logo/toi.png" />
            <div>
              <h4 class="text-2xl font-bold mb-5">TOI</h4>
              <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
              <a href="" class="hover:text-gray-500">Klik Disini</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    

<!-- FOOTER -->
<footer id="contact" class="bg-blue-500 dark:bg-gray-900">
  <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
    <div class="grid md:grid-cols-2 gap-8">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.213116362029!2d108.25189907500041!3d-7.329945292678408!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1759367920742!5m2!1sid!2sid" 
              width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
        <div>
          <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Resources</h2>
          <ul class="text-gray-500 dark:text-gray-400 font-medium">
            <li class="mb-4"><a href="#" class="hover:underline">Flowbite</a></li>
            <li><a href="#" class="hover:underline">Tailwind CSS</a></li>
          </ul>
        </div>
        <div>
          <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Follow Us</h2>
          <ul class="text-gray-500 dark:text-gray-400 font-medium">
            <li class="mb-4"><a href="#" class="hover:underline">Github</a></li>
            <li><a href="#" class="hover:underline">Discord</a></li>
          </ul>
        </div>
        <div>
          <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Legal</h2>
          <ul class="text-gray-500 dark:text-gray-400 font-medium">
            <li class="mb-4"><a href="#" class="hover:underline">Privacy Policy</a></li>
            <li><a href="#" class="hover:underline">Terms & Conditions</a></li>
          </ul>
        </div>
      </div>
    </div>

    <hr class="my-6 border-gray-200 dark:border-gray-700" />

    <div class="flex flex-wrap items-center justify-between">
      <span class="text-sm text-gray-500 dark:text-gray-400">
        © 2023 SMKN 4 TASIKMALAYA. All Rights Reserved.
      </span>
      <div class="flex space-x-5 text-gray-500 dark:text-gray-400">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
        <a href="#"><i class="fab fa-github"></i></a>
      </div>
    </div>
  </div>
</footer>

<!-- Back To Top Button -->
<button id="backToTop" class="hidden fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full shadow-lg">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<script>
// Dark Mode
const darkToggle = document.getElementById('darkToggle');
darkToggle.addEventListener('click', () => {
  document.documentElement.classList.toggle('dark');
});

// Back to Top
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', () => {
  if (window.scrollY > 300) backToTop.classList.remove('hidden');
  else backToTop.classList.add('hidden');
});
backToTop.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>

</body>
</html>
