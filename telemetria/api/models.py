from django.db import models


class Vehicle(models.Model):
    license_plate = models.CharField(unique=True, max_length=10)
    km = models.FloatField()

    updated_at = models.DateTimeField(auto_now=True)
    created_at = models.DateTimeField(auto_now_add=True)


class VehicleMeasurement(models.Model):
    vehicle = models.ForeignKey("Vehicle", on_delete=models.CASCADE)
    km = models.FloatField()
    reading_date = models.DateTimeField()

    created_at = models.DateTimeField(auto_now=True)


class VehicleRawMeasurement(models.Model):
    class MeasurementType(models.IntegerChoices):
        TELEMETRY = 1, "Telemetría"
        GPS = 2, "gps"

    license_plate = models.CharField(max_length=8, db_index=True)

    km = models.FloatField()

    measurement_type = models.IntegerField(choices=MeasurementType.choices)

    reading_date = models.DateTimeField(db_index=True)
    readed_at = models.DateTimeField()


class VehicleRawGPSMeasurement(models.Model):
    license_plate = models.CharField(max_length=8, db_index=True)
    km = models.FloatField()

    reading_date = models.DateTimeField(db_index=True)
    readed_at = models.DateTimeField()


class VehicleFactor(models.Model):
    class MeasurementType(models.IntegerChoices):
        NONE = 0, "Ninguno"
        TELEMETRY = 1, "Telemetría"
        GPS = 2, "gps"

    license_plate = models.CharField(unique=True, db_index=True, max_length=10)
    factor = models.FloatField()

    measurement_type = models.IntegerField(choices=MeasurementType.choices)

    updated_at = models.DateTimeField(auto_now=True)
    created_at = models.DateTimeField(auto_now_add=True)

