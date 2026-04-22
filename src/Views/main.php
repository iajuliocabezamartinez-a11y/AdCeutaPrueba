<?php
$titulo = "Inicio - AD Ceuta";
$css = "main";

ob_start(); // Inicia buffer
?>
<!-- Noticias -->
<section id="noticias">
    <article>
        <img class="img" src="../../public/IMG/noticia 2.webp" alt="">
        <div>
            <h2 class="titulo">Víctor Armenteros: “Tenemos que salir a por todas”</h2>
            <p class="parrafo">El jugador de la AD Ceuta FC B, Víctor Armenteros, ha comparecido ante los medios de
                comunicación en la previa del encuentro que este fin...</p>
        </div>
    </article>
    <article>
        <div>
            <img class="img" src="../../public/IMG/AD-CEUTA-FC-11404.jpg" alt="">
            <h2 class="titulo">(1-2) El ‘Dépor’se lleva los tres puntos con un gol de Alti en el 92’</h2>
        </div>
        <div>
            <img class="img" src="../../public/IMG/AD-CEUTA-FC-7596.jpg" alt="">
            <h2 class="titulo">Caballati participará en la III Edición de ‘LALIGA de las Mascotas’</h2>
        </div>
        <div>
            <img class="img" src="../../public/IMG/Copia-de-RDP-MINIATURA-YT-3-2.png" alt="">
            <h2 class="titulo">José Juan Romero: ‘El equipo está haciendo una auténtica barbaridad de temporada’</h2>
        </div>
    </article>
</section>

<script src="../../public/JS/carrusel_imagenes.js" defer></script>

<!-- Proximos partidos -->
<section id="proximos_partidos">
    <h3>Próximos Partidos</h3>
    <!-- Carrusel -->
    <article>
        <!-- Estructura del carrusel -->
        <div class="swiper" id="swiper1">
            <div class="card-wrapper no-bullet">
                <div class="card-list swiper-wrapper">
                    <?php for ($i = 0; $i < 1; $i++) { ?>
                        <div class="card-item swiper-slide partido">
                            <p>Domingo</p>
                            <h4>29 Marzo, 2026</h4>
                            <p>19:00</p>
                            <div style="display: flex;">
                                <img src="../../public/IMG/ceuta-5.webp" alt="">
                                <hr>
                                <img src="../../public/IMG/cadiz.webp" alt="">
                            </div>
                            <button>
                                Comprar Entradas
                                <div class="arrow-wrapper">
                                    <div class="arrow"></div>

                                </div>
                            </button>
                        </div>
                        <div class="card-item swiper-slide partido">
                            <p>Lunes</p>
                            <h4>30 Marzo, 2026</h4>
                            <p>19:00</p>
                            <div style="display: flex;">
                                <img src="../../public/IMG/ceuta-5.webp" alt="">
                                <hr>
                                <img src="../../public/IMG/leganes.webp" alt="">
                            </div>
                            <button>
                                Comprar Entradas
                                <div class="arrow-wrapper">
                                    <div class="arrow"></div>

                                </div>
                            </button>
                        </div>
                        <div class="card-item swiper-slide partido">
                            <p>Martes</p>
                            <h4>31 Marzo, 2026</h4>
                            <p>19:00</p>
                            <div style="display: flex;">
                                <img src="../../public/IMG/ceuta-5.webp" alt="">
                                <hr>
                                <img src="../../public/IMG/real_sociedad.webp" alt="">
                            </div>
                            <button>
                                Comprar Entradas
                                <div class="arrow-wrapper">
                                    <div class="arrow"></div>

                                </div>
                            </button>
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination" id="pagination1"></div>
                <div class="swiper-button-prev" id="prev1"></div>
                <div class="swiper-button-next" id="next1"></div>
            </div>
    </article>
    <script>
        new Swiper('#swiper1', {
            slidesPerView: 2,
            spaceBetween: 30,
            pagination: { el: '#pagination1', clickable: true },
            navigation: { nextEl: '#next1', prevEl: '#prev1' }
        });
    </script>

</section>

<!-- Tienda  -->
<section id="tienda">
    <h3>Tienda</h3>
    <!-- Carrusel -->
    <article>
        <!-- Estructura del carrusel -->
        <div class="swiper" id="swiper2">
            <div class="card-wrapper no-bullet">
                <div class="card-list swiper-wrapper">
                    <?php for ($i = 0; $i < 2; $i++) { ?>
                        <div class="card-item swiper-slide producto">
                            <img src="../../public/IMG/camista_oficial.png" alt="">
                            <h2>40€</h2>
                            <button>Añadir al carrito</button>
                        </div>
                        <div class="card-item swiper-slide producto">
                            <img src="../../public/IMG/chaleco.png" alt="">
                            <h2>60€</h2>
                            <button>Añadir al carrito</button>
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination" id="pagination2"></div>
                <div class="swiper-button-prev" id="prev2"></div>
                <div class="swiper-button-next" id="next2"></div>
            </div>
    </article>
    <script>
        new Swiper('#swiper2', {
            slidesPerView: 2,
            spaceBetween: 30,
            pagination: { el: '#pagination2', clickable: true },
            navigation: { nextEl: '#next2', prevEl: '#prev2' }
        });
    </script>

    </article>
</section>

<!-- Equipo -->

<section id="equipo">
    <h3>Jugadores</h3>
    <!-- Carrusel -->
    <article>
        <!-- Estructura del carrusel -->
        <div class="swiper" id="swiper3">
            <div class="card-wrapper">
                <div class="card-list swiper-wrapper">
                    <?php for ($i = 0; $i < 3; $i++) { ?>
                        <div class="card-item swiper-slide jugador">
                            <div>
                                <h3>Youness</h3>
                                <p>MEDIOCENTRO</p>
                            </div>
                            <img src="../../public/IMG/youness-682x1024.webp" alt="">
                        </div>
                        <div class="card-item swiper-slide jugador">
                            <div>
                                <h3>G.Vallejo</h3>
                                <p>PORTERO</p>
                            </div>
                            <img src="../../public/IMG/g_vallejo.webp" alt="">
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination" id="pagination3"></div>
                <div class="swiper-button-prev" id="prev3"></div>
                <div class="swiper-button-next" id="next3"></div>
            </div>
    </article>
    <script>
        new Swiper('#swiper3', {
            slidesPerView: 2,
            spaceBetween: 30,
            pagination: { el: '#pagination3', clickable: true },
            navigation: { nextEl: '#next3', prevEl: '#prev3' }
        });
    </script>

    </article>
</section>

<!-- Estadio -->
<section>
    <div>
        <img src="" alt="">
        <div>
            <h2></h2>
            <p></p>
        </div>
    </div>
</section>

<!-- JS del Swiper (Carrusel) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Script de inicio del Swiper -->
<script src="../../public/JS/carrusel.js"></script>

<?php
$content = ob_get_clean(); // Guarda el contenido
include 'Partials/layout.php'; // Lo inyecta dentro del layout