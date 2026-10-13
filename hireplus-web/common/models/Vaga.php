<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "vaga".
 *
 * @property int $id
 * @property string $titulo
 * @property string $descricao
 * @property string $localizacao
 * @property string|null $salario
 * @property int $status
 * @property int $empresa_id
 * @property int $categoria_id
 * @property int $created_at
 *
 * @property Candidatura[] $candidaturas
 * @property Categoria $categoria
 * @property Empresa $empresa
 * @property Favorito[] $favoritos
 * @property User[] $users
 */
class Vaga extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vaga';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['salario'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['titulo', 'descricao', 'localizacao', 'empresa_id', 'categoria_id', 'created_at'], 'required'],
            [['descricao'], 'string'],
            [['status', 'empresa_id', 'categoria_id', 'created_at'], 'integer'],
            [['titulo'], 'string', 'max' => 255],
            [['localizacao'], 'string', 'max' => 100],
            [['salario'], 'string', 'max' => 50],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
            [['empresa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::class, 'targetAttribute' => ['empresa_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Titulo',
            'descricao' => 'Descricao',
            'localizacao' => 'Localizacao',
            'salario' => 'Salario',
            'status' => 'Status',
            'empresa_id' => 'Empresa ID',
            'categoria_id' => 'Categoria ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Candidaturas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCandidaturas()
    {
        return $this->hasMany(Candidatura::class, ['vaga_id' => 'id']);
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id' => 'categoria_id']);
    }

    /**
     * Gets query for [[Empresa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::class, ['id' => 'empresa_id']);
    }

    /**
     * Gets query for [[Favoritos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFavoritos()
    {
        return $this->hasMany(Favorito::class, ['vaga_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])->viaTable('favorito', ['vaga_id' => 'id']);
    }

}
