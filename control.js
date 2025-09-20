let ws;

// Iniciar conexión WebSocket
function iniciarWebSocket() {
    ws = new WebSocket("ws://localhost:6789");

    ws.onopen = () => {
        console.log("Conectado al servidor WebSocket");
    };

    ws.onmessage = (event) => {
        document.getElementById("estado").textContent = event.data;
    };

    ws.onerror = (error) => {
        console.error("Error de WebSocket:", error);
        alert("No se pudo conectar al servidor WebSocket");
    };

    ws.onclose = () => {
        console.warn("WebSocket cerrado");
    };
}
// Función para controlar el ventilador
function controlVentilador(estado) {
    // Enviar por WebSocket si está conectado
    if (ws && ws.readyState === WebSocket.OPEN) {
        ws.send(estado);
    } else {
        console.warn("WebSocket no está conectado, usando HTTP fetch...");

        // Si WebSocket no está disponible, usar HTTP fetch
        fetch(`http://192.168.1.100/control?ventilador=${estado}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById("estado").innerText = estado === "ON" ? "Encendido" : "Apagado";
                console.log(data);
            })
            .catch(error => console.error("Error:", error));
    }
}

// Mostrar sección de control al cargar la página
window.onload = function() {
    iniciarWebSocket(); // WebSocket
    mostrarSeccion('control'); // Sección
};
// Enviar horario de encendido y apagado por WebSocket
document.getElementById("formHorario").addEventListener("submit", function(event) {
    event.preventDefault();

    const horaOn = document.getElementById("horaEncendido").value;
    const horaOff = document.getElementById("horaApagado").value;

    if (!horaOn || !horaOff) {
        alert("Debes ingresar ambas horas.");
        return;
    }

    const horario = {
        tipo: "HORARIO",
        encender: horaOn,
        apagar: horaOff
    };

    if (ws && ws.readyState === WebSocket.OPEN) {
        ws.send(JSON.stringify(horario));
        document.getElementById("estadoHorario").textContent = "✅ Horario enviado correctamente.";
    } else {
        alert("❌ WebSocket no conectado.");
    }
});





