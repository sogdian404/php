<?php

use app\models\Category;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Административная панель';
$this->params['breadcrumbs'][] = $this->title;
?>
<Style>
    .user-index
{
    display: flex; flex-direction: row; flex-wrap: wrap; gap: 20px;
}

    </Style>
    <h1><?= Html::encode($this->title) ?></h1>
<div class="user-index">

    

    <p>
        <?= Html::a('Управление пользователями', ['/user'], ['class' => 'btn btn-success']) ?>
    </p>
    <p>
        <?= Html::a('Управление категории', ['/category'], ['class' => 'btn btn-success']) ?>
    </p>
    <p>
        <?= Html::a('Управление продукцией', ['/product'], ['class' => 'btn btn-success']) ?>
    </p>
    <p>
        <?= Html::a('Управление заказами', ['/order'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

</div>
