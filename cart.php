<?php
session_start();
?>
<?php require_once('inc/header.php'); ?>
<?php $products =
    [
        '101' => ['name' => 'Fancy Product', 'price' => 40.00],
        '102' => ['name' => 'Special Item', 'price' => 18.00],
        '103' => ['name' => 'Sale Item', 'price' => 25.00],
        '104' => ['name' => 'Popular Item', 'price' => 40.00],
        '105' => ['name' => 'Popular Item', 'price' => 50.00],
        '106' => ['name' => 'Sale Item', 'price' => 60.00],
        '107' => ['name' => 'Popular Item', 'price' => 93.00],
        '108' => ['name' => 'Popular Item', 'price' => 38.00],
    ];
$totalPrice = 0; ?> <header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Your Cart</h1>
        </div>
    </div>
</header>
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12"> <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody> <?php $itemNumber = 0; ?>
                            <?php foreach ($_SESSION['cart'] as $productId => $quantity):
                                            if (isset($products[$productId])):
                                                $product = $products[$productId];
                                                $itemTotal = $product['price'] * $quantity;
                                                $totalPrice += $itemTotal;
                            ?> <tr>
                                        <td><?php echo $itemNumber++; ?></td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <form method="post" action="handlers/update_handler.php">
                                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                                <input type="number" name="quantity" value="<?php echo $quantity; ?>">
                                                <button type="submit" class="btn btn-sm btn-primary mt-1">Update</button>
                                            </form>

                                        </td>

                                        <td>$<?php echo number_format($itemTotal, 2); ?></td>
                                        <td>
                                            <a href="handlers/delete_handler.php?id=<?php echo $productId; ?>"
                                                class="btn btn-danger">

                                                Delete
                                            </a>
                                        </td>

                                    </tr> <?php endif; ?> <?php endforeach; ?> <tr>
                                <td colspan="4" class="text-end"><strong>Total Price</strong></td>
                                <td>
                                    <h3>$<?php echo number_format($totalPrice, 2); ?></h3>
                                </td>
                                <td><a href="checkout.php" class="btn btn-primary">Checkout</a></td>
                            </tr>
                        </tbody>
                    </table> <?php else: ?> <div class="alert alert-info text-center">Your cart is empty.</div> <?php endif; ?>
            </div>
        </div>
    </div>
</section> <?php require_once('inc/footer.php'); ?>