# Tài liệu Tính năng Hệ thống Backend Bất động sản

Tài liệu này tổng hợp các tính năng quan trọng đã được hiện thực trong hệ thống sử dụng Laravel 11 và kiến trúc Domain-Driven Design (DDD).

---

## 1. Xác thực & Phân quyền (Identity & Access Management)
Hệ thống sử dụng **JWT (JSON Web Token)** để xác thực và hỗ trợ cơ chế phân quyền dựa trên vai trò (**RBAC**).

### Đặc điểm nổi bật:
- **Đa vai trò (Multiple Roles)**: Một người dùng có thể đồng thời là `Landlord` và `Tenant`.
- **Middleware `role`**: Bảo vệ các API endpoint dựa trên vai trò của người dùng.
- **Tích hợp JWT**: Token chứa thông tin vai trò để Frontend xử lý nhanh.

### Các vai trò:
- **Landlord (Người bán)**: Có quyền đăng tin, quản lý danh sách bất động sản và phản hồi tin nhắn.
- **Tenant (Người mua)**: Có quyền tìm kiếm, xem thông tin liên hệ và khởi tạo cuộc hội thoại.

---

## 2. Hệ thống Trao đổi & Nhắn tin (Chat & Contact)
Hỗ trợ giao tiếp trực tiếp giữa người mua và người bán với tính năng Realtime.

### Tính năng Liên hệ (Contact API):
- Trả về thông tin số điện thoại và link Zalo trực tiếp của người đăng tin.
- Chỉ cho phép người dùng có vai trò `Tenant` truy cập.

### Tính năng Chat Realtime:
- **Kiến trúc**: Domain Chat được tách biệt hoàn toàn theo chuẩn DDD.
- **Realtime**: Sử dụng **Redis Broadcasting** và **Laravel Echo**.
- **SendMessageService**: Kiểm tra quyền hạn (phải đăng nhập qua Passport/JWT) trước khi gửi.
- **Persistence**: Tin nhắn và hội thoại được lưu trữ vĩnh viễn trong cơ sở dữ liệu.

---

## 3. Quản lý Bất động sản (Property Management)
Luồng nghiệp vụ lõi dành cho Landlord.

### Tính năng tiêu biểu:
- **Landlord tạo tin đăng**: Quy trình chuẩn DDD từ DTO -> Application Service -> Repository.
- **Trạng thái duyệt**: Tin đăng mặc định ở trạng thái `pending` (chờ duyệt).
- **Phân loại**: Hỗ trợ nhiều loại hình như `room`, `apartment`, `house`.

---

## 4. Kiểm thử & Đảm bảo chất lượng (Testing)
Hệ thống đi kèm với bộ test suite sử dụng **Pest PHP**.

- **Unit Tests**: Kiểm tra logic nghiệp vụ trong các Domain Entities.
- **Feature Tests**: Kiểm tra luồng tích hợp từ API đến Database (bao gồm cả phân quyền và auth).

---

## 5. Môi trường Vận hành (Infrastructure)
Hệ thống chạy hoàn toàn trên **Docker**.

- **PHP 8.3-FPM**: Cấu hình tối ưu với các extension cần thiết (GD, BCMath, Redis...).
- **Nginx**: Web server xử lý request.
- **MySQL 8.0**: Lưu trữ dữ liệu bền vững qua Volumes.
- **Redis**: Phục vụ Caching và Broadcasting.
- **Mailpit**: Công cụ test mail tích hợp.

---
*Tài liệu được cập nhật bởi Senior Backend Architect.*
