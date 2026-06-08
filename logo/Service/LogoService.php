<?php

namespace src\Component\Logo\Service;

use src\Component\Logo\LogoApp;
use Yii;

class LogoService
{
    public static function getStorageDirectory(): string
    {
        return LogoApp::FILE_DIRECTORY . '/pictures';
    }

    /**
     * Получить путь к хранению картинки
     * @return string
     */
    public static function getImagePath(): string
    {
        return Yii::getAlias('@storage') . self::getStorageDirectory();
    }

    /**
     * Получить URL для картинки
     * @param string $filename
     * @return string
     */
    public function getImageUrl(string $filename): string
    {
        return Yii::getAlias('@storageUrl') . self::getStorageDirectory() . "/{$filename}";
    }
}
