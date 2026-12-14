# Taller MAU

Estimado/a **{{ $invoice->client->name }}**:

Reciba un cordial saludo de parte de Taller MAU.

Le informamos que su factura por los servicios realizados a su vehículo ha sido generada correctamente.

**Información de la factura**

- Número de factura: {{ $invoice->invoice_id }}
- Fecha de emisión: {{ $invoice->invoice_date->format('d/m/Y') }}

Adjuntamos a este correo el documento correspondiente a su factura para que pueda descargarlo y conservarlo.

Agradecemos su confianza en Taller MAU y esperamos poder atenderle nuevamente.

Atentamente,

**Taller MAU**
Servicio y mantenimiento automotriz.

*Este es un mensaje automático. Por favor, no responda directamente a este correo.*

*Para cualquier reclamo tiene un mes de garantia, por favor presentar esta factura sea digital o impresa,
de lo contrario no se podra hacer valido el reclamo.*

*Todos nuestros productos ya cuentan con el IVA incluido, por lo que no se realizara ningun tipo de devolucion de
dinero, solo se cambiara el producto por otro del mismo valor o superior pagando la diferencia.*
