(function () {
  const displayEl = document.getElementById("raffle-display");
  const btnGanador = document.getElementById("btn-ganador");
  const statusEl = document.getElementById("raffle-status");
  const ganador1El = document.getElementById("ganador-1");
  const ganador2El = document.getElementById("ganador-2");
  const ganador3El = document.getElementById("ganador-3");
  const info1El = document.getElementById("info-1");
  const info2El = document.getElementById("info-2");
  const info3El = document.getElementById("info-3");

  if (!displayEl || !btnGanador || !statusEl) {
    return;
  }

  let boletosDisponibles = [];
  let ganadores = {
    1: null,
    2: null,
    3: null,
  };
  let etapaActual = 3; // 3er lugar primero
  let animInterval = null;
  let animando = false;

  async function cargarNumerosPagados() {
    statusEl.textContent = "Cargando boletos pagados...";
    try {
      const res = await fetch("https://www.rifaslapaz.com/rifa/numerosPagados");
      if (!res.ok) throw new Error("HTTP " + res.status);
      const data = await res.json();
      if (!Array.isArray(data.boletos) || data.boletos.length === 0) {
        statusEl.textContent =
          "No hay boletos pagados disponibles para el sorteo.";
        btnGanador.disabled = true;
        return;
      }
      boletosDisponibles = data.boletos.map((b) => {
        const numero = String(b.numero || "").replace(/\D/g, "").padStart(5, "0");
        return {
          numero,
          nombre: b.nombre_completo || "",
          telefono: b.telefono || "",
        };
      });
      statusEl.textContent = "Preparado para seleccionar el 3er lugar.";
      btnGanador.disabled = false;
    } catch (e) {
      console.error("Error al cargar números pagados", e);
      statusEl.textContent =
        "Error al cargar boletos pagados. Intenta recargar la página.";
      btnGanador.disabled = true;
    }
  }

  function numeroAleatorioDeLista(lista) {
    if (!lista.length) return null;
    const idx = Math.floor(Math.random() * lista.length);
    return {
      valor: lista[idx],
      indice: idx,
    };
  }

  function actualizarTextoBoton() {
    if (etapaActual === 3) {
      btnGanador.textContent = "Obtener ganador 3er lugar";
    } else if (etapaActual === 2) {
      btnGanador.textContent = "Obtener ganador 2do lugar";
    } else if (etapaActual === 1) {
      btnGanador.textContent = "Obtener ganador 1er lugar";
    } else {
      btnGanador.textContent = "Sorteo finalizado";
    }
  }

  function mostrarNumeroEnDisplay(num) {
    const n = ("" + num).replace(/\D/g, "");
    const padded = n === "" ? "00000" : n.padStart(5, "0");
    displayEl.textContent = padded;
  }

  function iniciarAnimacionCasino() {
    animando = true;
    btnGanador.disabled = true;
    statusEl.textContent =
      "Girando para el " +
      (etapaActual === 3 ? "3er" : etapaActual === 2 ? "2do" : "1er") +
      " lugar...";

    if (animInterval) clearInterval(animInterval);

    animInterval = setInterval(() => {
      // Mostrar números aleatorios tipo casino, usando la lista real si existe
      if (boletosDisponibles.length > 0) {
        const tmp = numeroAleatorioDeLista(boletosDisponibles);
        if (tmp && tmp.valor) {
          mostrarNumeroEnDisplay(tmp.valor.numero);
        } else {
          // fallback: número totalmente aleatorio
          const rnd = Math.floor(Math.random() * 100000)
            .toString()
            .padStart(5, "0");
          mostrarNumeroEnDisplay(rnd);
        }
      } else {
        const rnd = Math.floor(Math.random() * 100000)
          .toString()
          .padStart(5, "0");
        mostrarNumeroEnDisplay(rnd);
      }
    }, 80);
  }

  function detenerAnimacionYElegirGanador() {
    if (!animando) return;
    if (animInterval) {
      clearInterval(animInterval);
      animInterval = null;
    }

    const elegido = numeroAleatorioDeLista(boletosDisponibles);
    if (!elegido || !elegido.valor) {
      statusEl.textContent =
        "No hay suficientes boletos para continuar el sorteo.";
      btnGanador.disabled = true;
      animando = false;
      return;
    }

    // Mostrar ganador final
    mostrarNumeroEnDisplay(elegido.valor.numero);

    // Texto de información del boleto
    const infoTexto = (elegido.valor.nombre || "Sin nombre") +
      (elegido.valor.telefono ? " - " + elegido.valor.telefono : "");

    // Guardar y mostrar en la tabla según la etapa
    ganadores[etapaActual] = elegido.valor;
    if (etapaActual === 3) {
      if (ganador3El) ganador3El.textContent = elegido.valor.numero;
      if (info3El) info3El.textContent = infoTexto;
    } else if (etapaActual === 2) {
      if (ganador2El) ganador2El.textContent = elegido.valor.numero;
      if (info2El) info2El.textContent = infoTexto;
    } else if (etapaActual === 1) {
      if (ganador1El) ganador1El.textContent = elegido.valor.numero;
      if (info1El) info1El.textContent = infoTexto;
    }

    // Eliminar de la lista para que no vuelva a salir
    if (typeof elegido.indice === "number") {
      boletosDisponibles.splice(elegido.indice, 1);
    }

    // Pasar a la siguiente etapa
    if (etapaActual === 3) {
      etapaActual = 2;
      statusEl.textContent =
        "Ganador 3er lugar: " +
          elegido.valor.numero +
          ". Ahora puedes obtener el 2do lugar.";
    } else if (etapaActual === 2) {
      etapaActual = 1;
      statusEl.textContent =
        "Ganador 2do lugar: " +
          elegido.valor.numero +
          ". Ahora puedes obtener el 1er lugar.";
    } else {
      etapaActual = 0;
      statusEl.textContent =
        "Ganador 1er lugar: " + elegido.valor.numero + ". Sorteo finalizado.";
    }

    actualizarTextoBoton();

    // Habilitar botón solo si aún hay etapas pendientes y boletos disponibles
    if (etapaActual > 0 && boletosDisponibles.length > 0) {
      btnGanador.disabled = false;
    } else {
      btnGanador.disabled = true;
    }

    animando = false;
  }

  btnGanador.addEventListener("click", () => {
    if (animando) return;
    if (etapaActual <= 0) return;
    if (!boletosDisponibles.length) {
      statusEl.textContent = "No hay boletos disponibles para el sorteo.";
      btnGanador.disabled = true;
      return;
    }

    // Iniciar animación y detenerla luego de unos segundos
    iniciarAnimacionCasino();
    const duracionMs = 4000 + Math.random() * 3000; // 4 a 7 segundos
    setTimeout(detenerAnimacionYElegirGanador, duracionMs);
  });

  // Cargar datos al iniciar
  btnGanador.disabled = true;
  actualizarTextoBoton();
  cargarNumerosPagados();
})();
