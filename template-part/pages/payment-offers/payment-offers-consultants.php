<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<style>
  .consultants {
    margin-top: 40px;
  }

  .consultants .swiper {
    width: 100%;
    max-width: 1300px;
    margin: auto;
    padding-bottom: 40px;
    /* espaço p/ paginação */
  }

  .consultants .swiper-slide {
    background-color: #004f94;
    color: #fff;
    text-align: center;
    padding: 20px;
    border-radius: 10px;
    font-family: Arial, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
  }

  .consultants .image-profile {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-bottom: 10px;
    background: #fff;
    /* ajuda em imagens com alpha */
  }



  .consultants .image-profile img.profile, picture.picture-profile {
    width: 100%;
    height: 100%;
    object-fit: cover;
    /* preenche sem esticar */
    border-radius: 50%;
    display: block;
  }

  .consultants .name {
    margin-top: 12px;
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 6px;
  }

  .consultants .phone {
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .consultants .phone img {
    width: 16px;
    height: 16px;
  }

  /* mostrar paginação (antes estava escondida) */
  .consultants .swiper-pagination {
    display: block;
    text-align: center;
    position: relative;
    margin-top: 24px;
  }

  .swiper-button-prev svg,
  .swiper-button-next svg {
    display: none;
  }
</style>

<div class="consultants">
  <div class="swiper mySwiper" aria-label="Carrossel de consultores">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="image-profile">
          <picture class="picture-profile">
            <img class="profile" loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/image002.jpg" alt="Foto de Fabiane Correna" />
          </picture>
        </div>
        <div class="name">Fabiane Correna</div>
        <div class="phone">
          <img loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/telephone-handle-silhouette-1-png.avif" alt="" aria-hidden="true" />
          <a href="tel:+5571996117031" style="color:#fff; text-decoration:underline">(71) 99611-7031</a>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="image-profile">
          <picture class="picture-profile">
            <img class="profile" loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/image003.jpg" alt="Foto de Henrique Esquivel" />
          </picture>
        </div>
        <div class="name">Henrique Esquivel</div>
        <div class="phone">
          <img loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/telephone-handle-silhouette-1-png.avif" alt="" aria-hidden="true" />
          <a href="tel:+5571997043007" style="color:#fff; text-decoration:underline">(71) 99704-3007</a>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="image-profile">
          <picture class="picture-profile">
            <img class="profile" loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/image004.jpg" alt="Foto de Thais Miniz" />
          </picture>
        </div>
        <div class="name">Thais Miniz</div>
        <div class="phone">
          <img loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/telephone-handle-silhouette-1-png.avif" alt="" aria-hidden="true" />
          <a href="tel:+5571996758436" style="color:#fff; text-decoration:underline">(71) 99675-8436</a>
        </div>
      </div>
      <div class="swiper-slide">
        <div class="image-profile">
          <picture class="picture-profile">
            <img class="profile" loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/11/ChatGPT-Image-21-de-out.-de-2025-11_50_29.jpg" alt="Foto de Marília Carmo" />
          </picture>
        </div>
        <div class="name">Marília Carmo</div>
        <div class="phone">
          <img loading="lazy" src="https://www.unijorge.edu.br/wp-content/uploads/2025/07/telephone-handle-silhouette-1-png.avif" alt="" aria-hidden="true" />
          <a href="tel:+5571999990000" style="color:#fff; text-decoration:underline">(71) 99611-7029</a>
        </div>
      </div>
    </div>

    <!-- Navegação -->
    <div class="swiper-button-next" aria-label="Próximo"></div>
    <div class="swiper-button-prev" aria-label="Anterior"></div>
    <div class="swiper-pagination" aria-label="Paginação do carrossel"></div>
  </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js" defer></script>

<script>
  (function() {
    function initSwiper() {
      if (window.Swiper) {
        new Swiper(".consultants .mySwiper", {
          slidesPerView: 1,
          spaceBetween: 20,
          loop: true, // carrossel contínuo
          pagination: {
            el: ".consultants .swiper-pagination",
            clickable: true,
          },
          navigation: {
            nextEl: ".consultants .swiper-button-next",
            prevEl: ".consultants .swiper-button-prev",
          },
          a11y: {
            enabled: true
          },
          watchOverflow: true,
          breakpoints: {
            768: {
              slidesPerView: 2
            },
            1024: {
              slidesPerView: 3
            },
          },
        });
        return true;
      }
      return false;
    }

    document.addEventListener("DOMContentLoaded", function() {
      if (initSwiper()) return;
      var tries = 0;
      var iv = setInterval(function() {
        tries++;
        if (initSwiper() || tries > 20) clearInterval(iv);
      }, 150);
    });
  })();
</script>