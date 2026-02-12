<?php

use app\models\Problem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProblemSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'My Support Tickets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="problem-index">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('Новый тикет', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['width' => '50px']],

                    [
                        'attribute' => 'name_problem',
                        'label' => 'Title'
                    ],
                    [
                        'attribute' => 'id_category',
                        'value' => 'category.name_category',
                        'label' => 'Category'
                    ],
                    [
                        'attribute' => 'timestamp_problem',
                        'format' => ['date', 'php:M d, Y H:i'],
                        'label' => 'Created'
                    ],
                    [
                        'attribute' => 'status_problem',
                        'format' => 'raw',
                        'label' => 'Status',
                        'value' => function($model) {
                            $statusClass = 'secondary';
                            if ($model->status_problem === 'New') $statusClass = 'primary';
                            elseif ($model->status_problem === 'In Progress') $statusClass = 'warning';
                            elseif ($model->status_problem === 'Resolved') $statusClass = 'success';
                            elseif ($model->status_problem === 'Cancelled') $statusClass = 'danger';
                            return '<span class="badge bg-' . $statusClass . '">' . $model->status_problem . '</span>';
                        }
                    ],
                    [
                        'class' => ActionColumn::className(),
                        'template' => '{view} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="bi bi-eye"></i> View', $url, ['class' => 'btn btn-sm btn-info']);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="bi bi-trash"></i> Delete', $url, [
                                    'class' => 'btn btn-sm btn-danger',
                                    'data-confirm' => 'Are you sure?',
                                    'data-method' => 'post'
                                ]);
                            }
                        ],
                        'urlCreator' => function ($action, Problem $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id_problem' => $model->id_problem]);
                         }
                    ],
                ],
            ]); ?>
        </div>
    </div>

</div>
