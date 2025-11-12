<x-layout>

    <section id="portfolio-banner" class="bg-gradient-to-r from-blue-900 to-blue-700 text-white py-20 md:py-32">
        <div class="container mx-auto px-20">
            <div class="text-center animate-fade-in">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Desain Banner dan Segala <br> Media Cetak</h1>
                <p class="text-xl mb-10 max-w-3xl mx-auto">Butuh desain buat banner, brosur, atau booth pameran? Tenang, semua urusan media cetak biar kami yang bikin.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in">
                        <i class="fab fa-whatsapp text-2xl mr-3"></i>
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        
        <div class="container-bn mt-8">
            <div class="pricing-cards">
                <div class="card">
                    <div class="card-header x-banner">
                        <h2>X Banner</h2>
                        <div class="price">
                            <span class="current">100Rb</span>
                            <span class="original">150Rb</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="features">
                            <li><i class="fas fa-check-circle"></i> Paket 1 Desain</li>
                            <li><i class="fas fa-check-circle"></i> Desain Custom</li>
                            <li><i class="fas fa-check-circle"></i> Free Revisi</li>
                            <li><i class="fas fa-check-circle"></i> Format File: PNG, JPG</li>
                            <li><i class="fas fa-check-circle"></i> Resolusi: 300 DPI</li>
                            <li><i class="fas fa-check-circle"></i> Konsultasi Desain</li>
                            <li><i class="fas fa-check-circle"></i> Mockup Preview</li>
                        </ul>
                        <div class="text-center">
                            <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                                <i class="fab fa-whatsapp text-2xl mr-3"></i>
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="popular">POPULER</div>
                    <div class="card-header banner-custom">
                        <h2>Banner Custom</h2>
                        <div class="price">
                            <span class="current">150Rb</span>
                            <span class="original">200Rb</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="features">
                            <li><i class="fas fa-check-circle"></i> Paket 2 Desain</li>
                            <li><i class="fas fa-check-circle"></i> Desain Custom Premium</li>
                            <li><i class="fas fa-check-circle"></i> Free Revisi (3x)</li>
                            <li><i class="fas fa-check-circle"></i> Format File: PNG, JPG, PDF</li>
                            <li><i class="fas fa-check-circle"></i> Resolusi: 300 DPI</li>
                            <li><i class="fas fa-check-circle"></i> Konsultasi Desain</li>
                            <li><i class="fas fa-check-circle"></i> Mockup Preview</li>
                        </ul>
                        <div class="text-center">
                            <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                                <i class="fab fa-whatsapp text-2xl mr-3"></i>
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header baliho-backdrop">
                        <h2>Baliho/Backdrop</h2>
                        <div class="price">
                            <span class="current">250Rb</span>
                            <span class="original">350Rb</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="features">
                            <li><i class="fas fa-check-circle"></i> Paket 3 Desain</li>
                            <li><i class="fas fa-check-circle"></i> Desain Custom Professional</li>
                            <li><i class="fas fa-check-circle"></i> Free Revisi (5x)</li>
                            <li><i class="fas fa-check-circle"></i> Format File: PNG, JPG, PDF, AI</li>
                            <li><i class="fas fa-check-circle"></i> Resolusi: 300 DPI</li>
                            <li><i class="fas fa-check-circle"></i> Konsultasi Desain</li>
                            <li><i class="fas fa-check-circle"></i> Mockup Preview</li>
                        </ul>
                        <div class="text-center">
                            <a href="https://wa.me/6287761474260" target="_blank" class="whatsapp-btn inline-flex items-center text-white px-8 py-4 rounded-full font-semibold animate-fade-in mx-flex">
                                <i class="fab fa-whatsapp text-2xl mr-3"></i>
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container-slide">
        <!-- Elementor-style Carousel Section -->
        <div class="portfolio-section" id="portfolioSection">
            <div class="section-title">
                <h2>Portfolio</h2>
                <p>Desain Booth, Banner, atau segala media cetak di Skillizu.ID</p>
            </div>
            
            <!-- Swiper -->
            <div class="swiper imageCarousel-banner">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="{{ asset('images/test1.jpg') }}" alt="Design 1" >
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/test2.jpg') }}" alt="Design 2" >
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/test1.jpg') }}" alt="Design 3" >
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('images/test2.jpg') }}" alt="Design 4" >
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
    </section>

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