<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "empresa".
 *
 * @property int $id
 * @property string $nome
 * @property string $nif
 * @property string|null $descricao
 * @property int $user_id
 *
 * @property User $user
 * @property Vaga[] $vagas
 */
class Empresa extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empresa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['nome', 'nif', 'user_id'], 'required'],
            [['descricao'], 'string'],
            [['user_id'], 'integer'],
            [['nome'], 'string', 'max' => 255],
            [['nif'], 'string', 'max' => 9],
            [['nif'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'nif' => 'Nif',
            'descricao' => 'Descricao',
            'user_id' => 'User ID',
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
     * Gets query for [[Vagas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVagas()
    {
        return $this->hasMany(Vaga::class, ['empresa_id' => 'id']);
    }

}
