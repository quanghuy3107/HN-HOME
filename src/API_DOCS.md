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

### 2. Search & List Properties
- **Endpoint**: `GET /v1/properties`
- **Method**: `GET`
- **Auth**: None (Public)
- **Layout**: `Property Module (Browse Houses Page)`

#### Request Query Parameters
- `keyword` (string, optional): Tìm theo tiêu đề hoặc mô tả.
- `address` (string, optional): Tìm theo địa chỉ (tỉnh/huyện).
- `min_price` (numeric, optional): Giá tối thiểu.
- `max_price` (numeric, optional): Giá tối đa.
- `per_page` (int, default: 50): Số lượng kết quả mỗi trang.

#### Response Body (200 OK)
```json
{
  "data": [
    {
      "id": 1,
      "title": "Căn hộ dịch vụ cao cấp Quận 1",
      "price": 5000000,
      "image": "http://localhost:8000/storage/uploads/properties/xyz.jpg",
      "type": "apartment"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "total": 245
  }
}
```

### 3. Property Detail
- **Endpoint**: `GET /v1/properties/{id}`
- **Method**: `GET`
- **Auth**: None (Public)
- **Layout**: `Property Module (Detail House Page)`

#### Request Parameters
- `id` (path, required): ID of the property.

#### Response Body (200 OK)
```json
{
  "data": {
    "id": 1,
    "title": "Căn hộ dịch vụ cao cấp Quận 1",
    "description": "Nội dung mô tả chi tiết...",
    "price": 5000000,
    "address": "123 Lê Lợi, Quận 1, TP.HCM",
    "type": "apartment",
    "status": "approved",
    "images": [
      { "id": 1, "url": "...", "is_primary": true }
    ],
    "owner": {
      "name": "Nguyễn Văn A",
      "email": "vana@example.com",
      "phone_number": "0901234567",
      "other_listings": [
        { "id": 2, "title": "Phòng trọ giá rẻ", "price": 2000000, "image": "..." }
      ]
    }
  }
}
```

---

## 👤 Contact & Identity Domain

### 4. View Landlord Contact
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

### 5. Send Message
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
    }
  }
}

---

## ⭐ Review & Seller Domain

### 6. Post Review for Seller
- **Endpoint**: `POST /v1/reviews`
- **Method**: `POST`
- **Auth**: Required (`auth:api`, `role:landlord,tenant`)
- **Requirement**: Phải đã có ít nhất một cuộc hội thoại (chat) giữa hai người.

#### Request Body
- `receiver_id` (int): ID của người bán/người được đánh giá.
- `rating` (int): Số sao từ 1 đến 5.
- `comment` (string, optional): Nội dung đánh giá.

#### Response Body (201 Created)
```json
{
  "message": "Gửi đánh giá thành công.",
  "data": {
    "id": 1,
    "sender_id": 2,
    "receiver_id": 1,
    "rating": 5,
    "comment": "Người bán rất nhiệt tình!",
    "created_at": "2026-04-19T12:00:00.000000Z"
  }
}
```

### 7. Get Seller Profile
- **Endpoint**: `GET /v1/sellers/{id}`
- **Method**: `GET`
- **Auth**: None (Public)

#### Response Body (200 OK)
```json
{
  "data": {
    "id": 1,
    "name": "Nguyễn Văn A",
    "email": "vana@example.com",
    "phone_number": "0901234567",
    "rating": {
      "average": 4.5,
      "count": 10
    }
  }
}
```

### 8. Get Seller Properties
- **Endpoint**: `GET /v1/sellers/{id}/properties`
- **Method**: `GET`
- **Auth**: None (Public)

#### Response Body (200 OK)
```json
{
  "data": [
    {
      "id": 1,
      "title": "Phòng trọ Quận 1",
      "price": 3000000,
      "image": "...",
      "type": "room"
    }
  ]
}
```
```
