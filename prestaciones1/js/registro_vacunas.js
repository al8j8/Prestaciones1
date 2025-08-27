// Sugerencias de localidades
const localidades = [
  "Gonzalez Catan", "San Justo", "20 de Junio", "Virrey del Pino", "Ciudad Evita",
  "Gregorio de Laferrere", "Isidro Casanova", "Rafael Castillo", "Ramos Mejía",
  "Villa Luzuriaga"
];

// Sugerencias de vacunas
const vacunas = [
  "antigripal", "calendario", "covid", "pv_adultos", "f_amarilla", "d_viral"
];

// Mapeo de nombres amigables para vacunas
const nombresVacunas = {
  "antigripal": "Vacuna Antigripal",
  "calendario": "Vacuna Calendario", 
  "covid": "Vacuna Covid",
  "pv_adultos": "PV Adultos",
  "f_amarilla": "Fiebre Amarilla",
  "d_viral": "Doble Viral"
};

// Funcionalidad para localidades
const inputLocalidad = document.getElementById("localidad");
const sugerenciasLocalidadDiv = document.getElementById("sugerencias-localidad");

function mostrarSugerenciasLocalidad(texto) {
  const textoBuscado = texto.toLowerCase();
  sugerenciasLocalidadDiv.innerHTML = "";

  const coincidencias = localidades.filter(localidad =>
    localidad.toLowerCase().includes(textoBuscado)
  );

  coincidencias.forEach(localidad => {
    const div = document.createElement("div");
    div.classList.add("sugerencia");

    const regex = new RegExp(`(${textoBuscado})`, "gi");
    const localidadResaltada = localidad.replace(regex, '<span class="resaltado">$1</span>');
    div.innerHTML = localidadResaltada;

    div.addEventListener("click", () => {
      inputLocalidad.value = localidad;
      sugerenciasLocalidadDiv.innerHTML = "";
    });

    sugerenciasLocalidadDiv.appendChild(div);
  });
}

// Funcionalidad para vacunas
const inputVacuna = document.getElementById("vacuna");
const sugerenciasVacunaDiv = document.getElementById("sugerencias-vacuna");

function mostrarSugerenciasVacuna(texto) {
  const textoBuscado = texto.toLowerCase();
  sugerenciasVacunaDiv.innerHTML = "";

  const coincidencias = vacunas.filter(vacuna =>
    vacuna.toLowerCase().includes(textoBuscado) || 
    nombresVacunas[vacuna].toLowerCase().includes(textoBuscado)
  );

  coincidencias.forEach(vacuna => {
    const div = document.createElement("div");
    div.classList.add("sugerencia");

    const nombreAmigable = nombresVacunas[vacuna];
    const regex = new RegExp(`(${textoBuscado})`, "gi");
    const vacunaResaltada = nombreAmigable.replace(regex, '<span class="resaltado">$1</span>');
    div.innerHTML = vacunaResaltada;

    div.addEventListener("click", () => {
      inputVacuna.value = vacuna; // Guardamos el valor interno (antigripal, etc.)
      sugerenciasVacunaDiv.innerHTML = "";
    });

    sugerenciasVacunaDiv.appendChild(div);
  });
}

// Event listeners para localidades
if (inputLocalidad) {
  inputLocalidad.addEventListener("input", function() {
    mostrarSugerenciasLocalidad(inputLocalidad.value);
  });

  inputLocalidad.addEventListener("focus", function() {
    mostrarSugerenciasLocalidad(inputLocalidad.value);
  });
}

// Event listeners para vacunas
if (inputVacuna) {
  inputVacuna.addEventListener("input", function() {
    mostrarSugerenciasVacuna(inputVacuna.value);
  });

  inputVacuna.addEventListener("focus", function() {
    mostrarSugerenciasVacuna(inputVacuna.value);
  });
}

// Cerrar sugerencias al hacer clic fuera
document.addEventListener("click", function(e) {
  if (sugerenciasLocalidadDiv && !sugerenciasLocalidadDiv.contains(e.target) && e.target !== inputLocalidad) {
    sugerenciasLocalidadDiv.innerHTML = "";
  }
  
  if (sugerenciasVacunaDiv && !sugerenciasVacunaDiv.contains(e.target) && e.target !== inputVacuna) {
    sugerenciasVacunaDiv.innerHTML = "";
  }
}); 