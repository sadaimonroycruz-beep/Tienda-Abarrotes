<div class="container mt-4">
    <h1><i class="fas fa-cash-register"></i> Nueva Venta</h1>

    <form action="<?= BASE_URL ?>/venta/store" method="POST" id="ventaForm">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">Productos</div>
                    <div class="card-body">
                        <table class="table" id="productosTable">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="productosBody">
                                <tr class="fila-producto">
                                    <td>
                                        <select name="producto_id[]" class="form-control producto-select" required>
                                            <option value="">Seleccionar producto</option>
                                            <?php foreach($productos as $prod): ?>
                                            <option value="<?= $prod['id_producto'] ?>" data-precio="<?= $prod['precio'] ?>" data-stock="<?= $prod['stock'] ?>">
                                                <?= htmlspecialchars($prod['nombre']) ?> - $<?= number_format($prod['precio'], 2) ?> (Stock: <?= $prod['stock'] ?>)
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="cantidad[]" class="form-control cantidad" value="1" min="1" required>
                                    </td>
                                    <td><span class="precio">0.00</span></td>
                                    <td><span class="subtotal">0.00</span></td>
                                    <td><button type="button" class="btn btn-danger btn-sm eliminar-fila">X</button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong><span id="total">0.00</span></strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <button type="button" id="agregarProducto" class="btn btn-success"><i class="fas fa-plus"></i> Agregar Producto</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Registrar Venta</button>
            <a href="<?= BASE_URL ?>/venta/index" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function calcularTotales() {
        let total = 0;
        document.querySelectorAll('#productosBody .fila-producto').forEach(row => {
            const select = row.querySelector('.producto-select');
            const cantidad = parseFloat(row.querySelector('.cantidad').value);
            const precio = parseFloat(select.options[select.selectedIndex]?.dataset.precio || 0);
            const subtotal = precio * cantidad;
            row.querySelector('.precio').textContent = '$' + precio.toFixed(2);
            row.querySelector('.subtotal').textContent = '$' + subtotal.toFixed(2);
            total += subtotal;
        });
        document.getElementById('total').textContent = '$' + total.toFixed(2);
    }

    document.getElementById('productosBody').addEventListener('change', calcularTotales);
    document.getElementById('productosBody').addEventListener('input', calcularTotales);

    document.getElementById('agregarProducto').addEventListener('click', function() {
        const original = document.querySelector('#productosBody .fila-producto');
        const clone = original.cloneNode(true);
        clone.querySelectorAll('input').forEach(input => {
            if(input.type === 'number') input.value = 1;
            else input.value = '';
        });
        clone.querySelector('.producto-select').selectedIndex = 0;
        clone.querySelector('.precio').textContent = '0.00';
        clone.querySelector('.subtotal').textContent = '0.00';
        document.getElementById('productosBody').appendChild(clone);
        calcularTotales();
    });

    document.getElementById('productosBody').addEventListener('click', function(e) {
        if(e.target.classList.contains('eliminar-fila')) {
            if(document.querySelectorAll('#productosBody .fila-producto').length > 1) {
                e.target.closest('.fila-producto').remove();
                calcularTotales();
            } else {
                alert('Debe haber al menos un producto');
            }
        }
    });
});
</script>