# نظام إدارة المبيعات عبر الإنترنت (إضافة، تحديث، حذف المنتجات، تتبع المبيعات)
==========================

### Overview & Project Purpose

نظام إدارة المبيعات عبر الإنترنت هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة المبيعات عبر الإنترنت من خلال إضافة، تحديث، حذف المنتجات، وتتبع المبيعات. يهدف التطبيق إلى توفير تجربة مستخدمة سلسة وسهلة الاستخدام، مما يسهل على المبيعات إدارة عملياتها بشكل فعال.

### Project Structure Mapping


.
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── product.py
│   │   ├── sale.py
│   │   └── user.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── product_routes.py
│   │   ├── sale_routes.py
│   │   └── user_routes.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── product_service.py
│   │   ├── sale_service.py
│   │   └── user_service.py
│   ├── utils
│   │   ├── __init__.py
│   │   └── database.py
│   └── views
│       ├── __init__.py
│       ├── product_views.py
│       ├── sale_views.py
│       └── user_views.py
├── config
│   ├── __init__.py
│   └── settings.py
├── docker
│   ├── docker-compose.yml
│   └── Dockerfile
├── requirements.txt
└── README.md


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **Install Docker and Docker Compose**: تأكد من أنك قمت بتثبيت Docker و Docker Compose على جهازك.
2. **Clone Repository**: Clone هذا التطبيق من GitHub باستخدام الأمر التالي:
bash
git clone https://github.com/your-username/online-sales-management.git

3. **Navigate to Project Directory**: انتقل إلى مجلد المشروع باستخدام الأمر التالي:
bash
cd online-sales-management

4. **Build Docker Image**: بني صورة Docker باستخدام الأمر التالي:
bash
docker-compose build

5. **Run Docker Container**: بدأ تشغيل.container Docker باستخدام الأمر التالي:
bash
docker-compose up

6. **Access Application**: افتح متصفحك واكتب العنوان التالي:
bash
http://localhost:5000

7. **Login**: سجل الدخول باستخدام اسم المستخدم و كلمة المرور المحددة في ملف `config/settings.py`.

### Listing of Modules, Tables, and Roles

#### Modules

* **Product Module**: يتيح هذا المودول إضافة، تحديث، حذف المنتجات.
* **Sale Module**: يتيح هذا المودول تتبع المبيعات.
* **User Module**: يتيح هذا المودول إدارة المستخدمين.

#### Tables

* **Products Table**: يحتفظ هذا الجدول ببيانات المنتجات.
* **Sales Table**: يحتفظ هذا الجدول ببيانات المبيعات.
* **Users Table**: يحتفظ هذا الجدول ببيانات المستخدمين.

#### Roles

* **Admin Role**: يتيح هذا الدور إدارة جميع الموديلات.
* **Sales Role**: يتيح هذا الدور إدارة المبيعات فقط.
* **User Role**: يتيح هذا الدور إدارة حساب المستخدم فقط.

### Contact Developer Details

* **Name**: [Your Name]
* **Email**: [your-email@example.com](mailto:your-email@example.com)
* **Phone**: [Your Phone Number]
* **GitHub**: [your-username](https://github.com/your-username)

### License

نظام إدارة المبيعات عبر الإنترنت هو تطبيق مفتوح المصدر، ويمكن استخدامها وتمديدها وفقًا لشروط ترخيص MIT.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
