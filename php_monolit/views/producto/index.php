<section class="page-heading">
    <div>
        <p class="eyebrow">Tu inventario</p>
        <h1>Productos</h1>
        <p class="muted">Consulta y administra los artículos de tu catálogo.</p>
    </div>
    <a class="button" href="/products/create">Añadir producto</a>
</section>

<section class="panel" aria-labelledby="product-list-heading">
    <div class="panel-heading">
        <h2 id="product-list-heading">Catálogo</h2>
        <label class="search-field">
            <span class="visually-hidden">Buscar productos</span>
            <input type="search" data-product-search placeholder="Buscar por nombre o categoría">
        </label>
    </div>
    <?php if ($products === []): ?>
        <p class="empty-state">Todavía no hay productos. Añade el primero para comenzar.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Precio</th>
                        <th scope="col"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody data-product-list>
                    <?php foreach ($products as $product): ?>
                        <tr data-product-row>
                            <td data-label="Producto">
                                <span class="product-name"><?= $this->escape($product["nombre"]) ?></span>
                                <span class="product-id">ID <?= $this->escape($product["id"]) ?></span>
                            </td>
                            <td data-label="Categoría"><?= $this->escape($product["categoria"]) ?></td>
                            <td data-label="Precio" class="price">$<?= $this->escape(number_format((float) $product["precio"], 2)) ?></td>
                            <td data-label="Acciones">
                                <div class="actions">
                                    <a class="text-link" href="/products/edit/<?= $this->escape($product["id"]) ?>">Editar</a>
                                    <form method="post" action="/products/delete/<?= $this->escape($product["id"]) ?>" data-confirm="¿Seguro que quieres eliminar este producto?">
                                        <input type="hidden" name="_csrf_token" value="<?= $this->escape($csrfToken) ?>">
                                        <button class="text-button text-danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="search-empty" data-search-empty hidden>No hay productos que coincidan con la búsqueda.</p>
    <?php endif; ?>
</section>
