<?php

namespace cp\modules\adm\models\logo;

use RuntimeException;
use src\Component\Logo\LogoApp;
use src\Component\Logo\Model\Logo;
use src\Component\Logo\Service\LogoService;
use Yii;
use yii\base\Exception;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class LogoForm extends Logo
{
    /**
     * @var UploadedFile|string|null
     */
    public UploadedFile|string|null $desktopImage = null;
    /**
     * @var UploadedFile|string|null
     */
    public UploadedFile|string|null $tabletImage = null;
    /**
     * @var UploadedFile|string|null
     */
    public UploadedFile|string|null $mobileImage = null;

    /**
     * @return array
     */
    public function rules(): array
    {

        return array_merge(
            parent::rules(),
            [
                [['desktopImage', 'tabletImage', 'mobileImage'], 'safe'],
                [['desktopImage', 'tabletImage', 'mobileImage'], 'file',
                    'skipOnEmpty' => true,
                    'extensions' => 'png,jpg,jpeg',
                ],
                [
                    ['desktopImage', 'tabletImage', 'mobileImage'],
                    'required',
                    'when' => function ($model) {
                        return empty($model->id);
                    },
                    'whenClient' => "function (attribute, value) {
                return !($('#logoform-id').val());
            }"
                ],
            ]
        );
    }

    /**
     * @return array
     */
    public function behaviors(): array
    {
        return [
            [
                'class' => BlameableBehavior::class,
                'updatedByAttribute' => 'updated_by',
                'createdByAttribute' => false,
            ],
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * @return array
     */
    public function attributeLabels(): array
    {
        return ArrayHelper::merge(
            parent::attributeLabels(),
            [
                'desktopImage' => 'Десктоп',
                'tabletImage' => 'Планшет',
                'mobileImage' => 'Мобилка',
            ]
        );
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function upload(): bool
    {
        $this->desktopImage = UploadedFile::getInstance($this, 'desktopImage');
        $this->tabletImage = UploadedFile::getInstance($this, 'tabletImage');
        $this->mobileImage = UploadedFile::getInstance($this, 'mobileImage');

        foreach (LogoApp::IMAGE_TYPE as $imageType) {
            if (!empty($this->{$imageType . 'Image'})) {
                if ($this->validate([$imageType . 'Image'])) {
                    $path = LogoService::getImagePath();
                    FileHelper::createDirectory($path);
                    $hash = (string)(Yii::$app->security->generateRandomString(10));
                    $filename = $hash . '.' . $this->{$imageType . 'Image'}->extension;

                    if ($this->{$imageType . 'Image'}->saveAs("{$path}/{$filename}")) {
                        $this->{$imageType . '_image'} = $filename;
                    } else {
                        Yii::$app->session->addFlash('error', "Не удалось загрузить логотип $imageType");

                        Yii::error([
                            'msg' => "Не удалось загрузить логотип $imageType",
                            'file' =>  $this->{$imageType . '_image'},
                        ], self::class);

                        return false;
                    }
                }
            }
        }

        return true;
    }

    /**
     * @param bool $runValidation
     * @param null $attributeNames
     * @return bool
     */
    public function save($runValidation = true, $attributeNames = null): bool
    {
        if (!$this->validate($this->attributes())) {
            return false;
        }

        $oldAttributes = $this->getOldAttributes();

        if (!parent::save(false, $this->attributes())) {
            Yii::error([
                'msg' => "Не удалось сохранить данные логотипа в таблицу 'logos'",
                'file' => $this,
                'errors' => $this->getErrors(),
            ], __CLASS__);

            throw new RuntimeException('Ошибка сохранения данных логотипа в таблицу "logos"');
        }

        // Удаляем старые файлы
        $this->deleteImageFiles($oldAttributes, $this->getAttributes());

        return true;
    }

    /**
     * @param $image
     * @return string|null
     */
    public function getPictureUrl($image): ?string
    {
        if (empty($image)) {
            return null;
        }

        return (new LogoService())->getImageUrl($image);
    }

    /**
     * @param array $oldAttributes
     * @param array $newAttributes
     * @return void
     */
    public function deleteImageFiles(array $oldAttributes, array $newAttributes): void
    {
        foreach (LogoApp::IMAGE_TYPE as $imageType) {
            if (!empty($oldAttributes[$imageType . '_image']) && $oldAttributes[$imageType . '_image'] != $newAttributes[$imageType . '_image']) {
                $filePath = LogoService::getImagePath() . '/' . $oldAttributes[$imageType . '_image'];

                try {
                    FileHelper::unlink($filePath);
                } catch (\Exception $e) {
                    Yii::error([
                        'msg' => 'Ошибка удаления файла логотипа для сайта',
                        'error' => $e->getMessage(),
                        'file' => $filePath,
                    ], __CLASS__);
                }
            }
        }
    }
}
