async function enviarDatos(url, datos) {
  const respuesta = await fetch(url, {
    method: "POST",
    body: datos,
  });
  return await respuesta.text();
}

function mostrarEnDiv(texto) {
  const div = document.getElementById("resultado");
  div.textContent = texto;
}

const boton = document.getElementById("enviar");

boton.addEventListener("click", async () => {
  const datos = new FormData();
  datos.append("titulo", document.getElementById("titulo").value);
  datos.append("autor", document.getElementById("autor").value);
  datos.append("tipo", document.getElementById("tipo").value);
  datos.append("accion", document.getElementById("accion").value);

  const respuesta = await enviarDatos("../app/prestamos.php", datos);
  mostrarEnDiv(respuesta);
});
