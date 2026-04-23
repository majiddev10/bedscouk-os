<?php declare(strict_types=1);

 namespace WeltPixel\QuickCart\ViewModel;

 use Magento\Framework\Exception\NoSuchEntityException;
 use Magento\Framework\View\Element\Block\ArgumentInterface;
 use Magento\Checkout\Model\Session as CheckoutSession;
 use Magento\Catalog\Api\ProductRepositoryInterface;

 /**
  * @Price
  */
 class Price implements ArgumentInterface
 {
     private bool $isChecked = false;

     /**
      * @param CheckoutSession            $checkoutSession
      * @param ProductRepositoryInterface $productRepository
      */
     public function __construct(
         private readonly CheckoutSession $checkoutSession,
         private readonly ProductRepositoryInterface $productRepository,
     ) {
     }

     /**
      * Return adjusted price if product SKU contains a dash ("-").
      * Runs only once.
      */
     public function getCustomizeProductPrice($product): string
     {
         if ($this->isChecked) {
             return '0.00';
         }

         $items = $this->checkoutSession->getQuote()->getItems();
         foreach ($items as $item) {
             $sku = $item->getSku();

             if (str_contains($sku, '-')) {
                 $this->isChecked = true;
                 $skuParts = explode('-', $sku);
                 $targetSku = $skuParts[1] ?? null;

                 if ($targetSku) {
                     try {
                         $productData = $this->productRepository->get($targetSku);
                         $special = (float)$productData->getSpecialPrice();
                         return (string)($special);
                     } catch (NoSuchEntityException $e) {
                         return '0.00';
                     }
                 }
             }
         }

         return '0.00';
     }

 }

