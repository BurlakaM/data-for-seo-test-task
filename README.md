# SERP Rank Checker (Mini Project)

## 📌 About

This is a mini test project built with Laravel that integrates with the **DataForSEO API** to check a website’s ranking position in Google organic search results.


## 🛠 Tech Stack

- PHP 8+
- Laravel
- Blade
- DataForSEO API

---

## ⚙️ Installation

### 1️⃣ Clone the repository

```bash
git clone https://github.com/your-username/your-repository.git
cd your-repository
```

### 2️⃣ Install dependencies

```bash
composer install
npm install
```

### 3️⃣ Copy environment file

```bash
cp .env.example .env
```

### 4️⃣ Configure environment variables
Open  ```.env``` and configure:

```bash
APP_NAME="SERP Rank Checker"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DATA_FOR_SEO_TOKEN=your_token
DATA_FOR_SEO_BASE_URL=https://api.dataforseo.com/v3
```

### 5️⃣ Generate application key

```bash
php artisan key:generate
```

### 6️⃣ Run the application

```bash
npm run dev
```
Or for production:
```bash
npm run prod
```
And after that

```bash
php artisan serve
```
