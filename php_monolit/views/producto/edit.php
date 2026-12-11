<section class="form-page">
    <a class="back-link" href="/products">← Volver a productos</a>
    <div class="form-heading">
        <p class="eyebrow">Catálogo</p>
        <h1>Editar producto</h1>
        <p class="muted">Actualiza la información del artículo.</p>
    </div>
    <?php if (!empty($error)): ?>
        <p class="alert" role="alert"><?= $this->escape($error) ?></p>
    <?php endif; ?>
    <form class="panel product-form" method="post" action="/products/update/<?= $this->escape($product["id"]) ?>">
        <input type="hidden" name="_csrf_token" value="<?= $this->escape($csrfToken) ?>">
        <label for="nombre">Nombre</label>
        <input id="nombre" type="text" name="nombre" maxlength="250" value="<?= $this->escape($old["nombre"] ?? $product["nombre"]) ?>" required>
        <label for="precio">Precio</label>
        <div class="input-with-prefix">
            <span aria-hidden="true">$</span>
            <input id="precio" type="number" name="precio" min="0.01" max="99999999.99" step="0.01" inputmode="decimal" value="<?= $this->escape($old["precio"] ?? $product["precio"]) ?>" required>
        </div>
        <label for="categoria">Categoría</label>
        <input id="categoria" type="text" name="categoria" maxlength="250" value="<?= $this->escape($old["categoria"] ?? $product["categoria"]) ?>" required>
        <div class="form-actions">
            <a class="button button-secondary" href="/products">Cancelar</a>
            <button class="button" type="submit">Guardar cambios</button>
        </div>
    </form>
</section>
