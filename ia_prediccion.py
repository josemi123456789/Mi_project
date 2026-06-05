import requests
from datetime import datetime, timedelta

print("Iniciando IA...")

# 1. CONECTARSE A LARAVEL Y LEER (Ruta GET)
url_get = "http://127.0.0.1:8000/api/historial-demanda"
respuesta = requests.get(url_get)
historial = respuesta.json()['data']

print(f"-> Se leyeron {len(historial)} registros de demanda históricos.")

# 2. EL "CEREBRO": Calcular la predicción
total_vendido = sum(item['quantity'] for item in historial)
promedio = total_vendido / len(historial) if len(historial) > 0 else 0
prediccion_final = int(promedio * 1.10)

print(f"-> Predicción calculada: Se necesitarán {prediccion_final} unidades.")

# 3. ENVIAR EL RESULTADO A LARAVEL (Ruta POST)
url_post = "http://127.0.0.1:8000/api/guardar-prediccion"
fecha_proxima_semana = (datetime.now() + timedelta(days=7)).strftime('%Y-%m-%d')

datos_para_guardar = {
    "product_id": 1, 
    "predicted_quantity": prediccion_final,
    "for_date": fecha_proxima_semana
}

respuesta_post = requests.post(url_post, json=datos_para_guardar)

print("-> Respuesta del sistema Laravel:", respuesta_post.json()['message'])