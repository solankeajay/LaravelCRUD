
## 🚀 How to Run the Project

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/solankeajay/LaravelCRUD.git
cd LaravelCRUD
```

### 2️⃣ Install Dependencies
```bash
composer install

```

### 3️⃣ Set up environment file
```bash
cp .env.example .env

```

### Update .env file:

Database accsess
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_simple_crud
DB_USERNAME=root
DB_PASSWORD=

```

App Url 

```
APP_URL=http://localhost
```


### 4️⃣ Generate app key
```bash
php artisan key:generate

```

### 5️⃣ Run migrations
```bash
php artisan migrate

```

### 6️⃣ Link Storage for Media Uploads

```bash
php artisan storage:link

```

### 7️⃣ Start the Local Server
```bash
php artisan serve

```

Your API will be running at:

👉 http://127.0.0.1:8000/users

