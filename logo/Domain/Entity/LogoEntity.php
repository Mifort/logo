<?php

declare(strict_types=1);

namespace src\Component\Logo\Domain\Entity;

use src\Component\Logo\LogoApp;

class LogoEntity
{
    public function __construct(
        public ?int $id = null,
        public ?array $images = null,
        public ?string $desktopImage = null,
        public ?string $tabletImage = null,
        public ?string $mobileImage = null,
        public ?bool $isDesktopDefault = false,
        public ?bool $isTabletDefault = false,
        public ?bool $isMobileDefault = false,
    ) {
        foreach (LogoApp::IMAGE_TYPE as $device) {
            $this->{'is' . ucfirst($device) . 'Default'}
                ? $this->images[$device]['src']['original'] = null
                : $this->images[$device]['src']['original'] = $this->{$device . 'Image'};
        }
    }
}
