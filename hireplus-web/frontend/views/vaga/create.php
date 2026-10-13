<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Vaga $model */

$this->title = 'Create Vaga';
$this->params['breadcrumbs'][] = ['label' => 'Vagas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vaga-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
