from django.urls import path
from api.views import get_vehicle_info, get_vehicle_detail, get_vehicle_last_measurement, services

urlpatterns = [
    path('vehicles', get_vehicle_info, name='odometer'),
    path('vehicles/<str:plate>', get_vehicle_detail, name='detail'),
    path('vehicles/<str:plate>/measurement', get_vehicle_last_measurement, name='detail'),
    path('services/<str:service_type>', services, name='service_type')
]