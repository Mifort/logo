<?php

namespace src\Component\Logo;

use src\Component\Logo\Repository\LogoRepository;
use src\Component\Logo\Domain\Entity\LogoEntity;

/**
 * Фасад для компонента логотип для сайта
 */
class LogoApp
{
    public const FILE_DIRECTORY = '/logo';
    public const LOGO_SITE_PH = 'ph';
    public const LOGO_SITE_DOCTOR = 'doctor';
    public const IMAGE_TYPE = ['desktop', 'tablet', 'mobile'];
    public const LOGO_SITE = [
        self::LOGO_SITE_PH => 'ФЗ',
        self::LOGO_SITE_DOCTOR => 'МЗ',
    ];


    /**
     * @return LogoEntity|null
     */
    public static function getLogoPh(): ?LogoEntity
    {
        return  (new LogoRepository())->findOne(self::LOGO_SITE_PH);
    }
}
