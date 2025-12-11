# Sistema de Gestión de Renta de Vestidos

Sistema desarrollado en Laravel para gestionar clientes, inventario y rentas de vestidos.

## Diagrama de Base de Datos

```
┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
│    CATEGORIAS   │       │     TALLAS      │       │     COLORES     │
├─────────────────┤       ├─────────────────┤       ├─────────────────┤
│ id              │       │ id              │       │ id              │
│ nombre          │       │ nombre          │       │ nombre          │
│ slug            │       │ descripcion     │       │ codigo_hex      │
│ descripcion     │       │ orden           │       │ activo          │
│ imagen          │       │ activo          │       └────────┬────────┘
│ activo          │       └────────┬────────┘                │
│ orden           │                │                         │
└────────┬────────┘                │                         │
         │                         │                         │
         │         ┌───────────────┴─────────────────────────┘
         │         │
         ▼         ▼
┌─────────────────────────────────────────────────────────────────────┐
│                            VESTIDOS                                  │
├─────────────────────────────────────────────────────────────────────┤
│ id                    │ categoria_id (FK)     │ talla_id (FK)       │
│ codigo (unique)       │ color_id (FK)         │ marca               │
│ nombre                │ precio_renta          │ precio_venta        │
│ descripcion           │ deposito              │ costo_adquisicion   │
│ fecha_adquisicion     │ estado                │ condicion           │
│ caracteristicas (JSON)│ veces_rentado         │ ubicacion           │
│ notas                 │ activo                │ timestamps          │
└─────────────────────────────────────────────────────────────────────┘
         │                                    │
         │                                    │
         ▼                                    ▼
┌─────────────────┐              ┌─────────────────────────────────┐
│ VESTIDO_IMAGENES│              │          MANTENIMIENTOS         │
├─────────────────┤              ├─────────────────────────────────┤
│ id              │              │ id                              │
│ vestido_id (FK) │              │ vestido_id (FK)                 │
│ ruta            │              │ renta_id (FK, nullable)         │
│ nombre_original │              │ usuario_id (FK)                 │
│ es_principal    │              │ tipo                            │
│ orden           │              │ descripcion                     │
└─────────────────┘              │ costo                           │
                                 │ proveedor                       │
                                 │ fecha_inicio / fecha_fin        │
                                 │ estado                          │
                                 └─────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────┐
│                            CLIENTES                                  │
├─────────────────────────────────────────────────────────────────────┤
│ id                    │ nombre                │ apellido_paterno    │
│ apellido_materno      │ email (unique)        │ telefono            │
│ telefono_alternativo  │ direccion             │ ciudad              │
│ codigo_postal         │ fecha_nacimiento      │ identificacion_tipo │
│ identificacion_numero │ notas                 │ activo              │
└─────────────────────────────────────────────────────────────────────┘
         │
         │
         ▼
┌─────────────────────────────────────────────────────────────────────┐
│                            RENTAS                                    │
├─────────────────────────────────────────────────────────────────────┤
│ id                    │ folio (unique)        │ cliente_id (FK)     │
│ vestido_id (FK)       │ usuario_id (FK)       │ fecha_evento        │
│ fecha_entrega         │ fecha_devolucion_esperada                   │
│ fecha_devolucion_real │ precio_renta          │ deposito            │
│ descuento             │ cargo_extra           │ motivo_cargo_extra  │
│ total                 │ estado                │ medidas_cliente     │
│ ajustes_requeridos    │ condicion_entrega     │ condicion_devolucion│
│ notas                 │ timestamps            │ soft_deletes        │
└─────────────────────────────────────────────────────────────────────┘
         │                                    │
         │                                    │
         ▼                                    ▼
┌─────────────────────────┐      ┌─────────────────────────────────┐
│        PAGOS            │      │       RENTA_ACCESORIOS          │
├─────────────────────────┤      ├─────────────────────────────────┤
│ id                      │      │ id                              │
│ renta_id (FK)           │      │ renta_id (FK)                   │
│ usuario_id (FK)         │      │ accesorio_id (FK)               │
│ monto                   │      │ precio                          │
│ tipo                    │      │ incluido                        │
│ metodo_pago             │      └─────────────────────────────────┘
│ referencia              │                    │
│ fecha_pago              │                    ▼
│ notas                   │      ┌─────────────────────────────────┐
└─────────────────────────┘      │         ACCESORIOS              │
                                 ├─────────────────────────────────┤
                                 │ id                              │
                                 │ codigo (unique)                 │
                                 │ nombre                          │
                                 │ descripcion                     │
                                 │ tipo                            │
                                 │ precio_renta                    │
                                 │ deposito                        │
                                 │ estado                          │
                                 │ condicion                       │
                                 │ imagen                          │
                                 │ activo                          │
                                 └─────────────────────────────────┘
```

