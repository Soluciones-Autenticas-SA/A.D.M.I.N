const registrosSalones = Array.isArray(REGISTROS_SALONES)
  ? REGISTROS_SALONES.map((registro) => ({
      fecha: registro.fecha_creacion,
      docente: registro.docente,
      salon: registro.aula,
      materia: registro.asignatura,
      horario: `${registro.hora_entrada.slice(0, 5)} - ${registro.hora_salida.slice(0, 5)}`,
    }))
  : [];

const nombresMeses = Array.from({ length: 12 }, (_, index) =>
  new Intl.DateTimeFormat(document.documentElement.lang, { month: "long" }).format(
    new Date(2020, index, 1),
  ),
);

const formatoFecha = (fecha) => {
  const [anio, mes, dia] = fecha.split("-");
  return `${dia}/${mes}/${anio}`;
};

const llenarOpciones = (id, valores) => {
  const select = document.getElementById(id);
  valores.forEach(([valor, texto]) => {
    select.insertAdjacentHTML(
      "beforeend",
      `<option value="${valor}">${texto}</option>`,
    );
  });
};

const renderizarRegistros = () => {
  const texto = document
    .getElementById("buscador")
    .value.trim()
    .toLocaleLowerCase();
  const dia = document.getElementById("filtro-dia").value;
  const docente = document.getElementById("filtro-docente").value;
  const mes = document.getElementById("filtro-mes").value;
  const resultados = registrosSalones.filter((registro) => {
    const coincideTexto = [registro.docente, registro.salon, registro.materia]
      .join(" ")
      .toLocaleLowerCase()
      .includes(texto);
    return (
      coincideTexto &&
      (!dia || registro.fecha.slice(8, 10) === dia) &&
      (!docente || registro.docente === docente) &&
      (!mes || registro.fecha.slice(5, 7) === mes)
    );
  });

  document.getElementById("tabla-salones").innerHTML = resultados
    .map(
      (registro) => `
    <tr><td>${formatoFecha(registro.fecha)}</td><td>${registro.docente}</td><td>${registro.salon}</td><td>${registro.materia}</td><td>${registro.horario}</td></tr>
  `,
    )
    .join("");
  document
    .getElementById("sin-resultados")
    .classList.toggle("d-none", resultados.length > 0);
  document.getElementById("resultado-filtros").textContent =
    `${resultados.length} ${resultados.length === 1 ? TRADUCCIONES_SALONES.registroEncontrado : TRADUCCIONES_SALONES.registrosEncontrados}`;
};

const inicializarFiltros = () => {
  const dias = [
    ...new Set(registrosSalones.map(({ fecha }) => fecha.slice(8, 10))),
  ].sort();
  const docentes = [
    ...new Set(registrosSalones.map(({ docente }) => docente)),
  ].sort();
  const meses = [
    ...new Set(registrosSalones.map(({ fecha }) => fecha.slice(5, 7))),
  ].sort();
  llenarOpciones(
    "filtro-dia",
    dias.map((dia) => [dia, dia]),
  );
  llenarOpciones(
    "filtro-docente",
    docentes.map((nombre) => [nombre, nombre]),
  );
  llenarOpciones(
    "filtro-mes",
    meses.map((mes) => [mes, nombresMeses[Number(mes) - 1]]),
  );
  document
    .querySelectorAll("#filtros-salones input, #filtros-salones select")
    .forEach((control) => {
      control.addEventListener("input", renderizarRegistros);
      control.addEventListener("change", renderizarRegistros);
    });
  document
    .getElementById("filtros-salones")
    .addEventListener("reset", () => window.setTimeout(renderizarRegistros));
  renderizarRegistros();
};

document.addEventListener("DOMContentLoaded", inicializarFiltros);
document.getElementById("volver-menu").addEventListener("click", (event) => {
  event.preventDefault();
  window.location.href = "../index.php";
});
