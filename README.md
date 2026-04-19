# Real Estate Backend (DDD + Laravel 11 + Docker)

Dự án sàn thương mại điện tử Bất động sản (Bán và Cho thuê) được xây dựng với kiến trúc **Domain-Driven Design (DDD)** và vận hành trên môi trường **Docker**.

## 🚀 Công nghệ sử dụng
- **Framework**: Laravel 11 (PHP 8.3)
- **Database**: MySQL 8.0
- **Cache/Queue**: Redis
- **Testing**: Pest PHP
- **Infrastructure**: Docker & Docker Compose

## 🏗️ Kiến trúc Hệ thống (DDD)

Sơ đồ tổ chức code trong thư mục `src/`:

- **Domain Layer**: Chứa Entities, Value Objects, Domain Events và Repository Interfaces. Đây là trung tâm của nghiệp vụ, không phụ thuộc vào framework.
- **Application Layer**: Chứa Services và DTOs để điều phối các luồng công việc (Use Cases).
- **Infrastructure Layer**: Hiện thực các chi tiết kỹ thuật như Eloquent Repositories, Database Migrations, Redis tích hợp.
- **Interfaces Layer**: Chứa Controllers, API Resources và Request Validation (Presentation Layer).

## 🛠️ Cài đặt và Chạy dự án

### 1. Yêu cầu hệ thống
- Docker & Docker Compose đã được cài đặt.

### 2. Khởi động các Containers
```bash
docker-compose up -d
```

### 3. Cài đặt PHP Dependencies
```bash
docker-compose exec app composer install
```

### 4. Thiết lập Môi trường
Tạo file `.env` từ `.env.example` và cấu hình các thông số database (nếu cần).
```bash
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate
```

### 5. Chạy Migrations
```bash
docker-compose exec app php artisan migrate
```

## 🧪 Chạy Tests (Pest)

Hệ thống đã được tích hợp Pest để kiểm tra tính đúng đắn của nghiệp vụ.

- **Chạy toàn bộ tests**:
  ```bash
  docker-compose exec app ./vendor/bin/pest
  ```

- **Chạy Unit Tests**:
  ```bash
  docker-compose exec app ./vendor/bin/pest tests/Unit
  ```

- **Chạy Feature Tests**:
  ```bash
  docker-compose exec app ./vendor/bin/pest tests/Feature
  ```

## 📂 Danh sách Module chính
- **Account**: Quản lý người dùng và phân quyền (Landlord/Tenant).
- **Property**: Quản lý thông tin nhà đất, loại hình và trạng thái.
- **Booking**: Quản lý lịch hẹn xem phòng.
- **Interaction**: Hệ thống đánh giá và thông báo.

---
*Thiết kế và hiện thực bởi Senior Backend Architect (Antigravity).*
