<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Seeders\Concerns\SeedsCategoryAttributes;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use SeedsCategoryAttributes;

    private const IMG = 'https://images.unsplash.com/%s?w=%d&q=80';

    public function run(): void
    {
        $tree = [
            'Motors' => [
                'name_ar' => 'مركبات',
                'icon' => '🚗',
                'image' => 'photo-1492144534655-ae79c964c9d7',
                'children' => [
                    'Cars' => [
                        'name_ar' => 'سيارات',
                        'attributes' => $this->motorCarAttributes(),
                    ],
                    'Motorcycles' => [
                        'name_ar' => 'دراجات نارية',
                        'attributes' => $this->motorcycleAttributes(),
                    ],
                    'Parts & accessories' => [
                        'name_ar' => 'قطع غيار وإكسسوارات',
                        'attributes' => $this->partsAttributes(),
                    ],
                ],
            ],
            'Property' => [
                'name_ar' => 'عقارات',
                'icon' => '🏢',
                'image' => 'photo-1560518883-ce09059eeffa',
                'children' => [
                    'Apartments for sale' => [
                        'name_ar' => 'شقق للبيع',
                        'attributes' => $this->propertySaleAttributes(),
                    ],
                    'Apartments for rent' => [
                        'name_ar' => 'شقق للإيجار',
                        'attributes' => $this->propertyRentAttributes(),
                    ],
                    'Villas' => [
                        'name_ar' => 'فلل',
                        'attributes' => $this->villaAttributes(),
                    ],
                ],
            ],
            'Electronics' => [
                'name_ar' => 'إلكترونيات',
                'icon' => '📱',
                'image' => 'photo-1498049794561-7780e7231661',
                'children' => [
                    'Mobile phones' => [
                        'name_ar' => 'هواتف محمولة',
                        'attributes' => $this->phoneAttributes(),
                    ],
                    'Laptops' => [
                        'name_ar' => 'حواسيب محمولة',
                        'attributes' => $this->laptopAttributes(),
                    ],
                    'TVs' => [
                        'name_ar' => 'تلفزيونات',
                        'attributes' => $this->tvAttributes(),
                    ],
                ],
            ],
            'Furniture' => [
                'name_ar' => 'أثاث',
                'icon' => '🛋️',
                'image' => 'photo-1555041469-a586c61ea9bc',
                'children' => [
                    'Living room' => [
                        'name_ar' => 'غرفة المعيشة',
                        'attributes' => $this->livingRoomAttributes(),
                    ],
                    'Bedroom' => [
                        'name_ar' => 'غرفة النوم',
                        'attributes' => $this->bedroomAttributes(),
                    ],
                    'Office' => [
                        'name_ar' => 'مكتب',
                        'attributes' => $this->officeAttributes(),
                    ],
                ],
            ],
            'Jobs' => [
                'name_ar' => 'وظائف',
                'icon' => '💼',
                'image' => 'photo-1521737711862-e3b97375f902',
                'children' => [
                    'Full-time' => [
                        'name_ar' => 'دوام كامل',
                        'attributes' => $this->fullTimeJobAttributes(),
                    ],
                    'Part-time' => [
                        'name_ar' => 'دوام جزئي',
                        'attributes' => $this->partTimeJobAttributes(),
                    ],
                    'Remote' => [
                        'name_ar' => 'عن بُعد',
                        'attributes' => $this->remoteJobAttributes(),
                    ],
                ],
            ],
            'Fashion' => [
                'name_ar' => 'أزياء',
                'icon' => '👗',
                'image' => 'photo-1483985988354-763728e1935b',
                'children' => [
                    'Men' => [
                        'name_ar' => 'رجال',
                        'attributes' => $this->fashionAttributes(),
                    ],
                    'Women' => [
                        'name_ar' => 'نساء',
                        'attributes' => $this->fashionAttributes(),
                    ],
                    'Kids' => [
                        'name_ar' => 'أطفال',
                        'attributes' => $this->kidsFashionAttributes(),
                    ],
                ],
            ],
        ];

        $sort = 0;
        foreach ($tree as $rootName => $parent) {
            $root = Category::updateOrCreate(
                ['slug' => Str::slug($rootName), 'parent_id' => null],
                [
                    'name_en' => $rootName,
                    'name_ar' => $parent['name_ar'],
                    'icon' => $parent['icon'],
                    'image' => $this->img($parent['image']),
                    'sort_order' => $sort++,
                    'is_active' => true,
                ],
            );

            $childSort = 0;
            foreach ($parent['children'] as $childName => $child) {
                $childCategory = Category::updateOrCreate(
                    ['slug' => Str::slug($rootName.'-'.$childName), 'parent_id' => $root->id],
                    [
                        'name_en' => $childName,
                        'name_ar' => $child['name_ar'],
                        'icon' => $parent['icon'],
                        'sort_order' => $childSort++,
                        'is_active' => true,
                    ],
                );

                $this->seedAttributesForCategory($childCategory, $child['attributes']);
            }
        }
    }

    /** @param  array<int, array<string, mixed>>  $attributes */
    private function seedAttributesForCategory(Category $category, array $attributes): void
    {
        foreach ($attributes as $index => $attribute) {
            $this->seedCategoryAttribute($category, $attribute, $index);
        }
    }

    /** @return array<int, array<string, mixed>> */
    private function motorCarAttributes(): array
    {
        return [
            [
                'slug' => 'make',
                'name_en' => 'Make',
                'name_ar' => 'الشركة المصنعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Toyota', 'ar' => 'تويوتا'],
                    ['en' => 'Honda', 'ar' => 'هوندا'],
                    ['en' => 'Hyundai', 'ar' => 'هيونداي'],
                    ['en' => 'BMW', 'ar' => 'بي إم دبليو'],
                    ['en' => 'Mercedes-Benz', 'ar' => 'مرسيدس بنز', 'slug' => 'mercedes-benz'],
                ]),
            ],
            [
                'slug' => 'year',
                'name_en' => 'Year',
                'name_ar' => 'سنة الصنع',
                'type' => 'number',
                'is_required' => true,
            ],
            [
                'slug' => 'mileage',
                'name_en' => 'Mileage (km)',
                'name_ar' => 'المسافة المقطوعة (كم)',
                'type' => 'number',
                'is_required' => true,
            ],
            [
                'slug' => 'fuel-type',
                'name_en' => 'Fuel type',
                'name_ar' => 'نوع الوقود',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Petrol', 'ar' => 'بنزين'],
                    ['en' => 'Diesel', 'ar' => 'ديزل'],
                    ['en' => 'Hybrid', 'ar' => 'هجين'],
                    ['en' => 'Electric', 'ar' => 'كهربائي'],
                ]),
            ],
            [
                'slug' => 'transmission',
                'name_en' => 'Transmission',
                'name_ar' => 'ناقل الحركة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Automatic', 'ar' => 'أوتوماتيك'],
                    ['en' => 'Manual', 'ar' => 'يدوي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function motorcycleAttributes(): array
    {
        return [
            [
                'slug' => 'make',
                'name_en' => 'Make',
                'name_ar' => 'الشركة المصنعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Yamaha', 'ar' => 'ياماها'],
                    ['en' => 'Honda', 'ar' => 'هوندا'],
                    ['en' => 'Kawasaki', 'ar' => 'كاواساكي'],
                    ['en' => 'Harley-Davidson', 'ar' => 'هارلي ديفيدسون', 'slug' => 'harley-davidson'],
                ]),
            ],
            [
                'slug' => 'engine-cc',
                'name_en' => 'Engine (cc)',
                'name_ar' => 'سعة المحرك (سي سي)',
                'type' => 'number',
                'is_required' => true,
            ],
            [
                'slug' => 'year',
                'name_en' => 'Year',
                'name_ar' => 'سنة الصنع',
                'type' => 'number',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function partsAttributes(): array
    {
        return [
            [
                'slug' => 'part-type',
                'name_en' => 'Part type',
                'name_ar' => 'نوع القطعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Engine', 'ar' => 'محرك'],
                    ['en' => 'Tires', 'ar' => 'إطارات'],
                    ['en' => 'Battery', 'ar' => 'بطارية'],
                    ['en' => 'Accessories', 'ar' => 'إكسسوارات'],
                ]),
            ],
            [
                'slug' => 'compatible-make',
                'name_en' => 'Compatible make',
                'name_ar' => 'الشركة المتوافقة',
                'type' => 'text',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function propertySaleAttributes(): array
    {
        return [
            [
                'slug' => 'bedrooms',
                'name_en' => 'Bedrooms',
                'name_ar' => 'غرف النوم',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Studio', 'ar' => 'استوديو'],
                    ['en' => '1', 'ar' => '١'],
                    ['en' => '2', 'ar' => '٢'],
                    ['en' => '3', 'ar' => '٣'],
                    ['en' => '4+', 'ar' => '٤+', 'slug' => '4-plus'],
                ]),
            ],
            [
                'slug' => 'bathrooms',
                'name_en' => 'Bathrooms',
                'name_ar' => 'دورات المياه',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '1', 'ar' => '١'],
                    ['en' => '2', 'ar' => '٢'],
                    ['en' => '3+', 'ar' => '٣+', 'slug' => '3-plus'],
                ]),
            ],
            [
                'slug' => 'area-sqm',
                'name_en' => 'Area (m²)',
                'name_ar' => 'المساحة (م²)',
                'type' => 'number',
                'is_required' => true,
            ],
            [
                'slug' => 'furnished',
                'name_en' => 'Furnished',
                'name_ar' => 'مفروش',
                'type' => 'boolean',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function propertyRentAttributes(): array
    {
        return [
            ...$this->propertySaleAttributes(),
            [
                'slug' => 'rent-period',
                'name_en' => 'Rent period',
                'name_ar' => 'مدة الإيجار',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Monthly', 'ar' => 'شهري'],
                    ['en' => 'Yearly', 'ar' => 'سنوي'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function villaAttributes(): array
    {
        return [
            [
                'slug' => 'bedrooms',
                'name_en' => 'Bedrooms',
                'name_ar' => 'غرف النوم',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => '3', 'ar' => '٣'],
                    ['en' => '4', 'ar' => '٤'],
                    ['en' => '5', 'ar' => '٥'],
                    ['en' => '6+', 'ar' => '٦+', 'slug' => '6-plus'],
                ]),
            ],
            [
                'slug' => 'land-area-sqm',
                'name_en' => 'Land area (m²)',
                'name_ar' => 'مساحة الأرض (م²)',
                'type' => 'number',
            ],
            [
                'slug' => 'built-area-sqm',
                'name_en' => 'Built area (m²)',
                'name_ar' => 'المساحة المبنية (م²)',
                'type' => 'number',
                'is_required' => true,
            ],
            [
                'slug' => 'has-pool',
                'name_en' => 'Swimming pool',
                'name_ar' => 'مسبح',
                'type' => 'boolean',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function phoneAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Apple', 'ar' => 'أبل'],
                    ['en' => 'Samsung', 'ar' => 'سامسونج'],
                    ['en' => 'Huawei', 'ar' => 'هواوي'],
                    ['en' => 'Xiaomi', 'ar' => 'شاومي'],
                ]),
            ],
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
                    ['en' => '512 GB', 'ar' => '٥١٢ جيجابايت', 'slug' => '512-gb'],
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
                    ['en' => 'Blue', 'ar' => 'أزرق'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function laptopAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Apple', 'ar' => 'أبل'],
                    ['en' => 'Dell', 'ar' => 'ديل'],
                    ['en' => 'HP', 'ar' => 'إتش بي'],
                    ['en' => 'Lenovo', 'ar' => 'لينوفو'],
                ]),
            ],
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
    private function tvAttributes(): array
    {
        return [
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Samsung', 'ar' => 'سامسونج'],
                    ['en' => 'LG', 'ar' => 'إل جي'],
                    ['en' => 'Sony', 'ar' => 'سوني'],
                    ['en' => 'TCL', 'ar' => 'تي سي إل'],
                ]),
            ],
            [
                'slug' => 'screen-size',
                'name_en' => 'Screen size',
                'name_ar' => 'حجم الشاشة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => '32"', 'ar' => '٣٢ بوصة', 'slug' => '32-inch'],
                    ['en' => '43"', 'ar' => '٤٣ بوصة', 'slug' => '43-inch'],
                    ['en' => '55"', 'ar' => '٥٥ بوصة', 'slug' => '55-inch'],
                    ['en' => '65"', 'ar' => '٦٥ بوصة', 'slug' => '65-inch'],
                ]),
            ],
            [
                'slug' => 'resolution',
                'name_en' => 'Resolution',
                'name_ar' => 'الدقة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Full HD', 'ar' => 'فول إتش دي', 'slug' => 'full-hd'],
                    ['en' => '4K', 'ar' => '٤ك'],
                    ['en' => '8K', 'ar' => '٨ك'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function livingRoomAttributes(): array
    {
        return [
            [
                'slug' => 'item-type',
                'name_en' => 'Item type',
                'name_ar' => 'نوع القطعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Sofa', 'ar' => 'أريكة'],
                    ['en' => 'Coffee table', 'ar' => 'طاولة قهوة', 'slug' => 'coffee-table'],
                    ['en' => 'TV stand', 'ar' => 'حامل تلفزيون', 'slug' => 'tv-stand'],
                    ['en' => 'Bookshelf', 'ar' => 'رف كتب'],
                ]),
            ],
            [
                'slug' => 'material',
                'name_en' => 'Material',
                'name_ar' => 'الخامة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Wood', 'ar' => 'خشب'],
                    ['en' => 'Leather', 'ar' => 'جلد'],
                    ['en' => 'Fabric', 'ar' => 'قماش'],
                    ['en' => 'Metal', 'ar' => 'معدن'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function bedroomAttributes(): array
    {
        return [
            [
                'slug' => 'item-type',
                'name_en' => 'Item type',
                'name_ar' => 'نوع القطعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Bed frame', 'ar' => 'إطار سرير', 'slug' => 'bed-frame'],
                    ['en' => 'Mattress', 'ar' => 'مرتبة'],
                    ['en' => 'Wardrobe', 'ar' => 'خزانة ملابس'],
                    ['en' => 'Nightstand', 'ar' => 'طاولة جانبية'],
                ]),
            ],
            [
                'slug' => 'bed-size',
                'name_en' => 'Bed size',
                'name_ar' => 'مقاس السرير',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Single', 'ar' => 'مفرد'],
                    ['en' => 'Double', 'ar' => 'مزدوج'],
                    ['en' => 'Queen', 'ar' => 'كوين'],
                    ['en' => 'King', 'ar' => 'كينج'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function officeAttributes(): array
    {
        return [
            [
                'slug' => 'item-type',
                'name_en' => 'Item type',
                'name_ar' => 'نوع القطعة',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => 'Desk', 'ar' => 'مكتب'],
                    ['en' => 'Office chair', 'ar' => 'كرسي مكتب', 'slug' => 'office-chair'],
                    ['en' => 'Filing cabinet', 'ar' => 'خزانة ملفات', 'slug' => 'filing-cabinet'],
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
                    ['en' => 'Glass', 'ar' => 'زجاج'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function fullTimeJobAttributes(): array
    {
        return [
            [
                'slug' => 'job-title',
                'name_en' => 'Job title',
                'name_ar' => 'المسمى الوظيفي',
                'type' => 'text',
                'is_required' => true,
            ],
            [
                'slug' => 'experience-level',
                'name_en' => 'Experience level',
                'name_ar' => 'مستوى الخبرة',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'Entry level', 'ar' => 'مبتدئ', 'slug' => 'entry-level'],
                    ['en' => 'Mid level', 'ar' => 'متوسط', 'slug' => 'mid-level'],
                    ['en' => 'Senior', 'ar' => 'خبير'],
                ]),
            ],
            [
                'slug' => 'salary-range',
                'name_en' => 'Salary range',
                'name_ar' => 'نطاق الراتب',
                'type' => 'text',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function partTimeJobAttributes(): array
    {
        return [
            ...$this->fullTimeJobAttributes(),
            [
                'slug' => 'hours-per-week',
                'name_en' => 'Hours per week',
                'name_ar' => 'ساعات العمل أسبوعياً',
                'type' => 'number',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function remoteJobAttributes(): array
    {
        return [
            ...$this->fullTimeJobAttributes(),
            [
                'slug' => 'timezone',
                'name_en' => 'Timezone',
                'name_ar' => 'المنطقة الزمنية',
                'type' => 'select',
                'options' => $this->selectOptions([
                    ['en' => 'GMT+3', 'ar' => 'توقيت السعودية', 'slug' => 'gmt-plus-3'],
                    ['en' => 'GMT+2', 'ar' => 'توقيت مصر', 'slug' => 'gmt-plus-2'],
                    ['en' => 'Flexible', 'ar' => 'مرن'],
                ]),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function fashionAttributes(): array
    {
        return [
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
                    ['en' => 'Blue', 'ar' => 'أزرق'],
                    ['en' => 'Red', 'ar' => 'أحمر'],
                ]),
            ],
            [
                'slug' => 'brand',
                'name_en' => 'Brand',
                'name_ar' => 'العلامة التجارية',
                'type' => 'text',
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function kidsFashionAttributes(): array
    {
        return [
            ...$this->fashionAttributes(),
            [
                'slug' => 'age-group',
                'name_en' => 'Age group',
                'name_ar' => 'الفئة العمرية',
                'type' => 'select',
                'is_required' => true,
                'options' => $this->selectOptions([
                    ['en' => '0–2 years', 'ar' => '٠–٢ سنة', 'slug' => '0-2-years'],
                    ['en' => '3–5 years', 'ar' => '٣–٥ سنوات', 'slug' => '3-5-years'],
                    ['en' => '6–12 years', 'ar' => '٦–١٢ سنة', 'slug' => '6-12-years'],
                ]),
            ],
        ];
    }

    private function img(string $id, int $width = 600): string
    {
        return sprintf(self::IMG, $id, $width);
    }
}
