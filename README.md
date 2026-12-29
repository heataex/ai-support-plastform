# AI Support Platform

## 1. Yêu cầu
- PHP **8.4.x**
- Composer
- Node.js và npm
- MySQL
- Redis (nếu `.env` cấu hình Queue/Cache sử dụng Redis)

## 2. Cài đặt lần đầu

```bash
composer install
npm install
```

Tạo database MySQL tên **`ai_support_plastform`**. Sau đó tạo file `.env` (nếu chưa có) và cấu hình:

```bash
cp .env.example .env
php artisan key:generate
```

Cấu hình database trong `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_support_plastform
DB_USERNAME=root
DB_PASSWORD=
```

Cài Laravel Reverb nếu dự án chưa có:

```bash
composer require laravel/reverb
php artisan reverb:install
```

Chạy migration và tạo storage link:

```bash
php artisan migrate
php artisan storage:link
```

## 3. Lệnh chạy dự án

Mở các cửa sổ Terminal riêng tại thư mục dự án và chạy:

**Terminal 1 – Laravel**

```bash
php artisan serve
```

**Terminal 2 – Queue Worker**

```bash
php artisan queue:work
```

**Terminal 3 – Laravel Reverb**

```bash
php artisan reverb:start
```

**Terminal 4 – Vite**

```bash
npm run dev
```

**Terminal 5 – Scheduler (nếu dự án sử dụng tác vụ định kỳ)**

```bash
php artisan schedule:work
```

## 4. Lệnh thường dùng

```bash
# Xóa cache Laravel
php artisan optimize:clear

# Khởi động lại Queue Worker
php artisan queue:restart

# Xem các Job thất bại
php artisan queue:failed

# Chạy build frontend
npm run build

# Kiểm tra route
php artisan route:list
```

## 5. Lưu ý

- Giữ các Terminal đang chạy để Queue, Reverb và Vite tiếp tục hoạt động.
- Sau khi thay đổi `.env`, chạy `php artisan optimize:clear` rồi khởi động lại các tiến trình liên quan.
- Không commit file `.env` hoặc công khai API key, mật khẩu và token.
- Khi deploy production, chạy Queue Worker, Reverb và Scheduler bằng Supervisor/systemd hoặc process manager tương đương; không dùng `php artisan serve` làm web server production.
