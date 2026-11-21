<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Order Details</h2>
        <p class="text-muted mb-0">Order #O001 for Anna Jibbs</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <strong>Order Date</strong><br>
                2026-10-03
            </div>
            <div class="col-md-4">
                <strong>Staff</strong><br>
                Ammar Todd
            </div>
            <div class="col-md-4">
                <strong>Customer</strong><br>
                Anna Jibbs
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">
            <i class="bi bi-cart-plus text-primary me-2"></i>
            Add Product
        </h5>

        <hr>

        <form action="" method="post" class="needs-validation" novalidate>
            <input type="hidden" name="order_num" value="O001">

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="product_num" class="form-label">
                        Product
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <select name="product_num" id="product_num"
                            class="form-select" required>
                        <option value="">Select Product</option>

                        <option value="R001">
                            Classic Hooded Raincoat - Yellow (Stock = 15)
                        </option>
                        <option value="R002">
                            Classic Hooded Raincoat - Black (Stock = 12)
                        </option>
                        <option value="R003">
                            Urban Parka Raincoat - Grey (Stock = 10)
                        </option>
                        <option value="R004">
                            Urban Parka Raincoat - Blue (Stock = 8)
                        </option>
                        <option value="R005">
                            Fluffy Hood Parka - Black (Stock = 6)
                        </option>
                        <option value="R006">
                            Fluffy Hood Parka - Yellow (Stock = 7)
                        </option>
                        <option value="R007">
                            Waterproof Poncho - Black (Stock = 20)
                        </option>
                        <option value="R008">
                            Waterproof Poncho - Yellow (Stock = 18)
                        </option>
                        <option value="R009">
                            Waterproof Poncho - Grey (Stock = 12)
                        </option>
                        <option value="R010">
                            Waterproof Poncho - Blue (Stock = 14)
                        </option>
                        <option value="R011">
                            Monsoon Trench Raincoat - Black (Stock = 5)
                        </option>
                        <option value="R012">
                            Monsoon Trench Raincoat - Grey (Stock = 4)
                        </option>
                        <option value="R013">
                            Monsoon Trench Raincoat - Khaki (Stock = 9)
                        </option>
                        <option value="R014">
                            Kids Storm Shell Jacket - Black (Stock = 16)
                        </option>
                        <option value="R015">
                            Kids Storm Shell Jacket - Red (Stock = 13)
                        </option>
                        <option value="R016">
                            Kids Storm Shell Jacket - Blue (Stock = 11)
                        </option>
                        <option value="R017">
                            Kids Storm Shell Jacket - Yellow (Stock = 10)
                        </option>
                        <option value="R018">
                            Technical Windbreaker - Grey (Stock = 14)
                        </option>
                        <option value="R019">
                            Technical Windbreaker - Black (Stock = 6)
                        </option>
                        <option value="R020">
                            Technical Windbreaker - Blue (Stock = 9)
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="quantity" class="form-label">
                        Quantity
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <input name="quantity" id="quantity"
                           type="number" class="form-control"
                           min="1" value="1" required>
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <button type="submit" name="add_product" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Add Product
            </button>

            <a href="orders.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
                <i class="bi bi-table text-primary me-2"></i>
                Products in Order
            </h5>

            <a href="invoice.php" class="btn btn-success">
                <i class="bi bi-receipt me-1"></i>
                View Invoice
            </a>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Fluffy Hood Parka - Black</td>
                        <td>RM 189.00</td>
                        <td>2</td>
                        <td>RM 378.00</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>Waterproof Poncho - Yellow</td>
                        <td>RM 69.90</td>
                        <td>1</td>
                        <td>RM 69.90</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="#" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Grand Total</th>
                        <th>RM 447.90</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="orders.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Orders
        </a>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>