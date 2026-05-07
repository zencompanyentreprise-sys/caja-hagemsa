from rest_framework import serializers
from api.models import Vehicle, VehicleRawMeasurement


class VehicleSerializer(serializers.ModelSerializer):
    class Meta:
        model = Vehicle
        fields = ["id", "license_plate", "km", "updated_at"]


class VehicleMeasurementSerializer(serializers.ModelSerializer):
    class Meta:
        model = VehicleRawMeasurement
        fields = ["id", "license_plate", "km", "reading_date", "readed_at"]
