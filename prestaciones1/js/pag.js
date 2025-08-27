// Sugerencias de localidades
const localidades = [
  "Gonzalez Catan", "San Justo", "20 de Junio", "Virrey del Pino", "Ciudad Evita",
  "Gregorio de Laferrere", "Isidro Casanova", "Rafael Castillo", "Ramos Mejía",
  "Villa Luzuriaga"
];

const inputLocalidad = document.getElementById("localidad");
const sugerenciasDiv = document.getElementById("sugerencias-localidad");

function mostrarSugerencias(texto) {
  const textoBuscado = texto.toLowerCase();
  sugerenciasDiv.innerHTML = "";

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
      sugerenciasDiv.innerHTML = "";
    });

    sugerenciasDiv.appendChild(div);
  });
}

if (inputLocalidad) {
  inputLocalidad.addEventListener("input", function() {
    mostrarSugerencias(inputLocalidad.value);
  });

  inputLocalidad.addEventListener("focus", function() {
    mostrarSugerencias(inputLocalidad.value);
  });
}

document.addEventListener("click", function(e) {
  if (sugerenciasDiv && !sugerenciasDiv.contains(e.target) && e.target !== inputLocalidad) {
    sugerenciasDiv.innerHTML = "";
  }
});

// Alerta de inicio de sesión
if (window.location.search.includes('login=1')) {
  window.addEventListener('DOMContentLoaded', function() {
    // Crear el modal
    const modal = document.createElement('div');
    modal.className = 'custom-alert-modal';
    modal.innerHTML = `
      <div class="custom-alert-content">
        <span>¡Sesión iniciada correctamente!</span>
        <button class="custom-alert-close">Aceptar</button>
      </div>
    `;
    document.body.appendChild(modal);
    // Cerrar al hacer clic en el botón o fuera del modal
    function closeModal() {
      modal.remove();
      const url = new URL(window.location);
      url.searchParams.delete('login');
      window.history.replaceState({}, document.title, url);
    }
    modal.querySelector('.custom-alert-close').onclick = closeModal;
    modal.onclick = function(e) {
      if (e.target === modal) closeModal();
    };
    // También cerrar automáticamente después de 3 segundos
    setTimeout(closeModal, 3000);
  });
}
