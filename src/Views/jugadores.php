<?php
$titulo = "Jugadores - AD Ceuta";
$css = "jugadores";

ob_start(); // Inicia buffer
?>

<h1>Jugadores Ceuta 2025</h1>
<div id="alineacion-elegir">
    <label for="">Elige tu tipo de alineación:</label>
    <select name="" id="">
        <option value="2-3-5">2-3-5</option>
        <option value="2-4-4">2-4-4</option>
    </select>
</div>


<section id="campo">

    <div>
        <?php for ($i = 0; $i < 5; $i++) { ?>
            <article class="jugador">
                <div class="tarjeta_jugador">
                    <div>
                        <h3>Youness</h3>
                        <p>DELANTERO</p>
                    </div>
                    <img src="../../public/IMG/youness-682x1024.webp" alt="">
                </div>
                <div class="info_jugador">

                </div>
            </article>
        <?php } ?>
    </div>

    <div>
        <?php for ($i = 0; $i < 5; $i++) { ?>
            <article class="jugador">
                <div class="tarjeta_jugador">
                    <div>
                        <h3>Youness</h3>
                        <p>CENTRO</p>
                    </div>
                    <img src="../../public/IMG/youness-682x1024.webp" alt="">
                </div>
                <div class="info_jugador">

                </div>
            </article>
        <?php } ?>
    </div>


    <div>
        <?php for ($i = 0; $i < 5; $i++) { ?>
            <article class="jugador">
                <div class="tarjeta_jugador">
                    <div>
                        <h3>Youness</h3>
                        <p>DEFENSA</p>
                    </div>
                    <img src="../../public/IMG/youness-682x1024.webp" alt="">
                </div>
                <div class="info_jugador">

                </div>
            </article>
        <?php } ?>
    </div>


    <div>
        <?php for ($i = 0; $i < 1; $i++) { ?>
            <article class="jugador">
                <div class="tarjeta_jugador">
                    <div>
                        <h3>Youness</h3>
                        <p>GUARDAMETA</p>
                    </div>
                    <img src="../../public/IMG/youness-682x1024.webp" alt="">
                </div>
                <div class="info_jugador">

                </div>
            </article>
        <?php } ?>
    </div>


</section>

<?php
$content = ob_get_clean(); // Guarda el contenido
include 'Partials/layout.php'; // Lo inyecta dentro del layout