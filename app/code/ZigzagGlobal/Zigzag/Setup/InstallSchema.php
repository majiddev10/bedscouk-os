<?php
/**
 * ZigZag installation script
 *
 * @category    ZigzagGlobal
 * @package     ZigzagGlobal_Zigzag
 * @author      ZigzagGlobal Magento Team
 */

/**
 * adds new column to sales_flat_order table
 * column name: zigzag_return_key
 * type: varchar
 * data: zigzag order identifier
 */
namespace ZigzagGlobal\Zigzag\Setup;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class InstallSchema implements InstallSchemaInterface
{
    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();
        $connection = $installer->getConnection();

        if ($connection->tableColumnExists('sales_order', 'zigzag_return_key') === false) {
            $connection
                ->addColumn(
                    $setup->getTable('sales_order'),
                    'zigzag_return_key',
                    [
                        'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                        'length' => 400,
                        'comment' => 'ZigZag_Id',
                        'visible' => true,
                        'required' => false,
                        'nullable' => true,
                        'searchable' => true,
                        'filterable' => true,
                        'default' => null,
                    ]
                );
        }
        $installer->endSetup();
    }
}
