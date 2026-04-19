# HN-HOME API Documentation

This document lists all available API endpoints, their request/response structures, and associated frontend layouts.

---

## 🏘️ Property Domain

### 1. Create Property
- **Endpoint**: `POST /v1/properties`
- **Method**: `POST`
- **Content-Type**: `multipart/form-data`
- **Auth**: Required (`auth:api`, `role:landlord`)
- **Layout**: `Property Module (CreateProperty Page)`

#### Request Body
- `landlord_id` (int): ID of the landlord.
- `title` (string): Property title.
- `description` (string): Property description.
- `price` (numeric): Monthly price.
- `address` (string): Property address.
- `type` (string): `room`, `apartment`, or `house`.
- `images[]` (file): Array of image files (JPG, PNG, max 2MB each).

#### Example (FormData)
```json
{
  "landlord_id": 1,
  "title": "Căn hộ dịch vụ cao cấp Quận 1",
  "images": [binary_image_1.jpg, binary_image_2.png]
}
```
*Validated by `CreatePropertyRequest`: `landlord_id` (int), `title` (string, max:255), `description` (string), `price` (numeric, min:0), `address` (string), `type` (room|apartment|house).*

#### Response Body (201 Created)
```json
{
  "message": "Tạo tin đăng thành công.",
  "data": {
    "id": 1,
    "landlord_id": 1,
    "title": "Căn hộ dịch vụ cao cấp Quận 1",
    "description": "Đầy đủ tiện nghi, gần trung tâm...",
    "price": 5000000,
    "address": "123 Lê Lợi, Quận 1, TP.HCM",
    "type": "apartment",
    "status": "pending"
  }
}
```

---

## 👤 Contact & Identity Domain

### 2. View Landlord Contact
- **Endpoint**: `GET /v1/landlords/{id}/contact`
- **Auth**: Required (`auth:api`, `role:tenant`)
- **Layout**: `Property Module (Property Detail Page)`

#### Request Parameters
- `id` (path): ID of the landlord.

#### Response Body (200 OK)
```json
{
  "landlord_id": 1,
  "name": "Nguyễn Văn A",
  "phone_number": "0901234567",
  "zalo_link": "https://zalo.me/s/...",
  "zalo_direct": "https://zalo.me/0901234567"
}
```

---

## 💬 Chat Domain

### 3. Send Message
- **Endpoint**: `POST /v1/chat/messages`
- **Auth**: Required (`auth:api`, `role:landlord,tenant`)
- **Layout**: `Chat Module / Message Layout`

#### Request Body
```json
{
  "receiver_id": 2,
  "content": "Chào bạn, mình muốn hỏi về căn hộ này."
}
```

#### Response Body (201 Created)
```json
{
  "message": "Tin nhắn đã được gửi và lưu trữ vĩnh viễn.",
  "data": {
    "id": 101,
    "conversation_id": 5,
    "sender_id": 1,
    "content": "Chào bạn, mình muốn hỏi về căn hộ này.",
    "is_read": false,
    "created_at": "2026-04-19T12:00:00Z"
  }
}
```
