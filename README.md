# ON-AutoGreen-Biang4-444520

## نظرة عامة
تم إنشاء هذا المشروع تلقائياً باستخدام وكيل الذكاء الاصطناعي المتقدم.

## نوع المشروع
dashboard

## الوحدات الرئيسية
vehicles, maintenance, fuel, routes, drivers

## الجداول في قاعدة البيانات
vehicle, maintenance, fuel, route, driver, user, vehicle_driver, route_vehicle

## كيفية التشغيل
1. تأكد من تثبيت Docker و Docker Compose.
2. انتقل إلى مجلد المشروع:
   ```bash
   cd "ON-AutoGreen-Biang4-444520"
   ```
3. شغل الحاويات:
   ```bash
   docker-compose up -d
   ```
4. افتح المتصفح على: [http://localhost](http://localhost)

## هيكل المشروع
- `database/schema.sql` – مخطط قاعدة البيانات
- `backend/` – واجهة برمجة التطبيقات (PHP)
- `frontend/` – الواجهة الأمامية (PHP + HTML + JS)
- `docker-compose.yml` – تشغيل المشروع بضغطة واحدة

## الصلاحيات المبدئية
- الضيف: ['home', 'vehicles_list', 'login']...
- المستخدم: ['home', 'vehicles_list', 'vehicle_details']...
- المدير: ['admin_dashboard', 'vehicles_manage', 'maintenance_manage']...

## ملاحظات
تم إنشاء هذا المشروع بواسطة وكيل master_agent. يمكنك تعديله يدوياً حسب الحاجة.


## 📧 للتواصل
almednyakrm@gmail.com
