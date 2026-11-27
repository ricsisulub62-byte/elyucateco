<div class="relative w-full my-4 overflow-hidden rounded-b-3xl shadow-md min-h-[480px] md:min-h-[520px] bg-cover bg-center flex items-center justify-center bg-[#0b1932]">
    
    <img id="banner-img-1"
         src="{{ asset('Imagenes/Banner/banner.jpg') }}"
         alt="{{ $textos['banner_img_alt'] ?? 'Banner El Yucateco' }}"
         class="absolute inset-0 w-full h-[480px] md:h-[520px] object-cover transition-opacity duration-1000 ease-in-out opacity-100 z-10">

    <img id="banner-img-2"
         src="{{ asset('Imagenes/Banner/habanero.jpeg') }}"
         alt="{{ $textos['banner_img_alt'] ?? 'Banner El Yucateco' }}"
         class="absolute inset-0 w-full h-[480px] md:h-[520px] object-cover transition-opacity duration-1000 ease-in-out opacity-0 z-0">

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const imagenesBanner = [
            "{{ asset('Imagenes/Banner/banner.jpg') }}",
            "{{ asset('Imagenes/Banner/sabor.jpeg') }}",
            "{{ asset('Imagenes/Banner/maspicante.png') }}",
            "{{ asset('Imagenes/Banner/ajo.jpeg') }}",
        ];

        let indiceActual = 0;
        const img1 = document.getElementById('banner-img-1');
        const img2 = document.getElementById('banner-img-2');
        let mostrandoImg1 = true;

        if (img1 && img2) {
            setInterval(() => {
                indiceActual = (indiceActual + 1) % imagenesBanner.length;
                const siguienteSrc = imagenesBanner[indiceActual];

                if (mostrandoImg1) {
                    img2.src = siguienteSrc;
                    img2.style.zIndex = "20";
                    img1.style.zIndex = "10";
                    img2.classList.remove('opacity-0');
                    img2.classList.add('opacity-100');
                    
                   
                    img1.classList.remove('opacity-100');
                    img1.classList.add('opacity-0');
                } else {
                    img1.src = siguienteSrc;
                    img1.style.zIndex = "20";
                    img2.style.zIndex = "10";
                    img1.classList.remove('opacity-0');
                    img1.classList.add('opacity-100');
                  
                    img2.classList.remove('opacity-100');
                    img2.classList.add('opacity-0');
                }

                mostrandoImg1 = !mostrandoImg1;
            }, 4000); 
        }
    });
</script>