{{-- File: resources/views/home.blade.php --}}

<x-layout>

    <!-- Hero Section -->
    <section id="home" class="bg-gradient-to-r from-blue-900 to-blue-700 text-white py-20 md:py-32">
        <div class="container mx-auto px-20">
            <div class="text-center animate-fade-in">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Butuh Layanan Desain Lengkap <br> untuk Bisnis Anda ?</h1>
                <p class="text-xl mb-10 max-w-3xl mx-auto">Berbagai layanan desain mulai dari Logo, Desain cetak, Desain Kemasan, Feed Instagram Hingga Desain Motion Video Semua kebutuhan desain bisnismu dalam satu tempat.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a 
                        href="https://wa.me/6287761474260?text=Halo%2C%20saya%20tertarik%20dengan%20layanan%20desain%20di%20Skillizu.ID%2E%20Bisakah%20saya%20bertanya%20lebih%20lanjut%3F" 
                        target="_blank" 
                        class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    <a href="#portfolio" class="cta-button inline-flex items-center border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-900">
                        Lihat Portfolio
                    </a>
                </div>
                <div class="flex justify-center mt-12"> 
                    <img 
                        src="{{ asset('images/il1.png') }}" 
                        alt="Creative Design Mockup" 
                        class="w-full max-w-xs md:max-w-sm lg:max-w-md"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="container mx-auto px-20">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2 animate-slide-left">
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-6">Mengapa Desain Disini ?</h2>
                    <p class="text-gray-700 mb-4">Kami bantu Anda tampil lebih kece lewat desain yang cocok dengan karakter usaha Anda. 
                        Kami <b>Menjamin kepuasan</b> Anda dengan beberapa keunggulan :
                    </p>
                    <p class="text-gray-700 mb-4">
                        <b>Gratis revisi</b> sampai Anda benar-benar puas tanpa biaya tambahan. <br>
                        Harga sahabat UMKM yang pas di kantong, terutama bagi yang baru merintis. Dikerjakan oleh <b>desainer profesional</b> untuk menjamin <b>desain otentik</b>.
                    </p>
                    <p class="text-gray-700 mb-4">
                        <b>Respon cepat</b> dan friendly—ngobrol santai, kerja sigap, gak kaku, dan gak ribet. Terakhir, Anda pasti dapat file asli mentah yang siap pakai.
                        <br> Dan tentunya <b>Konsultasi Gratis!</b>
                    </p>
                </div>
                <div class="md:w-1/2 animate-slide-right">
                    <img src="{{ asset('images/il2.png') }}" alt="About Us" >
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20">
        <div class="container mx-auto px-20">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">Butuh Desain Branding atau Desain Promosi ?</h2>
                <p class="text-gray-700 max-w-2xl mx-auto">Butuh desain Brosur, Poster, Banner, atau Katalog Lainnya? Tenang, semua bisa! Kami siap bantu bikin desain yang standout dan siap bersaing di era digital.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-pen-nib"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Desain Logo</h3>
                    <p class="text-gray-700 mb-8">Bangun identitas merek yang kuat melalui desain logo unik yang menggambarkan nilai dan visi bisnis Anda.</p>
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div>
                
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Desain Kemasan</h3>
                    <p class="text-gray-700 mb-8">Desain kemasan yang kece dan menarik perhatian. Bikin produk kamu tampil beda, lebih profesional, dan gampang diingat!</p>
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div>
                
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Thumbnail Livestreaming</h3>
                    <p class="text-gray-700 mb-8">Tingkatkan daya tarik live kamu lewat desain thumbnail yang standout dan penuh karakter.</p>
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div> 
                
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Desain Sosial Media</h3>
                    <p class="text-gray-700 mb-8">Biar feed Instagram kamu nggak gitu-gitu aja! Desainnya cakep, warnanya seru, dan pastinya bikin orang pengen follow.</p>
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div>
                
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-print"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Print Desain</h3>
                    <p class="text-gray-700 mb-8">Buat materi cetak yang keren dan berkelas, dari brosur sampai kartu nama, semuanya siap bikin brand kamu berkelas.</p>
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div>
                
                <div class="service-card bg-white p-8 rounded-lg shadow-md animate-fade-in">
                    <div class="text-blue-900 text-4xl mb-4">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-blue-900 mb-3">Desain Banner</h3>
                    <p class="text-gray-700 mb-8">Desain banner yang eye-catching dan Gampang dibaca. Cocok buat promo, event, atau branding.</p>
                    
                    <div class="text-center">
                        <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-20 bg-gray-50">
        <div class="container mx-auto px-20">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">Portfolio</h2>
                <p class="text-gray-700 max-w-2xl mx-auto">Jelajahi karya desain terbaru kami dan lihat bagaimana kami membantu brand berkembang dengan sentuhan yang lebih kece.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/bip.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <div class="text-white text-center">
                                <h3 class="text-xl font-semibold mb-2">Brand Identity Project</h3>
                                <p class="mb-4">Bikin tampilan baru biar startup makin ada karakter.</p>
                                <a href="{{ url('/portfolio-detail-identity') }}" class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                    Lihat Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/pd.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <h3 class="text-xl font-semibold mb-2">Desain Kemasan</h3>
                            <p class="mb-4">Bikin desain kemasan unik dan otentik.</p>
                            <button class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                Lihat Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/td1.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <h3 class="text-xl font-semibold mb-2">Desain Thumbnail</h3>
                            <p class="mb-4">Bikin Thumbnail makin asik langsung klik.</p>
                            <button class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                Lihat Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/dv.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <h3 class="text-xl font-semibold mb-2">Desain Vector</h3>
                            <p class="mb-4">Lucu, unik, gemash bisa dibuat disini</p>
                            <button class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                Lihat Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/fdi.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <h3 class="text-xl font-semibold mb-2">Desain Feed Instagram</h3>
                            <p class="mb-4">Rapi dan menarik dengan taste desain modern</p>
                            <a href="{{ url('/portfolio-detail-feed') }}" class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                Lihat Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-item rounded-lg overflow-hidden shadow-md animate-fade-in">
                    <img src="{{ asset('images/idcard.jpg') }}" alt="Portfolio Item" class="w-full h-64 object-cover">
                    <div class="portfolio-overlay">
                        <div class="text-white text-center">
                            <h3 class="text-xl font-semibold mb-2">Print Desain</h3>
                            <p class="mb-4">Sesuai dengan apa yang dilihat.</p>
                            <a href="{{ url('/portfolio-detail-banner') }}" class="bg-white text-blue-900 px-4 py-2 rounded hover:bg-blue-50 transition">
                                Lihat Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20">
        <div class="container mx-auto px-20">
            <div class="text-center mb-12 animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">Apa kata mereka ?</h2>
                <p class="text-gray-700 max-w-2xl mx-auto">Ini Testimoni dari klien kami. Berikut testimoni klien tentang pengalaman bekerja sama dengan skillizu.</p>
            </div>
            
            <div class="testimonial-container max-w-4xl mx-auto">
                <div class="testimonial-slider">
                    <div class="min-w-full px-4">
                        <div class="testimonial-card bg-white p-8 rounded-lg shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://picsum.photos/seed/person1/100/100.jpg" alt="Client" class="w-16 h-16 rounded-full mr-4">
                                <div>
                                    <h4 class="font-semibold text-blue-900">Asep Stecu</h4>
                                    <p class="text-gray-600">Co-Founder, ProjectNext.</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                            </div>
                            <p class="text-gray-700 italic">"Kerja sama mereka tuh nggak ribet, tapi hasilnya luar biasa! Feelnya dapet banget, desainnya juga clean abis. Sangat Recomended!"</p>
                        </div>
                    </div>
                    
                    <div class="min-w-full px-4">
                        <div class="testimonial-card bg-white p-8 rounded-lg shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://picsum.photos/seed/person2/100/100.jpg" alt="Client" class="w-16 h-16 rounded-full mr-4">
                                <div>
                                    <h4 class="font-semibold text-blue-900">Ahmad Muklis</h4>
                                    <p class="text-gray-600">Marketing Lead, SapiGoo</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                            </div>
                            <p class="text-gray-700 italic">"Feed Instagram aku sekarang keliatan super aesthetic dan rapi banget. Timnya profesional, kreatif, dan tepat waktu."</p>
                        </div>
                    </div>
                    
                    <div class="min-w-full px-4">
                        <div class="testimonial-card bg-white p-8 rounded-lg shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://picsum.photos/seed/person3/100/100.jpg" alt="Client" class="w-16 h-16 rounded-full mr-4">
                                <div>
                                    <h4 class="font-semibold text-blue-900">Putri Natasya</h4>
                                    <p class="text-gray-600">Founder, Bloom Boutique</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                                <i class="fas fa-star text-yellow-400"></i>
                            </div>
                            <p class="text-gray-700 italic">"Desainnya bener-bener “aku banget”! 😆 Fresh, simple, tapi tetap elegan. Pokoknya recommended 100%!"</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center mt-6 space-x-2">
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-blue-900"></button>
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-gray-300"></button>
                    <button class="testimonial-dot w-3 h-3 rounded-full bg-gray-300"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Call-to-Action Section -->
    <section id="cta" class="py-20 bg-gradient-to-r from-blue-900 to-blue-700 text-white">
        <div class="container mx-auto px-20 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 animate-fade-in">Siap bikin brand kamu makin kalcer!</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto animate-fade-in">Ayo tuangkan ide dan mewujudkan visi misi kamu jadi nyata! <br> Konsultasi Gratis. </p>
            <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in">
                <i class="fab fa-whatsapp text-2xl mr-3"></i>
                Pesan Sekarang
            </a>
        </div>
    </section>

</x-layout>
