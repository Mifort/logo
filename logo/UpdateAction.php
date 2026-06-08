<?php

namespace cp\modules\adm\controllers\actions\content\logo;

use cp\modules\adm\models\logo\LogoForm;
use src\Component\Logo\LogoApp;
use Yii;
use yii\base\Action;
use yii\base\Exception;
use yii\web\NotFoundHttpException;

/**
 * Action обновления логотипа
 */
class UpdateAction extends Action
{
    /**
     * @throws Exception
     */
    public function run($site = LogoApp::LOGO_SITE_PH): string
    {
        if (!isset(LogoApp::LOGO_SITE[$site])) {
            Yii::error([
                'msg' => "Такого сайта не существует",
                'site' => $site,
            ], __CLASS__);

            throw new NotFoundHttpException('Такого сайта не существует');
        }

        $model = $this->findModel($site);

        if (!$model) {
            $model = new LogoForm();
            $model->site = $site;
        }

        if (
            $this->controller->request->isPost &&
            $model->load($this->controller->request->post()) &&
            $model->upload() &&
            $model->save()
        ) {
            Yii::$app->session->setFlash('success', 'Логотип для сайта успешно обновлен');
        }

        return $this->controller->render('logo/update', [
            'model' => $model,
            'site' => $site,
        ]);
    }

    /**
     * @param string $site
     * @return LogoForm|null
     */
    protected function findModel(string $site): ?LogoForm
    {
        return LogoForm::findOne(['site' => $site]);
    }
}
