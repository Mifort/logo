<?php

use console\migrations\helpers\MigrationHelper;
use yii\db\Migration;

/**
 * Миграция создает таблицу `logos`, данные по логотипам
 */
class m250624_114041_create_table_logos extends Migration
{
    private const TABLE = 'logos';

    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable(self::TABLE, [
            'id' => $this->primaryKey()->comment('ID'),
            'desktop_image' => $this->string(255)->notNull()->comment('Десктоп'),
            'tablet_image' => $this->string(255)->notNull()->comment('Планшет'),
            'mobile_image' => $this->string(255)->notNull()->comment('Мобилка'),
            'site' => $this->string()->defaultValue('ph')->comment('Сайт'),
            'created_at' => $this->date()->defaultExpression('CURRENT_DATE()')->comment('Дата создания'),
            'updated_at' => $this->dateTime()->defaultExpression('NOW()')->comment('Дата и время обновления'),
            'updated_by' => $this->integer(11)->unsigned()->comment('Кто обновил'),
        ], MigrationHelper::$defaultTableOptions);

        $this->addCommentOnTable(self::TABLE, 'Логотипы');

        $this->addForeignKey(
            'fk-logos-updated_by',
            self::TABLE,
            'updated_by',
            'cp_user',
            'id',
            'SET NULL',
            'SET NULL'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable(self::TABLE);
    }
}
