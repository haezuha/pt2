<?php
ob_start();
?>
 
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>
 
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>
 
        <hr>
 
        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
                <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?php echo htmlspecialchars($aproduct['fld_product_num']); ?>">
                <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID"
                    value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : ''; ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name"
                    value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : ''; ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price"
                    value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : ''; ?>" required min="0" step="0.01">
                </div>
                
                <div class="col-md-3">
                <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                <?php
                $brands = ['Cervelo', 'Geometric', 'Tecc', 'Nosh'];
                $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                ?>
                <select name="product_brand" id="brand" class="form-select" required>
                    <option value="">Select Brand</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                    <?php endforeach; ?>
                </select>
                </div>
 
                <div class="col-md-3">
                    <label for="strap_theme" class="form-label">Strap Theme <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    // Array of values and their display names
                    $themes = [
                        'army' => 'army camo',
                        'black' => 'black',
                        'blue_camo' => 'blue camo',
                        'denim' => 'denim',
                        'lining' => 'lining',
                        'matcha' => 'matcha',
                        'og' => 'og',
                        'pink' => 'pink',
                        'red' => 'red',
                        'yellow' => 'yellow'
                    ];
                    $selectedTheme = $aproduct['fld_strap_theme'] ?? ''; 
                    ?>
                    <select name="strap_theme" id="strap_theme" class="form-select" required>
                        <option value="">Select Theme</option>
                        <?php foreach ($themes as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value) ?>" <?= $selectedTheme === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
 
                <div class="col-md-3">
                    <label for="chalk_option" class="form-label">Chalk Option <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $chalkOptions = [
                        '500g_chalk' => '500g Chalk',
                        '600g_chalk' => '600g Chalk',
                        '800ml_liquid' => '800ml Liquid',
                        '1kg_chalk' => '1kg Chalk',
                        '400g_chalk' => '400g Chalk',
                        '200g_ball' => '200g Ball',
                        '20g_tablet' => '20g Tablet',
                        '200g_chalk' => '200g Chalk'
                    ];
                    $selectedChalk = $aproduct['fld_chalk_option'] ?? ''; 
                    ?>
                    <select name="chalk_option" id="chalk_option" class="form-select" required>
                        <option value="">Select Option</option>
                        <?php foreach ($chalkOptions as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value) ?>" <?= $selectedChalk === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                 
                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity"
                    value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : ''; ?>" required min="0" step="1">
                </div>
                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="Enter image filename" value="">


                </div>
            </div>
             
            <hr class="mt-4 mb-3">
             
            <div>

                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button> 
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>
    </div>
</div>
 
<div class="card shadow-sm">
    <div class="card-body">
  
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?php echo count($products); ?></span>
            </div>
        </div>
 
        <hr>
 
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Strap Theme</th>
                        <th>Chalk Option</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
                                    <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
                                    <td>$<?php echo number_format((float)$product['fld_product_price'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
                                    <td><?php echo htmlspecialchars($product['fld_strap_theme'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($product['fld_chalk_option'] ?? ''); ?></td>
                                    <td>
                                        <a href="<?=BASE_URL; ?>productcontroller/edit/<?php echo htmlspecialchars($product['fld_product_num']); ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>" target="_blank" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-image"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>productcontroller/delete/<?= $product['fld_product_num'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No products found</td>
                            </tr>
                        <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
 
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>