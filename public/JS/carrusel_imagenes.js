let imagenes = [
    "../../public/IMG/noticia 2.webp",
    "../../public/IMG/AD-CEUTA-FC-11404.jpg",
    "../../public/IMG/AD-CEUTA-FC-7596.jpg",
    "../../public/IMG/Copia-de-RDP-MINIATURA-YT-3-2.png"
];
let titulos = [
    "Víctor Armenteros: “Tenemos que salir a por todas”",
    "(1-2) El ‘Dépor’se lleva los tres puntos con un gol de Alti en el 92’",
    "Caballati participará en la III Edición de ‘LALIGA de las Mascotas’",
    "José Juan Romero: ‘El equipo está haciendo una auténtica barbaridad de temporada’"
];
let parrafos = [
    "El jugador de la AD Ceuta FC B, Víctor Armenteros, ha comparecido ante los medios de comunicación en la previa del encuentro que este fin...",
    "El conjunto caballa caía derrotado por 1-2 ante el Deportivo de La Coruña en el Estadio Alfonso Murube.",
    "Caballati, la mascota oficial del AD Ceuta FC, participará en la III Edición de ‘LALIGA de las Mascotas’ que se celebrará este fin de semana en el WiZink Center de Madrid.",
    "El técnico de la AD Ceuta FC, José Juan Romero, ha comparecido ante los medios de comunicación en la previa del encuentro que este fin..."
];
let img = document.getElementsByClassName("img");
let titulo = document.getElementsByClassName("titulo");
let parrafo = document.getElementsByClassName("parrafo");

function siguienteImagen() {
    imagenes.push(imagenes.shift());
    titulos.push(titulos.shift());
    parrafos.push(parrafos.shift());

    for (let i = 0; i < img.length; i++) {
        if (imagenes[i]) {
            img[i].src = imagenes[i];
        }
    }
    for (let i = 0; i < titulo.length; i++) {
        if (titulos[i]) {
            titulo[i].textContent = titulos[i];
        }
    }
    for (let i = 0; i < parrafo.length; i++) {
        if (parrafos[i]) {
            parrafo[i].textContent = parrafos[i];
        }
    }
}

setInterval(siguienteImagen, 4000);