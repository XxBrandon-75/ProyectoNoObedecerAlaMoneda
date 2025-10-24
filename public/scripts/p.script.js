// Script del perfil de usuario
document.addEventListener("DOMContentLoaded", () => {
  // Navegación entre secciones (solo si existen elementos con data-section)
  const menuItems = document.querySelectorAll(".perfil-menu li[data-section]");
  if (menuItems.length > 0) {
    menuItems.forEach((item) => {
      item.addEventListener("click", function () {
        // Remover clase activa
        document
          .querySelectorAll(".perfil-menu li")
          .forEach((li) => li.classList.remove("activo"));
        document
          .querySelectorAll(".seccion-contenido")
          .forEach((sec) => sec.classList.remove("activa"));

        // Agregar clase activa
        this.classList.add("activo");
        const seccion = this.getAttribute("data-section");
        const seccionElement = document.getElementById(`seccion-${seccion}`);
        if (seccionElement) {
          seccionElement.classList.add("activa");
        }
      });
    });
  }

  // Cerrar modal de edición al hacer clic fuera
  const modalEditar = document.getElementById("modal-editar");
  if (modalEditar) {
    modalEditar.addEventListener("click", function (event) {
      if (event.target === modalEditar) {
        cerrarModal();
      }
    });
  }
});

// Función para editar sección
function editarSeccion(seccion) {
  const modal = document.getElementById("modal-editar");
  const camposContainer = document.getElementById("campos-editar");
  const modalTitulo = document.getElementById("modal-titulo");

  let campos = [];
  let titulo = "";

  switch (seccion) {
    case "contacto":
      titulo = "Editar Información de Contacto";
      campos = [
        {
          nombre: "TelefonoCelular",
          label: "Teléfono celular",
          tipo: "tel",
          editable: true,
        },
        {
          nombre: "TelefonoParticular",
          label: "Teléfono particular",
          tipo: "tel",
          editable: true,
        },
        {
          nombre: "TelefonoTrabajo",
          label: "Teléfono de trabajo",
          tipo: "tel",
          editable: true,
        },
      ];
      break;

    case "direccion":
      titulo = "Editar Dirección";
      campos = [
        { nombre: "Calle", label: "Calle", tipo: "text", editable: true },
        {
          nombre: "NumeroExterior",
          label: "Número exterior",
          tipo: "text",
          editable: true,
        },
        { nombre: "Colonia", label: "Colonia", tipo: "text", editable: true },
        {
          nombre: "CodigoPostal",
          label: "Código postal",
          tipo: "text",
          editable: true,
          maxlength: 5,
        },
      ];
      break;

    case "profesional":
      titulo = "Editar Información Profesional";
      campos = [
        {
          nombre: "OcupacionActual",
          label: "Ocupación actual",
          tipo: "text",
          editable: true,
        },
        {
          nombre: "EmpresaLabora",
          label: "Empresa donde labora",
          tipo: "text",
          editable: true,
        },
      ];
      break;

    case "medica":
      titulo = "Editar Información Médica";
      campos = [
        {
          nombre: "Enfermedades",
          label: "Enfermedades",
          tipo: "textarea",
          editable: true,
        },
        {
          nombre: "Alergias",
          label: "Alergias",
          tipo: "textarea",
          editable: true,
        },
      ];
      break;

    case "personal":
      titulo = "Editar Información Personal";
      campos = [
        {
          nombre: "Nombres",
          label: "Nombre(s)",
          tipo: "text",
          editable: esAdmin,
        },
        {
          nombre: "ApellidoPaterno",
          label: "Apellido paterno",
          tipo: "text",
          editable: esAdmin,
        },
        {
          nombre: "ApellidoMaterno",
          label: "Apellido materno",
          tipo: "text",
          editable: esAdmin,
        },
      ];
      break;
  }

  // Generar HTML de los campos
  modalTitulo.textContent = titulo;
  camposContainer.innerHTML = "";

  campos.forEach((campo) => {
    const valorActual = datosUsuario[campo.nombre] || "";

    const div = document.createElement("div");
    div.className = "form-group";

    const label = document.createElement("label");
    label.textContent = campo.label;
    label.setAttribute("for", `edit-${campo.nombre}`);

    let input;
    if (campo.tipo === "textarea") {
      input = document.createElement("textarea");
      input.rows = 3;
    } else {
      input = document.createElement("input");
      input.type = campo.tipo;
    }

    input.id = `edit-${campo.nombre}`;
    input.name = campo.nombre;
    input.value = valorActual;

    if (campo.maxlength) {
      input.maxLength = campo.maxlength;
    }

    if (!campo.editable) {
      input.disabled = true;
      input.title = "Solo administradores pueden editar este campo";
      div.classList.add("campo-bloqueado");
    }

    div.appendChild(label);
    div.appendChild(input);
    camposContainer.appendChild(div);
  });

  modal.style.display = "flex";
}

// Función para cerrar modal
function cerrarModal() {
  document.getElementById("modal-editar").style.display = "none";
}

// Función para guardar cambios
function guardarCambios(event) {
  event.preventDefault();

  const formData = new FormData(event.target);

  fetch("/controllers/perfilController.php?action=actualizarDatos", {
    method: "POST",
    body: formData,
  })
    .then((response) => {
      // Primero verificamos si la respuesta es JSON válida
      const contentType = response.headers.get("content-type");
      if (!contentType || !contentType.includes("application/json")) {
        // Si no es JSON, obtenemos el texto para ver el error
        return response.text().then((text) => {
          console.error("Respuesta no es JSON:", text);
          throw new Error(
            "El servidor devolvió HTML en lugar de JSON. Revisa la consola para ver el error."
          );
        });
      }
      return response.json();
    })
    .then((data) => {
      if (data.success) {
        alert("Datos actualizados correctamente");
        location.reload(); // Recargar para mostrar cambios
      } else {
        alert("Error: " + data.message);
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      alert("Error al actualizar datos: " + error.message);
    });
}