## Estados del Sistema

### Estados de Vestido
| Estado | Descripción |
|--------|-------------|
| `disponible` | Listo para rentar |
| `rentado` | Actualmente en renta |
| `mantenimiento` | En limpieza o reparación |
| `vendido` | Vendido a cliente |
| `baja` | Dado de baja del inventario |

### Estados de Renta
| Estado | Descripción |
|--------|-------------|
| `reservada` | Reservación inicial |
| `confirmada` | Pago de anticipo recibido |
| `entregada` | Vestido entregado al cliente |
| `devuelta` | Vestido devuelto |
| `cancelada` | Renta cancelada |
| `vencida` | Pasó la fecha de devolución |

### Tipos de Pago
| Tipo | Descripción |
|------|-------------|
| `anticipo` | Pago inicial para confirmar |
| `liquidacion` | Pago del saldo pendiente |
| `deposito` | Depósito de garantía |
| `devolucion_deposito` | Devolución del depósito |

## Instalación

1. Clonar el repositorio
2. Ejecutar `composer install`
3. Copiar `.env.example` a `.env` y configurar base de datos
4. Ejecutar migraciones:
   ```bash
   php artisan migrate
   ```
5. Ejecutar seeders:
   ```bash
   php artisan db:seed --class=CatalogosSeeder
   ```

## Uso de los Modelos

### Buscar vestidos disponibles
```php
// Vestidos disponibles
$vestidos = Vestido::disponibles()->get();

// Buscar por categoría y talla
$vestidos = Vestido::disponibles()
    ->porCategoria($categoriaId)
    ->porTalla($tallaId)
    ->get();

// Verificar disponibilidad en fechas
$disponible = $vestido->estaDisponibleEnFecha($fechaInicio, $fechaFin);
```

### Gestionar rentas
```php
// Crear nueva renta
$renta = Renta::create([
    'cliente_id' => $clienteId,
    'vestido_id' => $vestidoId,
    'fecha_evento' => '2024-06-15',
    'fecha_entrega' => '2024-06-14 10:00:00',
    'fecha_devolucion_esperada' => '2024-06-16 18:00:00',
    'precio_renta' => 2500.00,
    'deposito' => 500.00,
]);

// Flujo de la renta
$renta->confirmar();
$renta->entregar('Vestido en perfectas condiciones');
$renta->devolver('Sin daños');

// Registrar pagos
$renta->registrarPago(500, 'anticipo', 'efectivo');
$renta->registrarPago(2000, 'liquidacion', 'tarjeta', 'REF123456');
```

### Consultas útiles
```php
// Rentas vencidas
$vencidas = Renta::vencidas()->get();

// Próximas devoluciones (3 días)
$proximas = Renta::proximasADevolver(3)->get();

// Pagos del mes
$pagos = Pago::delMes()->ingresos()->sum('monto');

// Clientes con rentas activas
$clientes = Cliente::whereHas('rentas', function($q) {
    $q->activas();
})->get();
```

## Estructura de Archivos

```
├── app/
│   └── Models/
│       ├── Accesorio.php
│       ├── Categoria.php
│       ├── Cliente.php
│       ├── Color.php
│       ├── Mantenimiento.php
│       ├── Pago.php
│       ├── Renta.php
│       ├── Talla.php
│       ├── Vestido.php
│       └── VestidoImagen.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_clientes_table.php
│   │   ├── 2024_01_01_000002_create_categorias_table.php
│   │   ├── 2024_01_01_000003_create_tallas_table.php
│   │   ├── 2024_01_01_000004_create_colores_table.php
│   │   ├── 2024_01_01_000005_create_vestidos_table.php
│   │   ├── 2024_01_01_000006_create_vestido_imagenes_table.php
│   │   ├── 2024_01_01_000007_create_rentas_table.php
│   │   ├── 2024_01_01_000008_create_pagos_table.php
│   │   ├── 2024_01_01_000009_create_mantenimientos_table.php
│   │   └── 2024_01_01_000010_create_accesorios_table.php
│   └── seeders/
│       └── CatalogosSeeder.php
```

## Funcionalidades Principales

- ✅ Gestión completa de clientes
- ✅ Catálogo de vestidos con múltiples imágenes
- ✅ Sistema de categorías, tallas y colores
- ✅ Control de inventario con estados
- ✅ Gestión de rentas con flujo completo
- ✅ Control de pagos y depósitos
- ✅ Historial de mantenimientos
- ✅ Accesorios complementarios
- ✅ Soft deletes para datos críticos
- ✅ Búsquedas y filtros avanzados
