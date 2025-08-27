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

function mostrarAlerta(e) {
  e.preventDefault();
  alert("Debés iniciar sesión para ver los archivos.");
}

// Alerta de cierre de sesión
if (window.location.search.includes('logout=1')) {
  window.addEventListener('DOMContentLoaded', function() {
    const modal = document.createElement('div');
    modal.className = 'custom-alert-modal';
    modal.innerHTML = `
      <div class="custom-alert-content">
        <span>¡Sesión cerrada correctamente!</span>
        <button class="custom-alert-close">Aceptar</button>
      </div>
    `;
    document.body.appendChild(modal);
    function closeModal() {
      modal.remove();
      const url = new URL(window.location);
      url.searchParams.delete('logout');
      window.history.replaceState({}, document.title, url);
    }
    modal.querySelector('.custom-alert-close').onclick = closeModal;
    modal.onclick = function(e) {
      if (e.target === modal) closeModal();
    };
    setTimeout(closeModal, 3000);
  });
}

// Alerta de inicio de sesión
if (window.location.search.includes('login=1')) {
  alert('¡Sesión iniciada correctamente!');
}

// Alerta de registro exitoso
if (window.location.search.includes('register=1')) {
  window.addEventListener('DOMContentLoaded', function() {
    const modal = document.createElement('div');
    modal.className = 'custom-alert-modal';
    modal.innerHTML = `
      <div class="custom-alert-content">
        <span>¡Te has registrado correctamente! Ahora inicia sesión.</span>
        <button class="custom-alert-close">Aceptar</button>
      </div>
    `;
    document.body.appendChild(modal);
    function closeModal() {
      modal.remove();
      const url = new URL(window.location);
      url.searchParams.delete('register');
      window.history.replaceState({}, document.title, url);
    }
    modal.querySelector('.custom-alert-close').onclick = closeModal;
    modal.onclick = function(e) {
      if (e.target === modal) closeModal();
    };
    setTimeout(closeModal, 3000);
  });
}
