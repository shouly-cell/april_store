<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin', 'email' => 'admin@glow.test',
            'password' => Hash::make('password'), 'is_admin' => true,
        ]);

        $cats = [];
        foreach (['Cleanser', 'Toner', 'Serum', 'Moisturizer', 'Sunscreen', 'Mask'] as $c) {
            $cats[$c] = Category::create(['name' => $c, 'slug' => Str::slug($c)]);
        }

        $products = [
            ['Cleanser', 'Gentle Foaming Cleanser', 'oily', 12.50, 'A light foaming cleanser that removes oil without drying.', 'Water, Glycerin, Salicylic Acid, Green Tea Extract'],
            ['Cleanser', 'Creamy Milk Cleanser', 'dry', 13.00, 'A soft milk cleanser that keeps skin comfortable.', 'Water, Oat Extract, Ceramides, Glycerin'],
            ['Toner', 'Balancing Rose Toner', 'combination', 14.00, 'Balances the T-zone and calms cheeks.', 'Rose Water, Niacinamide, Panthenol'],
            ['Toner', 'Soothing Centella Toner', 'sensitive', 15.00, 'Calms redness and irritation.', 'Centella Asiatica, Aloe Vera, Allantoin'],
            ['Serum', 'Vitamin C Brightening Serum', 'all', 24.00, 'Fades dark spots and brightens dull skin.', 'Vitamin C, Vitamin E, Ferulic Acid'],
            ['Serum', 'Niacinamide 10% Serum', 'oily', 18.00, 'Controls oil and minimizes the look of pores.', 'Niacinamide, Zinc PCA, Hyaluronic Acid'],
            ['Serum', 'Hyaluronic Hydration Serum', 'dry', 19.50, 'Deep hydration for tight, dry skin.', 'Hyaluronic Acid, Panthenol, Glycerin'],
            ['Moisturizer', 'Oil-Free Gel Cream', 'oily', 16.00, 'Lightweight moisture that never feels greasy.', 'Water, Hyaluronic Acid, Aloe Vera'],
            ['Moisturizer', 'Barrier Repair Cream', 'sensitive', 21.00, 'Rich cream that strengthens the skin barrier.', 'Ceramides, Squalane, Shea Butter'],
            ['Sunscreen', 'Daily Sunscreen SPF 50', 'all', 17.00, 'Lightweight, no white cast, suitable for daily use.', 'Zinc Oxide, Titanium Dioxide, Vitamin E'],
            ['Mask', 'Clay Purifying Mask', 'oily', 11.00, 'Deep cleans pores once or twice a week.', 'Kaolin Clay, Bentonite, Tea Tree Oil'],
            ['Mask', 'Overnight Sleeping Mask', 'dry', 20.00, 'Wake up with soft, plump skin.', 'Squalane, Hyaluronic Acid, Peptides'],
        ];

        foreach ($products as [$cat, $name, $skin, $price, $desc, $ing]) {
            Product::create([
                'category_id' => $cats[$cat]->id,
                'name'        => $name,
                'slug'        => Str::slug($name),
                'description' => $desc,
                'ingredients' => $ing,
                'price'       => $price,
                'stock'       => rand(10, 50),
                'skin_type'   => $skin,
                'image'       => 'https://placehold.co/600x600/f7e6e2/8a4b4b?text=' . urlencode($name),
            ]);
        }
    }
}
