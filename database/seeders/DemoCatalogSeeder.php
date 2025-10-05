<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class DemoCatalogSeeder extends Seeder {
  public function run(): void {
    $cat = Category::create([
      'name'=>['ar'=>'هواتف','en'=>'Phones'],
      'slug'=>['ar'=>'هواتف','en'=>'phones'],
      'is_active'=>true,
    ]);

    $p = Product::create([
      'type'=>'configurable',
      'name'=>['ar'=>'هاتف سوكوي','en'=>'Souqwe Phone'],
      'slug'=>['ar'=>'هاتف-سوكوي','en'=>'souqwe-phone'],
      'short_description'=>'هاتف تجريبي',
      'is_active'=>true,
    ]);
    $p->categories()->attach($cat->id);

    ProductVariant::create([
      'product_id'=>$p->id,'sku'=>'SP-128-BLK','price'=>299,
      'attributes'=>['storage'=>'128GB','color'=>'Black'],'is_active'=>true,
    ]);
    ProductVariant::create([
      'product_id'=>$p->id,'sku'=>'SP-256-SLV','price'=>349,
      'attributes'=>['storage'=>'256GB','color'=>'Silver'],'is_active'=>true,
    ]);
  }
}
