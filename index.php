<?php require_once('inc/header.php'); ?>
                                <?php include "core/function.php"?>
<?php showMessages()?>
<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">With this shop hompeage template</p>
        </div>
    </div>
</header>
<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

            <!-- Product 1 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Fancy Product</h5>
                            $40.00 - $80.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="101">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Special Item</h5>
                            <span class="text-muted text-decoration-line-through">$20.00</span>
                            $18.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="102">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Sale Item</h5>
                            <span class="text-muted text-decoration-line-through">$50.00</span>
                            $25.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="103">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Popular Item</h5>
                            $40.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="104">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Product 5 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Popular Item</h5>
                            $50.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="105">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Product 6 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Sale Item</h5>
                            $60.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="106">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Product 7 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">special Item</h5>
                            $93.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="107">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Product 8 -->
            <div class="col mb-5">
                <div class="card h-100">
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder">Popular Item</h5>
                            $38.00
                        </div>
                    </div>
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <form method="post" action="handlers/cart_handler.php">
                                <input type="hidden" name="product_id" value="108">
                                <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once('inc/footer.php'); ?>
