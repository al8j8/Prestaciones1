document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll('.tabla-contenedor');

    tables.forEach(container => {
        const input = container.querySelector('.search-input');
        const tableBody = container.querySelector('table tbody');
        const sortBtn = container.querySelector('.btn-sort');

        // Filtrar filas según texto en búsqueda
        input.addEventListener('input', () => {
            const filter = input.value.toLowerCase();
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        // Ordenar filas por fecha (columna 1 = Fecha)
        let asc = true;
        sortBtn.addEventListener('click', () => {
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            rows.sort((a, b) => {
                const dateA = new Date(a.cells[1].textContent.trim());
                const dateB = new Date(b.cells[1].textContent.trim());
                return asc ? dateA - dateB : dateB - dateA;
            });
            rows.forEach(row => tableBody.appendChild(row));
            asc = !asc;
            sortBtn.textContent = asc ? 'Ordenar: Antiguo → Reciente' : 'Ordenar: Reciente → Antiguo';
        });
    });
});

const consulta = [
    "Glucemia", "Mamografia", "Toma de presion", "AUH", "Vacuna antigripal",
    "Vacuuna calendario", "Vacuna Covid", "VIH Positivo", "Sifilis positivo",
    "Vacuna antirrabica para perro", "Vacuna antirrabica para gato", "Castracion",
    "Implante colocado", "Implante retirado", "Autotoma de VPH", "Evacopa", "Dengue manzanas",
    "Dengue casas", "Dengue personas", "Dengue febriles", "Dengue criaderos"
];

const inputconsulta = document.getElementById("consulta");
const sugerenciasDiv = document.getElementById("sugerencias-consulta");

function mostrarSugerencias(texto) {
    const textoBuscado = texto.toLowerCase();
    sugerenciasDiv.innerHTML = "";

    const coincidencias = consulta.filter(item =>
        item.toLowerCase().includes(textoBuscado)
    );

    coincidencias.forEach(item => {
        const div = document.createElement("div");
        div.classList.add("sugerencia");

        const regex = new RegExp(`(${textoBuscado})`, "gi");
        const itemResaltado = item.replace(regex, '<span class="resaltado">$1</span>');
        div.innerHTML = itemResaltado;

        div.addEventListener("click", () => {
            inputconsulta.value = item;
            sugerenciasDiv.innerHTML = "";
        });

        sugerenciasDiv.appendChild(div);
    });
}

inputconsulta.addEventListener("input", () => {
    mostrarSugerencias(inputconsulta.value);
});

inputconsulta.addEventListener("focus", () => {
    mostrarSugerencias(inputconsulta.value);
});

document.addEventListener("click", (e) => {
    if (!sugerenciasDiv.contains(e.target) && e.target !== inputconsulta) {
        sugerenciasDiv.innerHTML = "";
    }
});

function mostrarContrasena() {
    const input = document.getElementById("contrasena");
    const icono = document.getElementById("icono-ojo");

    if (input.type === "password") {
        input.type = "text";
        icono.classList.remove("fa-eye");
        icono.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icono.classList.remove("fa-eye-slash");
        icono.classList.add("fa-eye");
    }
}
