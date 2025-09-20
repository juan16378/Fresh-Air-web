import json
import asyncio
import websockets
import serial
import time



from datetime import datetime

arduino = serial.Serial('COM3', 9600)
time.sleep(2)

horario = {
    "encender": None,
    "apagar": None
}
estado_actual = None  # Para evitar comandos repetidos

# ✅ Manejador de mensajes WebSocket
async def manejar_mensajes(websocket):
    global estado_actual, horario

    async for message in websocket:
        print("Mensaje recibido:", message, "tipo:", type(message))

        try:
            # Intentar interpretar como JSON
            data = json.loads(message)
            print("interpretado como json:", data, "tipo:", type(data))

            if isinstance(data, dict) and data.get("tipo") == "HORARIO":
                horario["encender"] = data.get("encender", "")
                horario["apagar"] = data.get("apagar", "")
                print("✅ Nuevo horario recibido:", horario)

            else:
                print("⚠️ Comando desconocido (dict):", data)

        except json.JSONDecodeError:
            # Si no es JSON, puede ser un string simple
            if message == "ON":
                arduino.write(b'H')
                estado_actual = "ON"
                print("✅ Ventilador encendido manualmente")

            elif message == "OFF":
                arduino.write(b'L')
                estado_actual = "OFF"
                print("✅ Ventilador apagado manualmente")

            else:
                print("⚠️ Comando desconocido (texto plano):", message)

        except Exception as e:
            print("❌ Error procesando mensaje:", e)

# ✅ Verificador que compara hora actual con horario establecido
async def verificar_horario():
    global estado_actual
    while True:
        ahora = datetime.now().strftime("%H:%M")
        print(f"⏰ Hora actual: {ahora} | Encender: {horario['encender']} | Apagar: {horario['apagar']}")

        if horario["encender"] == ahora and estado_actual != "ON":
            arduino.write(b'H')
            estado_actual = "ON"
            print("✅ Encendido automático")

        elif horario["apagar"] == ahora and estado_actual != "OFF":
            arduino.write(b'L')
            estado_actual = "OFF"
            print("✅ Apagado automático")

        await asyncio.sleep(30)

# ✅ Servidor WebSocket principal
async def main():
    async with websockets.serve(manejar_mensajes, "localhost", 6789):
        print("🚀 Servidor WebSocket en ejecución en ws://localhost:6789")
        await verificar_horario()

asyncio.run(main())




