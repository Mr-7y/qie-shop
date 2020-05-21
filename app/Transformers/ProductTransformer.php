<?php


namespace App\Transformers;

use App\Models\Product;
use League\Fractal\TransformerAbstract;
/**
 *数据转换层
 */
class ProductTransformer extends TransformerAbstract
{

    public function transform(Product $product)
    {
        return [
            'title' => $product->title,
            'image' => $product->image,
            'sold_count' => $product->sold_count,
            'review_count' => $product->review_count,
            'price' => $product->price,
        ];
    }

}
