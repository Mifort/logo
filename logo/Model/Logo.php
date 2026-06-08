<?php

namespace src\Component\Logo\Model;

use src\Component\Logo\Service\LogoService;
use src\Infrastructure\ORM\AR\Main\Logos;

class Logo extends Logos
{
    public function getPictureUrl($image): ?string
    {
        if (empty($image)) {
            return null;
        }

        return (new LogoService())->getImageUrl($image);
    }
}
