<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id_order
 * @property string $timestamp_order
 * @property string $adress_user
 * @property int $id_product
 * @property int $count_product
 * @property int $id_user
 * @property string $description_order
 * @property string $status_order
 * @property string|null $reason_order
 *
 * @property Product $product
 * @property User $user
 */
class Order extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status_order'], 'default', 'value' => 'Новый'],
            [['timestamp_order'], 'safe'],
            [['adress_user', 'id_product', 'count_product', 'id_user', 'description_order'], 'required'],
            [['id_product', 'count_product', 'id_user'], 'integer'],
            [['status_order', 'reason_order'], 'string'],
            [['adress_user', 'description_order', 'reason_order'], 'string', 'max' => 255],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
            [['id_product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['id_product' => 'id_product']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_order' => 'Id Order',
            'timestamp_order' => 'Время заказа',
            'adress_user' => 'Адрес заказчика',
            'id_product' => 'Продукт',
            'count_product' => 'Количество',
            'id_user' => 'Id User',
            'description_order' => 'Описание заказа',
            'status_order' => 'Статус',
            'reason_order' => 'Причина отклонения',
        ];
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id_product' => 'id_product']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'id_user']);
    }

}
