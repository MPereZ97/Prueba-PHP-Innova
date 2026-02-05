# Prueba-PHP-Innova
Prueba técnica de PHP para Innova Digital Export

## Tarea 1 — Corregir el bug

### 🐛 Bug encontrado

En la clase `PriceCalculator`, el cálculo del total no tenía en cuenta la cantidad de cada item. 

**Línea problemática:**
```php
$total += $item['price'] * 1;
```

El precio se multiplicaba siempre por `1` en lugar de usar `$item['quantity']`, lo que provocaba que solo se sumara el precio unitario de cada producto ignorando las cantidades solicitadas.

### ✅ Solución aplicada

Se modificó la línea para multiplicar correctamente por la cantidad:
```php
$total += $item['price'] * $item['quantity'];
```

**Resultado:**
- Antes: 67.5€ (incorrecto)
- Después: 99€ (correcto para el ejemplo sin descuento adicional)

---

## Tarea 2 — Añadir funcionalidad

### 🆕 Nueva regla de descuento

Se añadió un descuento adicional del 5% que se aplica cuando:
- El subtotal del pedido es mayor a 100€
- El cliente NO es invitado (`isGuest = false`)

### 💻 Implementación
```php
// Guardamos el subtotal antes de aplicar descuentos
$subtotal = $total;

// Aplicamos descuento normal
if ($discount > 0) {
    $total = $total - ($total * ($discount / 100));
}

// Aplicamos descuento adicional si cumple condiciones
if ($subtotal > 100 && !$order->isGuest()) {
    $total = $total - ($total * 0.05);
}
```