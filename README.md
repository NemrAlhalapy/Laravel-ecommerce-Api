# E-Commerce REST API — Laravel

REST API كامل لمتجر إلكتروني، مبني بلارافيل، يغطي إدارة الكتالوج (فئات، منتجات، ألوان، مقاسات)، نظام مصادقة وصلاحيات (Admin/Customer)، وسلة شرائية مع منطق مخزون حقيقي.

## المزايا الرئيسية

- **مصادقة وصلاحيات**: Laravel Sanctum + نظام أدوار (Admin/Customer) عبر Middleware مخصص
- **كتالوج منتجات مرن**: يدعم منتجات بمقاسات متعددة (ملابس) ومنتجات بدون مقاسات (إكسسوارات) بنفس النظام
- **Product Variants مستقلة بالكامل**: كل لون/تصميم له اسمه وسعره وصورته الخاصة (مطابق لنموذج متاجر حقيقية مثل Zara)
- **Soft Deletes** على كل الموارد الأساسية، مع دعم كامل للاستعادة والحذف النهائي
- **سلة شرائية**: فحص مخزون قبل الإضافة، ودمج تلقائي للكميات عند تكرار المنتج

## القرارات التصميمية المهمة

### 1. لماذا products منفصل عن products_variants؟

products يمثل تصنيف فرعي تنظيمي (مثل "Jeans" كفكرة عامة)، بينما products_variants يحتوي البيانات الفعلية المعروضة (الاسم، السعر، الصورة) لكل تصميم/لون على حدة — نفس النمط المستخدم في متاجر مثل Zara، حيث كل تصميم جينز له سعره وصورته المستقلة.

### 2. لماذا نظامان للمخزون؟

- منتجات تحتاج مقاسات (قمصان، بناطيل): المخزون يُدار عبر جدول وسيط variant_sizes، بكمية مستقلة لكل تركيبة (variant + size)
- منتجات لا تحتاج مقاسات (ساعات، إكسسوارات): المخزون يُدار مباشرة عبر products_variants.stock_quantity

### 3. لماذا discounts لها FK اختياري على products و categories؟

خصم واحد يمكن أن يُطبّق على منتج محدد أو فئة كاملة، لكن ليس كلاهما معاً — التحقق من هذا يتم على مستوى التطبيق (Application Level).

## التشغيل المحلي

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

بعد التشغيل، يوجد مستخدم أدمن تجريبي (للعرض فقط، غيّر بياناته فوراً لو نشرت المشروع فعلياً):

- Email: admin@store.com
- Password: Admin@12345

## نقاط النهاية الرئيسية

| الطريقة | المسار | الوصف |
|---|---|---|
| POST | /api/register | تسجيل حساب جديد (دور customer تلقائياً) |
| POST | /api/login | تسجيل دخول |
| GET | /api/categories | عرض الفئات |
| GET | /api/products?category_id=X | عرض المنتجات حسب الفئة |
| GET | /api/product-variants?product_id=X | عرض كل تصاميم/ألوان منتج معين |
| GET, POST | /api/cart | عرض/إضافة منتج للسلة (يتطلب تسجيل دخول) |

## التقنيات المستخدمة

- Laravel 11/12
- MySQL
- Laravel Sanctum (مصادقة API)
- Postman (للاختبار)

## بنية قاعدة البيانات

المشروع يستخدم Composite Primary Keys (في variant_sizes)، SoftDeletes مع Composite Unique Constraints لتجنب تعارضات الحذف الناعم، وعلاقات Many-to-Many عبر جداول وسيطة.
