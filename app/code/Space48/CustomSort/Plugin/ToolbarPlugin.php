<?php

namespace Space48\CustomSort\Plugin;

use Magento\Catalog\Block\Product\ProductList\Toolbar;

class ToolbarPlugin
{

    /**
     * @param Toolbar $toolbar
     * @param   array $availableOrders
     *
     * @return array
     */
    public function afterGetAvailableOrders(Toolbar $toolbar, $availableOrders)
    {
        $newAvailableOrders = [];

        foreach ($availableOrders as $key => $value) {

            if ($key == "price") {
                $newAvailableOrders[$key . ""] = $value . __(" low - high");
                $newAvailableOrders[$key . "-desc"] = $value . __(" high - low");
            } elseif ($key == "name") {
                $newAvailableOrders[$key . ""] = $value . __(" A-Z");
                $newAvailableOrders[$key . "-desc"] = $value . __(" Z-A");
            } elseif ($key == "position") {
                $newAvailableOrders[$key] = __('Favourites');
            } else {
                $newAvailableOrders[$key] = $value;
            }
        }
        return $newAvailableOrders;
    }
}
