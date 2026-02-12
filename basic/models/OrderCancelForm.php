<?php

namespace app\models;

use Yii;

class OrderCancelForm extends Order
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['reason_order'], 'required'],
            [['reason_order'], 'string'],
        ];
    }
}