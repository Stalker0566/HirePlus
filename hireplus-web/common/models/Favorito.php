<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "favorito".
 *
 * @property int $id
 * @property int $user_id
 * @property int $vaga_id
 *
 * @property User $user
 * @property Vaga $vaga
 */
class Favorito extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'favorito';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'vaga_id'], 'required'],
            [['user_id', 'vaga_id'], 'integer'],
            [['user_id', 'vaga_id'], 'unique', 'targetAttribute' => ['user_id', 'vaga_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['vaga_id'], 'exist', 'skipOnError' => true, 'targetClass' => Vaga::class, 'targetAttribute' => ['vaga_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'vaga_id' => 'Vaga ID',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Vaga]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVaga()
    {
        return $this->hasOne(Vaga::class, ['id' => 'vaga_id']);
    }

}
