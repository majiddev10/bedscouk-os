<?php

namespace Space48\GuestProductAlert\Setup;

use Magento\Framework\Setup\UpgradeSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Space48\GuestProductAlert\Model\GuestProductAlert as GuestProductAlert;

class UpgradeSchema implements UpgradeSchemaInterface
{

    /**
     * {@inheritdoc}
     */
    public function upgrade(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();


        if (version_compare($context->getVersion(), '1.1.1', '<')) {

            $tableName = $setup->getTable(InstallSchema::DATABASE_TABLE_NAME_GUEST_PRODUCT_ALERT);
            $connection = $setup->getConnection();
            if ($connection->isTableExists($tableName) === true) {
                $connection->addColumn($tableName, GuestProductAlert::ALERT_WEBSITE_ID,
                    [
                        'type' => \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                        'nullable' => false,
                        'unsigned' => true,
                        'comment' => 'Website ID',
                        'default' => 0
                    ]
                );
                $connection->addForeignKey(
                    $setup->getFkName($tableName, GuestProductAlert::ALERT_WEBSITE_ID, 'store_website', 'website_id'),
                    $setup->getTable($tableName),
                    GuestProductAlert::ALERT_WEBSITE_ID,
                    $setup->getTable('store_website'),
                    'website_id',
                    \Magento\Framework\DB\Ddl\Table::ACTION_CASCADE
                );
            }
        }
        $installer->endSetup();
    }
}
