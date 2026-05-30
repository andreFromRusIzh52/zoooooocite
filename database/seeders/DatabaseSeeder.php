<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;
use App\Models\Promotion;
use App\Models\PromoCode;
use App\Models\SiteSetting;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === ПОЛЬЗОВАТЕЛИ ===
        User::create([
            'name'     => 'Администратор',
            'email'    => 'admin@lapkin.ru',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'phone'    => '+7 (999) 123-45-67',
        ]);

        User::create([
            'name'     => 'Иван Петров',
            'email'    => 'ivan@test.ru',
            'password' => bcrypt('password'),
            'role'     => 'user',
            'phone'    => '+7 (912) 345-67-89',
        ]);

        // === КАТЕГОРИИ ===
        $categories = [
            ['name' => 'Корм для животных', 'sort_order' => 1],
            ['name' => 'Игрушки',           'sort_order' => 2],
            ['name' => 'Аксессуары',        'sort_order' => 3],
            ['name' => 'Средства ухода',    'sort_order' => 4],
            ['name' => 'Клетки и переноски','sort_order' => 5],
        ];

        $parentCategories = [];
        foreach ($categories as $cat) {
            $parentCategories[$cat['name']] = Category::create([
                'name'       => $cat['name'],
                'slug'       => Str::slug($cat['name']),
                'sort_order' => $cat['sort_order'],
            ]);
        }

        // Подкатегории
        $subcategories = [
            'Корм для животных'  => ['Сухой корм', 'Влажный корм', 'Лакомства', 'Витамины'],
            'Игрушки'            => ['Мячики', 'Мышки', 'Когтеточки', 'Интерактивные'],
            'Аксессуары'         => ['Ошейники', 'Поводки', 'Лежанки', 'Миски'],
            'Средства ухода'     => ['Шампуни', 'Расчёски', 'Наполнители', 'Подушечки для лап'],
            'Клетки и переноски' => ['Клетки', 'Переноски', 'Вольеры'],
        ];

        $allCategories = [];
        foreach ($subcategories as $parentName => $subs) {
            $parentId = $parentCategories[$parentName]->id;
            foreach ($subs as $sub) {
                $allCategories[$sub] = Category::create([
                    'parent_id' => $parentId,
                    'name'      => $sub,
                    'slug'      => Str::slug($sub),
                ]);
            }
        }

        $catFoodDry = $allCategories['Сухой корм'];

        // === ТОВАРЫ ===
        $products = [
            [
                'name'             => 'Royal Canin Корм для кошек',
                'slug'             => 'royal-canin-korm-dlia-kosek',
                'category'         => 'Сухой корм',
                'animal_type'      => 'cat',
                'brand'            => 'Royal Canin',
                'price'            => 3200,
                'discount_percent' => 20,
                'age_type'         => 'adult',
                'is_popular'       => true,
                'is_new'           => false,
                'stock_quantity'   => 50,
            ],
            [
                'name'           => 'Pro Plan Корм для собак',
                'category'       => 'Сухой корм',
                'animal_type'    => 'dog',
                'brand'          => 'Pro Plan',
                'price'          => 4500,
                'age_type'       => 'adult',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 40,
            ],
            [
                'name'           => 'Whiskas Влажный корм для котят',
                'category'       => 'Влажный корм',
                'animal_type'    => 'cat',
                'brand'          => 'Whiskas',
                'price'          => 85,
                'age_type'       => 'kitten',
                'is_popular'     => false,
                'is_new'         => true,
                'stock_quantity' => 200,
            ],
            [
                'name'           => 'Pedigree Палочки для собак',
                'category'       => 'Лакомства',
                'animal_type'    => 'dog',
                'brand'          => 'Pedigree',
                'price'          => 210,
                'age_type'       => 'adult',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 120,
            ],
            [
                'name'           => 'Сыпучий наполнитель "Котоклоу"',
                'category'       => 'Наполнители',
                'animal_type'    => 'cat',
                'brand'          => 'Котоклоу',
                'price'          => 350,
                'age_type'       => 'all',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 80,
            ],
            [
                'name'           => 'Интерактивная игрушка для кошек',
                'category'       => 'Интерактивные',
                'animal_type'    => 'cat',
                'brand'          => 'Triol',
                'price'          => 890,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => true,
                'stock_quantity' => 30,
            ],
            [
                'name'           => 'Мяч для собак средний',
                'category'       => 'Мячики',
                'animal_type'    => 'dog',
                'brand'          => 'Flexi',
                'price'          => 320,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 60,
            ],
            [
                'name'           => 'Когтеточка "Квадро"',
                'category'       => 'Когтеточки',
                'animal_type'    => 'cat',
                'brand'          => 'Зоотовары',
                'price'          => 2800,
                'age_type'       => 'all',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 25,
            ],
            [
                'name'           => 'Ошейник кожаный для собак',
                'category'       => 'Ошейники',
                'animal_type'    => 'dog',
                'brand'          => 'Collar',
                'price'          => 650,
                'age_type'       => 'adult',
                'is_popular'     => false,
                'is_new'         => true,
                'stock_quantity' => 70,
            ],
            [
                'name'           => 'Лежанка мягкая для кошек',
                'category'       => 'Лежанки',
                'animal_type'    => 'cat',
                'brand'          => 'Comfort',
                'price'          => 1500,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 35,
            ],
            [
                'name'           => 'Поводок-рулетка 5м',
                'category'       => 'Поводки',
                'animal_type'    => 'dog',
                'brand'          => 'Flexi',
                'price'          => 1800,
                'age_type'       => 'adult',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 45,
            ],
            [
                'name'           => 'Миска нержавеющая 500мл',
                'category'       => 'Миски',
                'animal_type'    => 'other',
                'brand'          => 'Зоотовары',
                'price'          => 180,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 150,
            ],
            [
                'name'           => 'Шампунь для собак "Чистая шерсть"',
                'category'       => 'Шампуни',
                'animal_type'    => 'dog',
                'brand'          => 'Зоотовары',
                'price'          => 420,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 50,
            ],
            [
                'name'           => 'Расчётка для пушистых собак',
                'category'       => 'Расчёски',
                'animal_type'    => 'dog',
                'brand'          => 'Grooming',
                'price'          => 560,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => true,
                'stock_quantity' => 40,
            ],
            [
                'name'           => 'Клетка для хомяка "Домик"',
                'category'       => 'Клетки',
                'animal_type'    => 'rodent',
                'brand'          => 'Ferplast',
                'price'          => 3200,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 15,
            ],
            [
                'name'           => 'Переноска для кошек',
                'category'       => 'Переноски',
                'animal_type'    => 'cat',
                'brand'          => 'Triol',
                'price'          => 1900,
                'age_type'       => 'all',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 30,
            ],
            [
                'name'           => 'Витамины для щенков',
                'category'       => 'Витамины',
                'animal_type'    => 'dog',
                'brand'          => 'Beaphar',
                'price'          => 580,
                'age_type'       => 'puppy',
                'is_popular'     => false,
                'is_new'         => true,
                'stock_quantity' => 90,
            ],
            [
                'name'           => 'Корм для птиц "Канарейка"',
                'category'       => 'Сухой корм',
                'animal_type'    => 'bird',
                'brand'          => 'Padovan',
                'price'          => 290,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 60,
            ],
            [
                'name'           => 'Подушечки для лап "Защита"',
                'category'       => 'Подушечки для лап',
                'animal_type'    => 'dog',
                'brand'          => 'Зоотовары',
                'price'          => 340,
                'age_type'       => 'all',
                'is_popular'     => false,
                'is_new'         => false,
                'stock_quantity' => 55,
            ],
            [
                'name'           => 'Мышка с кошачьей мятой',
                'category'       => 'Мышки',
                'animal_type'    => 'cat',
                'brand'          => 'Зоотовары',
                'price'          => 120,
                'age_type'       => 'all',
                'is_popular'     => true,
                'is_new'         => false,
                'stock_quantity' => 140,
            ],
        ];

        foreach ($products as $p) {
            $categoryId = $allCategories[$p['category']]->id ?? $parentCategories[$p['category']]->id;

            Product::create([
                'category_id'      => $categoryId,
                'name'             => $p['name'],
                'slug'             => $p['slug'] ?? Str::slug($p['name']),
                'description'      => 'Высококачественный товар для ваших питомцев. ' . $p['name'] . ' — отличный выбор заботливого хозяина.',
                'price'            => $p['price'],
                'old_price'        => isset($p['discount_percent'])
                    ? round($p['price'] / (1 - $p['discount_percent'] / 100))
                    : (rand(0, 1) ? $p['price'] * 1.3 : null),
                'image'            => null,
                'animal_type'      => $p['animal_type'],
                'brand'            => $p['brand'],
                'age_type'         => $p['age_type'],
                'is_popular'       => $p['is_popular'],
                'is_new'           => $p['is_new'],
                'stock_quantity'   => $p['stock_quantity'] ?? rand(5, 100),
                'discount_percent' => $p['discount_percent'] ?? null,
            ]);
        }

        // === СТАТЬИ ===
        $articles = [
            [
                'title'   => 'Как выбрать корм для кошки',
                'content' => 'Выбор правильного корма для кошки — залог здоровья и долголетия вашего питомца. При выборе стоит учитывать возраст, породу и состояние здоровья животного...',
            ],
            [
                'title'   => 'Правильное питание щенка',
                'content' => 'Щенки нуждаются в особом питании, богатом белками и витаминами для правильного роста и развития...',
            ],
            [
                'title'   => 'Уход за шерстью собаки весной',
                'content' => 'Весной собаки начинают активно линять. Чтобы облегчить этот процесс, регулярно вычёсывайте питомца специальной расчёской...',
            ],
            [
                'title'   => 'Как приучить котёнка к лотку',
                'content' => 'Приучение котёнка к лотку — один из первых этапов воспитания. Поставьте лоток в тихом, доступном месте...',
            ],
            [
                'title'   => 'Чем занять грызуна дома',
                'content' => 'Хомяки, морские свинки и кролики нуждаются в активности. Обустройте клетку колесом, тоннелями и домиками...',
            ],
        ];

        foreach ($articles as $article) {
            Article::create([
                'title'        => $article['title'],
                'slug'         => Str::slug($article['title']),
                'content'      => $article['content'],
                'is_published' => true,
            ]);
        }

        // === АКЦИИ ===
        Promotion::create([
            'title'            => 'Скидка 20% на весь сухой корм',
            'slug'             => 'skidka-20-suhoy-korm',
            'description'      => 'Только до конца месяца! Скидка 20% на весь ассортимент сухих кормов для кошек и собак.',
            'discount_percent' => 20,
            'start_date'       => now()->subDays(5),
            'end_date'         => now()->addDays(10),
            'is_active'        => true,
        ]);

        Promotion::create([
            'title'       => 'Подарок при покупке от 3000 руб.',
            'slug'        => 'podarok-ot-3000',
            'description' => 'При покупке товаров на сумму от 3000 рублей — мягкая игрушка для питомца в подарок!',
            'start_date'  => now(),
            'end_date'    => now()->addDays(15),
            'is_active'   => true,
        ]);

        // === ПРОМОКОДЫ ===
        PromoCode::create([
            'code'             => 'NEWPUPPY',
            'discount_percent' => 10,
            'is_active'        => true,
            'min_order_amount' => 1000,
            'max_uses'         => 100,
            'valid_until'      => now()->addMonths(1),
        ]);

        PromoCode::create([
            'code'             => 'SUMMER2026',
            'discount_percent' => 15,
            'is_active'        => true,
            'min_order_amount' => 2000,
            'max_uses'         => 50,
            'valid_until'      => now()->addMonths(2),
        ]);

        // === ТЕГИ ===
        $tags = [
            ['name' => 'Кошки',     'slug' => 'koshki'],
            ['name' => 'Собаки',    'slug' => 'sobaki'],
            ['name' => 'Корм',      'slug' => 'korm'],
            ['name' => 'Здоровье',  'slug' => 'zdorove'],
            ['name' => 'Уход',      'slug' => 'ukhod'],
            ['name' => 'Аксессуары','slug' => 'aksessuary'],
            ['name' => 'Скидки',    'slug' => 'skidki'],
            ['name' => 'Новинки',   'slug' => 'novinki'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }

        // Привязать теги к статьям
        $article1 = Article::where('slug', 'kak-vybrat-korm-dlia-koshki')->first();
        $article2 = Article::where('slug', 'pravilnoe-pitanie-shchenka')->first();
        $article3 = Article::where('slug', 'ukhod-za-sherstiu-sobaki-vesnoi')->first();

        // чтобы не было дублей при повторном seed, используем syncWithoutDetaching
        if ($article1) {
            $article1->tags()->syncWithoutDetaching([1, 3]); // Кошки, Корм
        }
        if ($article2) {
            $article2->tags()->syncWithoutDetaching([2, 3]); // Собаки, Корм
        }
        if ($article3) {
            $article3->tags()->syncWithoutDetaching([2, 5]); // Собаки, Уход
        }

        // Привязать теги к акциям
        $promo1 = Promotion::where('slug', 'skidka-20-suhoy-korm')->first();
        $promo2 = Promotion::where('slug', 'podarok-ot-3000')->first();

        if ($promo1) {
            $promo1->tags()->syncWithoutDetaching([7, 3]); // Скидки, Корм
        }
        if ($promo2) {
            $promo2->tags()->syncWithoutDetaching([7, 8]); // Скидки, Новинки
        }

        // === НАСТРОЙКИ САЙТА (key/value) ===
        $settingsKeyValue = [
            ['key' => 'phone',               'value' => '+7 (900) 123-45-67'],
            ['key' => 'email',               'value' => 'info@lapkin.ru'],
            ['key' => 'address',             'value' => 'г. Москва, ул. Пушкина, д. 15'],
            ['key' => 'work_hours_weekdays', 'value' => 'Пн-Сб: 9:00 — 21:00'],
            ['key' => 'work_hours_sunday',   'value' => 'Вс: 10:00 — 18:00'],
            ['key' => 'call_button_phone',   'value' => '+79001234567'],
            ['key' => 'vk_link',             'value' => 'https://vk.com/lapkin'],
            ['key' => 'tg_link',             'value' => 'https://t.me/lapkin'],
        ];

        foreach ($settingsKeyValue as $setting) {
            SiteSetting::create($setting);
        }

        // Плюс базовый набор настроек из старого массива (если нужен)
        $settings = [
            'site_name'        => 'Лапкин — Зоомагазин',
            'site_description' => 'Интернет-магазин товаров для животных. Корм, аксессуары, игрушки, средства ухода для кошек, собак, грызунов и птиц.',
            'meta_title'       => 'Лапкин — Зоомагазин товаров для животных',
            'meta_description' => 'Корм, аксессуары, игрушки и средства ухода для кошек, собак, грызунов и птиц. Быстрая доставка по России.',
            'about_text'       => 'Зоомагазин "Лапкин" — это магазин для тех, кто любит своих питомцев. Мы работаем с 2020 года и предлагаем широкий ассортимент товаров для животных по доступным ценам.',
            'map_url'          => 'https://www.google.com/maps/embed?pb=!1m18',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // === ОТЗЫВЫ ===
        $reviews = [
            ['product_id' => 1, 'user_id' => 2, 'rating' => 5, 'text' => 'Отличный корм! Кошка ест с удовольствием.'],
            ['product_id' => 2, 'user_id' => 2, 'rating' => 4, 'text' => 'Хороший корм для собаки, шерсть стала блестящей.'],
            ['product_id' => 5, 'user_id' => 2, 'rating' => 5, 'text' => 'Лучший наполнитель, запаха нет вообще.'],
            ['product_id' => 8, 'user_id' => 2, 'rating' => 3, 'text' => 'Когтеточка неплохая, но немного шаткая.'],
        ];

        foreach ($reviews as $r) {
            Review::create(array_merge($r, ['is_approved' => true]));
        }

        Review::create([
            'product_id'  => 1,
            'user_id'     => 2,
            'rating'      => 5,
            'text'        => 'Отличный зоомагазин! Быстрая доставка, качественные товары. Уже третий раз заказываю, всегда всё приходит вовремя.',
            'is_approved' => true,
        ]);

        Review::create([
            'product_id'  => 1,
            'user_id'     => 2,
            'rating'      => 4,
            'text'        => 'Хороший ассортимент, цены ниже чем в других магазинах. Рекомендую!',
            'is_approved' => true,
        ]);
    }
}