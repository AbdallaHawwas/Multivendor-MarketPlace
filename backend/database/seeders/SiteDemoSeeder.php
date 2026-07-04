<?php

namespace Database\Seeders;

use App\Enums\ListingCondition;
use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Enums\UserType;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\District;
use App\Models\Listing;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\Concerns\SeedsCategoryAttributes;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SiteDemoSeeder extends Seeder
{
    use SeedsCategoryAttributes;

    private const IMG = 'https://images.unsplash.com/%s?w=%d&q=80';

    public function run(): void
    {
        $country = Country::updateOrCreate(
            ['code' => 'SA'],
            ['name_en' => 'Saudi Arabia', 'name_ar' => 'المملكة العربية السعودية', 'is_active' => true],
        );

        $cities = $this->seedCities($country->id);
        $categories = $this->seedCategories();
        $users = $this->seedUsers($cities);
        $vendors = $this->seedVendors($cities);
        $this->seedListings($cities, $categories, $vendors, $users);
    }

    /** @return array<string, City> */
    private function seedCities(int $countryId): array
    {
        $definitions = [
            'riyadh' => ['name_en' => 'Riyadh', 'name_ar' => 'الرياض'],
            'jeddah' => ['name_en' => 'Jeddah', 'name_ar' => 'جدة'],
            'dammam' => ['name_en' => 'Dammam', 'name_ar' => 'الدمام'],
            'khobar' => ['name_en' => 'Khobar', 'name_ar' => 'الخبر'],
            'abha' => ['name_en' => 'Abha', 'name_ar' => 'أبها'],
        ];

        $cities = [];
        foreach ($definitions as $slug => $data) {
            $cities[$slug] = City::updateOrCreate(
                ['country_id' => $countryId, 'slug' => $slug],
                ['name_en' => $data['name_en'], 'name_ar' => $data['name_ar'], 'is_active' => true],
            );
        }

        return $cities;
    }

    /** @return array<string, Category> */
    private function seedCategories(): array
    {
        $tree = [
            'fashion' => [
                'name_en' => 'Fashion', 'name_ar' => 'أزياء', 'icon' => '👗',
                'image' => 'photo-1483985988354-763728e1935b',
                'attributes' => $this->siteFashionAttributes(),
                'children' => [
                    'women' => ['name_en' => "Women's", 'name_ar' => 'نساء', 'icon' => '👚', 'attributes' => $this->siteWomenFashionAttributes()],
                    'men' => ['name_en' => "Men's", 'name_ar' => 'رجال', 'icon' => '👔', 'attributes' => $this->siteMenFashionAttributes()],
                    'accessories' => ['name_en' => 'Accessories', 'name_ar' => 'إكسسوارات', 'icon' => '👜', 'attributes' => $this->siteAccessoriesAttributes()],
                ],
            ],
            'electronics' => [
                'name_en' => 'Electronics', 'name_ar' => 'إلكترونيات', 'icon' => '📱',
                'image' => 'photo-1498049794561-7780e7231661',
                'attributes' => $this->siteElectronicsAttributes(),
                'children' => [
                    'phones' => ['name_en' => 'Phones', 'name_ar' => 'هواتف', 'icon' => '📱', 'attributes' => $this->sitePhoneAttributes()],
                    'laptops' => ['name_en' => 'Laptops', 'name_ar' => 'حواسيب', 'icon' => '💻', 'attributes' => $this->siteLaptopAttributes()],
                    'gaming' => ['name_en' => 'Gaming', 'name_ar' => 'ألعاب', 'icon' => '🎮', 'attributes' => $this->siteGamingAttributes()],
                ],
            ],
            'home-living' => [
                'name_en' => 'Home & Living', 'name_ar' => 'المنزل والمعيشة', 'icon' => '🏠',
                'image' => 'photo-1586023492125-27b2c045efd7',
                'attributes' => $this->siteHomeLivingAttributes(),
                'children' => [
                    'furniture' => ['name_en' => 'Furniture', 'name_ar' => 'أثاث', 'icon' => '🛋️', 'attributes' => $this->siteFurnitureAttributes()],
                    'decor' => ['name_en' => 'Decor', 'name_ar' => 'ديكور', 'icon' => '🖼️', 'attributes' => $this->siteDecorAttributes()],
                ],
            ],
            'collectibles' => [
                'name_en' => 'Collectibles', 'name_ar' => 'مقتنيات', 'icon' => '🎨',
                'image' => 'photo-1515405295579-b7ad81683603',
                'attributes' => $this->siteCollectiblesAttributes(),
                'children' => [
                    'art' => ['name_en' => 'Art', 'name_ar' => 'فن', 'icon' => '🖌️', 'attributes' => $this->siteArtAttributes()],
                    'trading-cards' => ['name_en' => 'Trading Cards', 'name_ar' => 'بطاقات', 'icon' => '🃏', 'attributes' => $this->siteTradingCardAttributes()],
                ],
            ],
            'vintage' => [
                'name_en' => 'Vintage', 'name_ar' => 'كلاسيكي', 'icon' => '🕰️',
                'image' => 'photo-1563860407615-e67d2295b76e',
                'attributes' => $this->siteVintageAttributes(),
                'children' => [
                    'watches' => ['name_en' => 'Watches', 'name_ar' => 'ساعات', 'icon' => '⌚', 'attributes' => $this->siteWatchAttributes()],
                    'cameras' => ['name_en' => 'Cameras', 'name_ar' => 'كاميرات', 'icon' => '📷', 'attributes' => $this->siteCameraAttributes()],
                ],
            ],
            'sports-outdoors' => [
                'name_en' => 'Sports & Outdoors', 'name_ar' => 'رياضة وخارج', 'icon' => '🚴',
                'image' => 'photo-1485968579580-b9d5debed25a',
                'attributes' => $this->siteSportsAttributes(),
                'children' => [
                    'cycling' => ['name_en' => 'Cycling', 'name_ar' => 'دراجات', 'icon' => '🚴', 'attributes' => $this->siteCyclingAttributes()],
                    'camping' => ['name_en' => 'Camping', 'name_ar' => 'تخييم', 'icon' => '⛺', 'attributes' => $this->siteCampingAttributes()],
                ],
            ],
        ];

        $categories = [];
        $sort = 0;

        foreach ($tree as $slug => $parent) {
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug, 'parent_id' => null],
                [
                    'name_en' => $parent['name_en'],
                    'name_ar' => $parent['name_ar'],
                    'icon' => $parent['icon'],
                    'image' => $this->img($parent['image']),
                    'sort_order' => $sort++,
                    'is_active' => true,
                ],
            );

            $this->seedAttributesForCategory($categories[$slug], $parent['attributes']);

            $childSort = 0;
            foreach ($parent['children'] as $childSlug => $child) {
                $childCategory = Category::updateOrCreate(
                    ['slug' => $childSlug, 'parent_id' => $categories[$slug]->id],
                    [
                        'name_en' => $child['name_en'],
                        'name_ar' => $child['name_ar'],
                        'icon' => $child['icon'],
                        'sort_order' => $childSort++,
                        'is_active' => true,
                    ],
                );

                $this->seedAttributesForCategory($childCategory, $child['attributes']);
            }
        }

        return $categories;
    }

    /** @param  array<int, array<string, mixed>>  $attributes */
    private function seedAttributesForCategory(Category $category, array $attributes): void
    {
        foreach ($attributes as $index => $attribute) {
            $this->seedCategoryAttribute($category, $attribute, $index);
        }
    }

    /** @return array<int, array<string, mixed>> */
    private function siteFashionAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'text',
            ],
            [
                'slug' => 'size',
                'name_en' => 'Size',
                'name_ar' => 'المقاس',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'XS', 'ar' => 'XS'],
                    ['en' => 'S', 'ar' => 'S'],
                    ['en' => 'M', 'ar' => 'M'],
                    ['en' => 'L', 'ar' => 'L'],
                    ['en' => 'XL', 'ar' => 'XL'],
                ]),
            ],
            [
                'slug' => 'color',
                'name_en' => 'Color',
                'name_ar' => 'اللون',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Black', 'ar' => 'أسود'],
                    ['en' => 'White', 'ar' => 'أبيض'],
                    ['en' => 'Beige', 'ar' => 'بيج'],
                    ['en' => 'Navy', 'ar' => 'كحلي'],
                ]),
            ],
            [
                'slug' => 'material',
                'name_en' => 'Material',
                'name_ar' => 'الخامة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Cotton', 'ar' => 'قطن'],
                    ['en' => 'Leather', 'ar' => 'جلد'],
                    ['en' => 'Silk', 'ar' => 'حرير'],
                    ['en' => 'Wool', 'ar' => 'صوف'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteWomenFashionAttributes(): array
    {
        return [
            ...$this->siteFashionAttributes(),
            [
                'slug' => 'dress-length',
                'name_en' => 'Dress length',
                'name_ar' => 'طول الفستان',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Mini', 'ar' => 'قصير'],
                    ['en' => 'Midi', 'ar' => 'متوسط'],
                    ['en' => 'Maxi', 'ar' => 'طويل'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteMenFashionAttributes(): array
    {
        return [
            ...$this->siteFashionAttributes(),
            [
                'slug' => 'fit',
                'name_en' => 'Fit',
                'name_ar' => 'القصة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Slim', 'ar' => 'ضيق'],
                    ['en' => 'Regular', 'ar' => 'عادي'],
                    ['en' => 'Relaxed', 'ar' => 'واسع'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteAccessoriesAttributes(): array
    {
        return [
            [
                'slug' => 'accessory-type',
                'name_en' => 'Accessory type',
                'name_ar' => 'نوع الإكسسوار',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Bag', 'ar' => 'حقيبة'],
                    ['en' => 'Belt', 'ar' => 'حزام'],
                    ['en' => 'Scarf', 'ar' => 'وشاح'],
                    ['en' => 'Jewelry', 'ar' => 'مجوهرات'],
                ]),
            ],
            [
                'slug' => 'material',
                'name_en' => 'Material',
                'name_ar' => 'الخامة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Leather', 'ar' => 'جلد'],
                    ['en' => 'Metal', 'ar' => 'معدن'],
                    ['en' => 'Fabric', 'ar' => 'قماش'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteElectronicsAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'text',
                'is_required' => true,
            ],
            [
                'slug' => 'warranty',
                'name_en' => 'Warranty',
                'name_ar' => 'الضمان',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'No warranty', 'ar' => 'بدون ضمان', 'slug' => 'no-warranty'],
                    ['en' => '3 months', 'ar' => '٣ أشهر', 'slug' => '3-months'],
                    ['en' => '1 year', 'ar' => 'سنة واحدة', 'slug' => '1-year'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function sitePhoneAttributes(): array
    {
        return [
            ...$this->siteElectronicsAttributes(),
            [
                'slug' => 'storage',
                'name_en' => 'Storage',
                'name_ar' => 'سعة التخزين',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => '64 GB', 'ar' => '٦٤ جيجابايت', 'slug' => '64-gb'],
                    ['en' => '128 GB', 'ar' => '١٢٨ جيجابايت', 'slug' => '128-gb'],
                    ['en' => '256 GB', 'ar' => '٢٥٦ جيجابايت', 'slug' => '256-gb'],
                ]),
            ],
            [
                'slug' => 'color',
                'name_en' => 'Color',
                'name_ar' => 'اللون',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Black', 'ar' => 'أسود'],
                    ['en' => 'White', 'ar' => 'أبيض'],
                    ['en' => 'Gold', 'ar' => 'ذهبي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteLaptopAttributes(): array
    {
        return [
            ...$this->siteElectronicsAttributes(),
            [
                'slug' => 'ram',
                'name_en' => 'RAM',
                'name_ar' => 'الذاكرة العشوائية',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '8 GB', 'ar' => '٨ جيجابايت', 'slug' => '8-gb'],
                    ['en' => '16 GB', 'ar' => '١٦ جيجابايت', 'slug' => '16-gb'],
                    ['en' => '32 GB', 'ar' => '٣٢ جيجابايت', 'slug' => '32-gb'],
                ]),
            ],
            [
                'slug' => 'storage',
                'name_en' => 'Storage',
                'name_ar' => 'سعة التخزين',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '256 GB SSD', 'ar' => '٢٥٦ جيجابايت SSD', 'slug' => '256-gb-ssd'],
                    ['en' => '512 GB SSD', 'ar' => '٥١٢ جيجابايت SSD', 'slug' => '512-gb-ssd'],
                    ['en' => '1 TB SSD', 'ar' => '١ تيرابايت SSD', 'slug' => '1-tb-ssd'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteGamingAttributes(): array
    {
        return [
            ...$this->siteElectronicsAttributes(),
            [
                'slug' => 'platform',
                'name_en' => 'Platform',
                'name_ar' => 'المنصة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'PlayStation', 'ar' => 'بلايستيشن'],
                    ['en' => 'Xbox', 'ar' => 'إكس بوكس'],
                    ['en' => 'Nintendo Switch', 'ar' => 'نينتندو سويتش', 'slug' => 'nintendo-switch'],
                    ['en' => 'PC', 'ar' => 'كمبيوتر'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteHomeLivingAttributes(): array
    {
        return [
            [
                'slug' => 'room',
                'name_en' => 'Room',
                'name_ar' => 'الغرفة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Living room', 'ar' => 'غرفة المعيشة', 'slug' => 'living-room'],
                    ['en' => 'Bedroom', 'ar' => 'غرفة النوم'],
                    ['en' => 'Kitchen', 'ar' => 'المطبخ'],
                    ['en' => 'Bathroom', 'ar' => 'الحمام'],
                ]),
            ],
            [
                'slug' => 'material',
                'name_en' => 'Material',
                'name_ar' => 'الخامة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Wood', 'ar' => 'خشب'],
                    ['en' => 'Metal', 'ar' => 'معدن'],
                    ['en' => 'Ceramic', 'ar' => 'سيراميك'],
                    ['en' => 'Glass', 'ar' => 'زجاج'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteFurnitureAttributes(): array
    {
        return [
            ...$this->siteHomeLivingAttributes(),
            [
                'slug' => 'dimensions',
                'name_en' => 'Dimensions (cm)',
                'name_ar' => 'الأبعاد (سم)',
                'type' => 'text',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteDecorAttributes(): array
    {
        return [
            ...$this->siteHomeLivingAttributes(),
            [
                'slug' => 'style',
                'name_en' => 'Style',
                'name_ar' => 'الطراز',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Modern', 'ar' => 'عصري'],
                    ['en' => 'Bohemian', 'ar' => 'بوهيمي'],
                    ['en' => 'Minimalist', 'ar' => 'بسيط'],
                    ['en' => 'Traditional', 'ar' => 'تقليدي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteCollectiblesAttributes(): array
    {
        return [
            [
                'slug' => 'condition-grade',
                'name_en' => 'Condition grade',
                'name_ar' => 'درجة الحالة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Mint', 'ar' => 'ممتاز'],
                    ['en' => 'Near mint', 'ar' => 'شبه ممتاز', 'slug' => 'near-mint'],
                    ['en' => 'Good', 'ar' => 'جيد'],
                    ['en' => 'Fair', 'ar' => 'مقبول'],
                ]),
            ],
            [
                'slug' => 'year',
                'name_en' => 'Year',
                'name_ar' => 'السنة',
                'type' => 'number',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteArtAttributes(): array
    {
        return [
            ...$this->siteCollectiblesAttributes(),
            [
                'slug' => 'medium',
                'name_en' => 'Medium',
                'name_ar' => 'الوسط الفني',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Oil', 'ar' => 'زيتي'],
                    ['en' => 'Acrylic', 'ar' => 'أكريليك'],
                    ['en' => 'Watercolor', 'ar' => 'ألوان مائية', 'slug' => 'watercolor'],
                    ['en' => 'Mixed media', 'ar' => 'وسائط مختلطة', 'slug' => 'mixed-media'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteTradingCardAttributes(): array
    {
        return [
            ...$this->siteCollectiblesAttributes(),
            [
                'slug' => 'edition',
                'name_en' => 'Edition',
                'name_ar' => 'الإصدار',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'First edition', 'ar' => 'الإصدار الأول', 'slug' => 'first-edition'],
                    ['en' => 'Limited edition', 'ar' => 'إصدار محدود', 'slug' => 'limited-edition'],
                    ['en' => 'Standard', 'ar' => 'عادي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteVintageAttributes(): array
    {
        return [
            [
                'slug' => 'era',
                'name_en' => 'Era',
                'name_ar' => 'الحقبة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '1950s', 'ar' => 'الخمسينيات'],
                    ['en' => '1960s', 'ar' => 'الستينيات'],
                    ['en' => '1970s', 'ar' => 'السبعينيات'],
                    ['en' => '1980s', 'ar' => 'الثمانينيات'],
                ]),
            ],
            [
                'slug' => 'condition-grade',
                'name_en' => 'Condition grade',
                'name_ar' => 'درجة الحالة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Excellent', 'ar' => 'ممتاز'],
                    ['en' => 'Good', 'ar' => 'جيد'],
                    ['en' => 'Fair', 'ar' => 'مقبول'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteWatchAttributes(): array
    {
        return [
            ...$this->siteVintageAttributes(),
            [
                'slug' => 'movement',
                'name_en' => 'Movement',
                'name_ar' => 'نوع الحركة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Automatic', 'ar' => 'أوتوماتيك'],
                    ['en' => 'Quartz', 'ar' => 'كوارتز'],
                    ['en' => 'Manual', 'ar' => 'يدوي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteCameraAttributes(): array
    {
        return [
            ...$this->siteVintageAttributes(),
            [
                'slug' => 'film-format',
                'name_en' => 'Film format',
                'name_ar' => 'نوع الفيلم',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '35mm', 'ar' => '٣٥ ملم'],
                    ['en' => 'Medium format', 'ar' => 'متوسط', 'slug' => 'medium-format'],
                    ['en' => 'Instant', 'ar' => 'فوري'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteSportsAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'text',
            ],
            [
                'slug' => 'size',
                'name_en' => 'Size',
                'name_ar' => 'المقاس',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'S', 'ar' => 'S'],
                    ['en' => 'M', 'ar' => 'M'],
                    ['en' => 'L', 'ar' => 'L'],
                    ['en' => 'XL', 'ar' => 'XL'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteCyclingAttributes(): array
    {
        return [
            ...$this->siteSportsAttributes(),
            [
                'slug' => 'frame-size',
                'name_en' => 'Frame size',
                'name_ar' => 'مقاس الإطار',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => '50 cm', 'ar' => '٥٠ سم', 'slug' => '50-cm'],
                    ['en' => '54 cm', 'ar' => '٥٤ سم', 'slug' => '54-cm'],
                    ['en' => '58 cm', 'ar' => '٥٨ سم', 'slug' => '58-cm'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function siteCampingAttributes(): array
    {
        return [
            ...$this->siteSportsAttributes(),
            [
                'slug' => 'capacity',
                'name_en' => 'Capacity',
                'name_ar' => 'السعة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '1 person', 'ar' => 'شخص واحد', 'slug' => '1-person'],
                    ['en' => '2 persons', 'ar' => 'شخصان', 'slug' => '2-persons'],
                    ['en' => '4 persons', 'ar' => '٤ أشخاص', 'slug' => '4-persons'],
                    ['en' => '6+ persons', 'ar' => '٦+ أشخاص', 'slug' => '6-plus-persons'],
                ]),
            ],
            [
                'slug' => 'season-rating',
                'name_en' => 'Season rating',
                'name_ar' => 'تصنيف الموسم',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '3-season', 'ar' => '٣ مواسم'],
                    ['en' => '4-season', 'ar' => '٤ مواسم'],
                ]),
            ],
        ];
    }

    /** @return array<string, Vendor> */
    private function seedVendors(array $cities): array
    {
        $definitions = [
            'sarah-boutique' => [
                'name' => 'Sarah Boutique',
                'email' => 'sarah@site-demo.test',
                'logo' => $this->img('photo-1494790108377-be9c29b29330', 200),
                'verified' => true,
                'rating' => 4.8,
                'listings_count' => 6,
                'city' => 'riyadh',
            ],
            'tech-deals' => [
                'name' => 'Tech Deals KSA',
                'email' => 'tech@site-demo.test',
                'logo' => $this->img('photo-1472099645785-5658abf4ff4e', 200),
                'verified' => true,
                'rating' => 4.5,
                'listings_count' => 4,
                'city' => 'riyadh',
            ],
            'vintage-corner' => [
                'name' => 'Vintage Corner',
                'email' => 'vintage@site-demo.test',
                'logo' => $this->img('photo-1438761681033-6461ffad8d80', 200),
                'verified' => true,
                'rating' => 4.9,
                'listings_count' => 3,
                'city' => 'jeddah',
            ],
            'home-goods-co' => [
                'name' => 'Home Goods Co.',
                'email' => 'home@site-demo.test',
                'logo' => $this->img('photo-1507003211169-0a1dd7228f2d', 200),
                'verified' => false,
                'rating' => 4.3,
                'listings_count' => 3,
                'city' => 'riyadh',
            ],
        ];

        $vendors = [];
        foreach ($definitions as $slug => $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt('password'),
                    'phone' => '+966500000'.str_pad((string) count($vendors) + 1, 3, '0', STR_PAD_LEFT),
                    'phone_verified_at' => now(),
                    'role' => UserRole::Vendor,
                    'type' => UserType::Business,
                    'city_id' => $cities[$data['city']]->id,
                    'is_verified' => $data['verified'],
                ],
            );

            $vendors[$slug] = Vendor::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $user->id,
                    'business_name' => $data['name'],
                    'logo' => $data['logo'],
                    'city_id' => $cities[$data['city']]->id,
                    'is_verified' => $data['verified'],
                    'is_active' => true,
                    'listings_count' => $data['listings_count'],
                    'rating_avg' => $data['rating'],
                ],
            );
        }

        return $vendors;
    }

    /** @return array<int, User> */
    private function seedUsers(array $cities): array
    {
        $definitions = [
            [
                'email' => 'ahmed@site-demo.test',
                'name' => 'Ahmed Al-Rashid',
                'avatar' => $this->img('photo-1500648767791-00dcc994a43e', 200),
                'member_since' => '2023-03-15',
                'city' => 'riyadh',
            ],
            [
                'email' => 'layla@site-demo.test',
                'name' => 'Layla Hassan',
                'avatar' => $this->img('photo-1544005313-94ddf0286df2', 200),
                'member_since' => '2024-01-08',
                'city' => 'jeddah',
            ],
        ];

        $users = [];
        foreach ($definitions as $index => $data) {
            $users[$index + 1] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt('password'),
                    'phone' => '+966510000'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'phone_verified_at' => now(),
                    'role' => UserRole::User,
                    'type' => UserType::Individual,
                    'city_id' => $cities[$data['city']]->id,
                    'avatar' => $data['avatar'],
                    'is_verified' => true,
                    'created_at' => Carbon::parse($data['member_since']),
                ],
            );
        }

        return $users;
    }

    /**
     * @param  array<string, City>  $cities
     * @param  array<string, Category>  $categories
     * @param  array<string, Vendor>  $vendors
     * @param  array<int, User>  $users
     */
    private function seedListings(array $cities, array $categories, array $vendors, array $users): void
    {
        $listings = [
            ['slug' => 'handmade-leather-bag', 'title' => 'Handmade Leather Bag', 'description' => 'Beautiful handcrafted leather tote bag. Genuine full-grain leather with brass hardware. Perfect everyday carry with multiple interior pockets.', 'price' => 450, 'condition' => ListingCondition::New, 'city' => 'riyadh', 'area' => 'Al Olaya', 'lat' => 24.7136, 'lng' => 46.6753, 'featured' => true, 'created_at' => '2026-06-20T10:00:00Z', 'views' => 342, 'image' => 'photo-1548036328-c9fa89d128fa', 'category' => 'fashion', 'vendor' => 'sarah-boutique'],
            ['slug' => 'vintage-denim-jacket', 'title' => 'Vintage Denim Jacket', 'description' => 'Classic 90s oversized denim jacket in excellent condition. Light wash with subtle fading. Size M.', 'price' => 180, 'condition' => ListingCondition::Used, 'city' => 'jeddah', 'area' => 'Al Rawdah', 'lat' => 21.5433, 'lng' => 39.1728, 'featured' => true, 'created_at' => '2026-06-19T14:30:00Z', 'views' => 218, 'image' => 'photo-1576995853123-5a10305d93b0', 'category' => 'fashion', 'vendor' => 'vintage-corner'],
            ['slug' => 'iphone-14-pro-max', 'title' => 'iPhone 14 Pro Max 256GB', 'description' => 'Space Black, battery health 94%. Includes original box, charger, and two cases. No scratches on screen.', 'price' => 3200, 'condition' => ListingCondition::Used, 'city' => 'riyadh', 'area' => 'Al Malaz', 'lat' => 24.6877, 'lng' => 46.7219, 'featured' => true, 'created_at' => '2026-06-18T09:15:00Z', 'views' => 891, 'image' => 'photo-1678652197831-2d9990902a99', 'category' => 'electronics', 'vendor' => 'tech-deals'],
            ['slug' => 'sony-wh-1000xm5', 'title' => 'Sony WH-1000XM5 Headphones', 'description' => 'Industry-leading noise cancellation. Used for 3 months, like new condition with carrying case.', 'price' => 950, 'condition' => ListingCondition::Used, 'city' => 'dammam', 'area' => 'Al Faisaliyah', 'lat' => 26.4207, 'lng' => 50.0888, 'featured' => true, 'created_at' => '2026-06-17T16:00:00Z', 'views' => 456, 'image' => 'photo-1618366712010-f4ae9c647dcb', 'category' => 'electronics', 'vendor' => 'tech-deals'],
            ['slug' => 'mid-century-armchair', 'title' => 'Mid-Century Modern Armchair', 'description' => 'Stunning teak frame armchair with original olive green upholstery. A true statement piece for any living room.', 'price' => 1200, 'condition' => ListingCondition::Used, 'city' => 'riyadh', 'area' => 'Al Nakheel', 'lat' => 24.7734, 'lng' => 46.7386, 'featured' => true, 'created_at' => '2026-06-16T11:45:00Z', 'views' => 167, 'image' => 'photo-1567538096630-e0c55bd6374c', 'category' => 'home-living', 'vendor' => 'home-goods-co'],
            ['slug' => 'ceramic-vase-set', 'title' => 'Hand-Painted Ceramic Vase Set', 'description' => 'Set of three artisan ceramic vases in earthy tones. Perfect for home decor or as a gift.', 'price' => 220, 'condition' => ListingCondition::New, 'city' => 'jeddah', 'area' => 'Al Hamra', 'lat' => 21.5169, 'lng' => 39.2192, 'featured' => true, 'created_at' => '2026-06-15T08:20:00Z', 'views' => 134, 'image' => 'photo-1615874254594-d2bb102e2666', 'category' => 'home-living', 'vendor' => 'home-goods-co'],
            ['slug' => 'vintage-film-camera', 'title' => 'Vintage Canon AE-1 Film Camera', 'description' => 'Fully functional 35mm film camera from the 1980s. Includes 50mm lens and leather case.', 'price' => 680, 'condition' => ListingCondition::Used, 'city' => 'khobar', 'area' => 'Corniche', 'lat' => 26.2172, 'lng' => 50.1971, 'featured' => true, 'created_at' => '2026-06-14T13:00:00Z', 'views' => 289, 'image' => 'photo-1526170375885-4d8ecf77b99f', 'category' => 'vintage', 'vendor' => 'vintage-corner'],
            ['slug' => 'antique-wall-clock', 'title' => 'Antique Wall Clock', 'description' => 'Ornate mantel-style wall clock from the 1960s. Working mechanism, brass pendulum.', 'price' => 540, 'condition' => ListingCondition::Refurbished, 'city' => 'riyadh', 'area' => 'Diplomatic Quarter', 'lat' => 24.6892, 'lng' => 46.6237, 'featured' => true, 'created_at' => '2026-06-13T10:30:00Z', 'views' => 198, 'image' => 'photo-1563860407615-e67d2295b76e', 'category' => 'vintage', 'vendor' => 'vintage-corner'],
            ['slug' => 'road-bike-carbon', 'title' => 'Carbon Road Bike — Size 54', 'description' => 'Lightweight carbon frame road bike. Shimano 105 groupset, recently serviced. Great for fitness and commuting.', 'price' => 2800, 'condition' => ListingCondition::Used, 'city' => 'jeddah', 'area' => 'Al Salamah', 'lat' => 21.5810, 'lng' => 39.1563, 'featured' => false, 'created_at' => '2026-06-12T07:00:00Z', 'views' => 312, 'image' => 'photo-1485965120180-e9f253de1777', 'category' => 'sports-outdoors', 'vendor' => 'tech-deals'],
            ['slug' => 'camping-tent-4person', 'title' => '4-Person Camping Tent', 'description' => 'Waterproof family tent with easy setup. Used twice, stored properly. Includes rain fly and stakes.', 'price' => 380, 'condition' => ListingCondition::Used, 'city' => 'abha', 'area' => 'City Center', 'lat' => 18.2164, 'lng' => 42.5053, 'featured' => false, 'created_at' => '2026-06-11T15:45:00Z', 'views' => 145, 'image' => 'photo-1478131143081-5f9f0930e46e', 'category' => 'sports-outdoors', 'user_id' => 1],
            ['slug' => 'rare-trading-card', 'title' => 'Rare Trading Card — Holo Edition', 'description' => 'Limited edition holographic trading card in mint condition. Graded and sealed.', 'price' => 1500, 'condition' => ListingCondition::New, 'city' => 'riyadh', 'area' => 'Al Yasmin', 'lat' => 24.8123, 'lng' => 46.6432, 'featured' => false, 'created_at' => '2026-06-10T12:00:00Z', 'views' => 567, 'image' => 'photo-1606107557195-0e29a4b5b4aa', 'category' => 'collectibles', 'user_id' => 2],
            ['slug' => 'abstract-canvas-art', 'title' => 'Abstract Canvas Art — Original', 'description' => 'Original acrylic painting on canvas, 80×60 cm. Signed by local artist. Ready to hang.', 'price' => 890, 'condition' => ListingCondition::New, 'city' => 'jeddah', 'area' => 'Al Andalus', 'lat' => 21.5433, 'lng' => 39.1728, 'featured' => false, 'created_at' => '2026-06-09T09:30:00Z', 'views' => 223, 'image' => 'photo-1541961017774-22349e4a1262', 'category' => 'collectibles', 'vendor' => 'sarah-boutique'],
            ['slug' => 'designer-silk-scarf', 'title' => 'Designer Silk Scarf', 'description' => 'Luxurious silk scarf with floral print. Never worn, still in original packaging.', 'price' => 320, 'condition' => ListingCondition::New, 'city' => 'riyadh', 'area' => 'Al Olaya', 'lat' => 24.7136, 'lng' => 46.6753, 'featured' => false, 'created_at' => '2026-06-08T14:00:00Z', 'views' => 178, 'image' => 'photo-1601925260368-ae2f83cf8b7f', 'category' => 'fashion', 'vendor' => 'sarah-boutique'],
            ['slug' => 'macbook-air-m2', 'title' => 'MacBook Air M2 512GB', 'description' => 'Midnight color, purchased 2024. AppleCare until 2026. Includes sleeve and USB-C hub.', 'price' => 4200, 'condition' => ListingCondition::Used, 'city' => 'dammam', 'area' => 'Al Shati', 'lat' => 26.3927, 'lng' => 49.9777, 'featured' => false, 'created_at' => '2026-06-07T11:00:00Z', 'views' => 734, 'image' => 'photo-1517336714731-489689fd1ca8', 'category' => 'electronics', 'vendor' => 'tech-deals'],
            ['slug' => 'woven-throw-blanket', 'title' => 'Hand-Woven Throw Blanket', 'description' => 'Cozy hand-woven blanket in neutral tones. 100% cotton, machine washable.', 'price' => 165, 'condition' => ListingCondition::New, 'city' => 'khobar', 'area' => 'Al Rakah', 'lat' => 26.2794, 'lng' => 50.2083, 'featured' => false, 'created_at' => '2026-06-06T08:45:00Z', 'views' => 89, 'image' => 'photo-1555041469-a586c61ea9bc', 'category' => 'home-living', 'user_id' => 1],
            ['slug' => 'vintage-leather-boots', 'title' => 'Vintage Leather Boots — Size 42', 'description' => 'Classic Chelsea boots in rich brown leather. Gently worn with beautiful patina.', 'price' => 290, 'condition' => ListingCondition::Used, 'city' => 'jeddah', 'area' => 'Al Balad', 'lat' => 21.4858, 'lng' => 39.1925, 'featured' => false, 'created_at' => '2026-06-05T16:30:00Z', 'views' => 201, 'image' => 'photo-1638247684880-780e27166539', 'category' => 'fashion', 'user_id' => 2],
        ];

        foreach ($listings as $data) {
            $city = $cities[$data['city']];
            $district = District::firstOrCreate(
                ['city_id' => $city->id, 'slug' => str($data['area'])->slug()->toString()],
                ['name_en' => $data['area'], 'name_ar' => $data['area'], 'is_active' => true],
            );

            $sellerId = isset($data['user_id']) ? $users[$data['user_id']]->id : $vendors[$data['vendor']]->user_id;
            $vendorId = isset($data['vendor']) ? $vendors[$data['vendor']]->id : null;

            $listing = Listing::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $sellerId,
                    'vendor_id' => $vendorId,
                    'category_id' => $categories[$data['category']]->id,
                    'city_id' => $city->id,
                    'district_id' => $district->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'currency' => 'SAR',
                    'is_negotiable' => true,
                    'condition' => $data['condition'],
                    'status' => ListingStatus::Active,
                    'views_count' => $data['views'],
                    'is_featured' => $data['featured'],
                    'latitude' => $data['lat'],
                    'longitude' => $data['lng'],
                    'published_at' => Carbon::parse($data['created_at']),
                    'created_at' => Carbon::parse($data['created_at']),
                    'expires_at' => now()->addDays(30),
                ],
            );

            $listing->images()->delete();
            $listing->images()->create([
                'path' => $this->img($data['image']),
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
    }

    private function img(string $id, int $width = 600): string
    {
        return sprintf(self::IMG, $id, $width);
    }
}
