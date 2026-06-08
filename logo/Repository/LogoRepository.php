<?php

namespace src\Component\Logo\Repository;

use src\Component\Logo\Model\Logo;
use src\Component\Logo\Domain\Entity\LogoEntity;
use src\Infrastructure\ORM\AR\Main\Query\LogosQuery;

/**
 * Репозиторий для работы с сущностью логотип для сайта
 */
class LogoRepository
{
    public function findOne(string $site): ?LogoEntity
    {
        $model = $this->find()->bySite($site)->one();

        if ($model === null) {
            return null;
        }

        return $this->entityMapper($model);
    }

    /**
     * @return LogosQuery
     */
    private function find(): LogosQuery
    {
        return Logo::find();
    }

    private function entityMapper($model): LogoEntity
    {
        return new LogoEntity(
            id: (int)$model->id,
            desktopImage: $model->getPictureUrl($model->desktop_image),
            tabletImage: $model->getPictureUrl($model->tablet_image),
            mobileImage: $model->getPictureUrl($model->mobile_image),
            isDesktopDefault: (bool)$model->is_desktop_default,
            isTabletDefault: (bool)$model->is_tablet_default,
            isMobileDefault: (bool)$model->is_mobile_default,
        );
    }
}
