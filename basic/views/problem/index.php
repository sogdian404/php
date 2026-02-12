<?php

use app\models\Problem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProblemSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Support Tickets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="problem-index">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('Create New Ticket', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel'  => $searchModel,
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
                        'attribute' => 'id_user',
                        'value' => 'user.fio_user',
                        'label' => 'User'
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
                        'class' => ActionColumn::class,
                        'template' => '{view} {cancel} {solve}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="bi bi-eye"></i> View', $url, ['class' => 'btn btn-sm btn-info']);
                            },
                            'cancel' => function ($url, $model) {
                                if ($model->status_problem === 'New') {
                                    return Html::a(
                                        '<i class="bi bi-x"></i> Reject',
                                        ['/order/cancel', 'id_problem' => $model->id_problem],
                                        ['class' => 'btn btn-sm btn-danger']
                                    );
                                }
                                return null;
                            },
                            'solve' => function ($url, $model) {
                                if ($model->status_problem === 'New') {
                                    return Html::a(
                                        '<i class="bi bi-check"></i> Resolve',
                                        ['/order/solve', 'id_problem' => $model->id_problem],
                                        ['class' => 'btn btn-sm btn-success']
                                    );
                                }
                                return null;
                            },
                        ],
                        'urlCreator' => function ($action, Problem $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id_problem' => $model->id_problem]);
                        },
                    ],
                ],
            ]); ?>
        </div>
    </div>

</div>
