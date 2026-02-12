<?php

use app\models\Category;
/** @var yii\web\View $this */

$this->title = 'Кондитерская';
?>

<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Каталог наших товаров</h1>
    </div>

    <div class="body-content">
        <div class="product-grid">
            <?php
                foreach($products as $product) {
                    if (!Yii::$app->user->isGuest) {
                        $url = "myorders/create";
                    }
                    else {
                        $url = "#";
                    }
                    if ($product->available_product <= 0) {
                        continue;
                    }
                    
                    // Применяем скидку 15% для пользователей с ролью 2
                    $price = $product->price_product;
                    if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role_user == 2) {
                        $price = round($product->price_product * 0.85, 2);
                        $price = str_replace('.', ',', $price) . ' (скидка 15%)';

                    }
                    echo '
                    <div class="product-card">
                        <h2 class="product-name">' . $product->name_product . '</h2>
                        <p class="product-category">' . Category::findOne(['id_category' => $product->id_category])->name_category . '</p>
                        <p class="product-price">Цена: ' . $price . '</p>
                        <p class="product-stock">В наличии: ' . $product->available_product . '</p>
                        <img class="product-image" src="uploads/' . $product->photo . '" alt="image" loading="lazy">
                        <a class="btn-order" href="' . $url . '">Заказать</a>
                    </div>
                    ';
                }
                ?>
        </div>

    </div>
</div>
