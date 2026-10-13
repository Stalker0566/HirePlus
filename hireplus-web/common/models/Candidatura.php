<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "candidatura".
 *
 * @property int $id
 * @property int $vaga_id
 * @property int $user_id
 * @property string|null $cv_file
 * @property string $status_etapa
 * @property string $data_submissao
 *
 * @property User $user
 * @property Vaga $vaga
 */
class Candidatura extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'candidatura';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cv_file'], 'default', 'value' => null],
            [['status_etapa'], 'default', 'value' => 'Novo'],
            [['vaga_id', 'user_id'], 'required'],
            [['vaga_id', 'user_id'], 'integer'],
            [['data_submissao'], 'safe'],
            [['cv_file'], 'string', 'max' => 255],
            [['status_etapa'], 'string', 'max' => 50],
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
            'vaga_id' => 'Vaga ID',
            'user_id' => 'User ID',
            'cv_file' => 'Cv File',
            'status_etapa' => 'Status Etapa',
            'data_submissao' => 'Data Submissao',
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
