from django.shortcuts import render
import json
from api.models import (
    Vehicle,
    VehicleRawMeasurement,
    VehicleRawGPSMeasurement,
    VehicleFactor,
)
from datetime import datetime
from django.http import JsonResponse
from rest_framework.response import Response
from api.serializers import VehicleSerializer, VehicleMeasurementSerializer
from django.views.decorators.csrf import csrf_exempt
import requests
from datetime import timedelta


@csrf_exempt
def get_vehicle_info(request):
    if request.method == "GET":
        vehicles = Vehicle.objects.all()
        serializer = VehicleSerializer(vehicles, many=True)
        return JsonResponse({"vehicles": serializer.data})

    elif request.method == "POST":
        data = json.loads(request.body)

        vehicle = Vehicle.objects.create(
            license_plate=data.get("licensePlate"),
            km=data.get("km"),
        )
        return JsonResponse(
            {"message": "Vehicle created successfully", "vehicle_id": vehicle.id}
        )


@csrf_exempt
def get_vehicle_detail(request, plate):
    try:
        vehicle = Vehicle.objects.get(license_plate=plate)
        return JsonResponse(VehicleSerializer(vehicle).data)
    except Vehicle.DoesNotExist:
        return JsonResponse({"message": "vehicle not found"}, status=404)


@csrf_exempt
def services(request, service_type):
    if request.method == "POST":
        try:
            data = json.loads(request.body)
            headers = {"Content-Type": "application/json"}
            response = requests.post(
                f"http://190.119.55.131:8080/hgapi/{service_type}",
                json=data,
                headers=headers,
            )

            # Set safe=False to allow returning a list
            return JsonResponse(
                response.json(), status=response.status_code, safe=False
            )
        except requests.exceptions.ConnectionError:
            return JsonResponse(
                {
                    "error": "Failed to connect to the external service. Please try again later."
                },
                status=503,
            )
        except requests.exceptions.RequestException as e:
            return JsonResponse({"error": str(e)}, status=500)


@csrf_exempt
def get_vehicle_last_measurement(request, plate):
    today = datetime.now().strftime("%Y-%m-%d %H:%M")
    last_date = request.GET.get("date", today)

    try:
        last_date = datetime.strptime(last_date, "%Y-%m-%d %H:%M")

        lower_bound = (
            last_date - timedelta(minutes=10)
        ).strftime("%Y%m%d%H%M%S")

        upper_bound = (
            last_date + timedelta(minutes=10)
        ).strftime("%Y%m%d%H%M%S")
    except ValueError:
        return JsonResponse(
            {"message": "El parámetro de fecha no está especificado correctamente"},
            status=400,
        )
        
    try:
        url = f"http://190.12.73.84:8083/ws_tracklog/trama_hist.php?placa='{plate}'&fi={lower_bound}&ff={upper_bound}"
        print(url)
        response = requests.get(url) 
        data = response.json()
        
        if not data.get('items'):
            return JsonResponse(
                {"message": "No se encontraron datos"},
                status=404,
            )
            
        values = data.get('items')
        
        return JsonResponse({
            "mesurement": format_to_json(values[0]),
            "type_id": VehicleRawMeasurement.MeasurementType.GPS,
            "type": VehicleRawMeasurement.MeasurementType.GPS.label,
        })
    except Exception as e:
        return JsonResponse({
            "message": "No se pudo conectar al servicio de tracklog",
            },
            status=400
        )
        
    return JsonResponse({"message": "Method not allowed"}, status=405)



def get_vehicle_data(plate: str):
    try:
        vehicle_factor = VehicleFactor.objects.get(license_plate=plate)
        return vehicle_factor
    except VehicleFactor.DoesNotExist:
        return None


def format_to_json(data):
    return {
        "id": data.get('id'),
        "license_plate": data.get('placa'),
        "km": data.get('odometro'),
        "reading_date": f"{data.get('fecha')} {data.get('hora')}",
        "reading_at": f"{data.get('fecha')} {data.get('hora')}",
    }