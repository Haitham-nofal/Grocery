# 📑 Authentication API & Validation Documentation

A complete reference guide for Frontend developers covering endpoints, validation rules, request/response schemas, error structures, and authentication flows.

---

## 📌 General Conventions & Headers

### Mandatory Headers (All Requests)
```http
Accept: application/json
Content-Type: application/json
```

### Authenticated Endpoints
For any route requiring Sanctum authentication:
```http
Authorization: Bearer <your_access_token>
```

### Development Environment Note (OTP Code)
* In the current development/testing environment, the verification code (OTP) is fixed to:
  ```
  1234
  ```

---

## 1️⃣ Registration (Sign Up)

### 🔹 `POST /api/auth/register`

Registers a new user and generates a registration OTP challenge.

#### Request Body
```json
{
  "name": "Ahmed Ali",
  "email": "ahmed@example.com",
  "phone": "01012345678",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "terms": true,
  "device_name": "iPhone 15",
  "channel": "email"
}
```

#### Validation Rules
| Field | Type | Requirement | Constraints & Rules |
| :--- | :--- | :--- | :--- |
| `name` | `string` | **Required** | Maximum 255 characters. |
| `email` | `string` | **Required** | Must be a valid email format, max 255 chars, unique in `users` table. |
| `phone` | `string` | **Required** | Maximum 20 characters, unique in `users` table. |
| `password` | `string` | **Required** | **Strong Password:** Minimum 8 chars, at least 1 uppercase letter, 1 lowercase letter, 1 number, and 1 special symbol. |
| `password_confirmation` | `string` | **Required** | Must exactly match the `password` field. |
| `terms` | `boolean` | **Required** | Must be accepted (`true` or `1`). |
| `device_name` | `string` | Optional | Device identifier. Defaults to `"Mobile App"` if omitted. |
| `channel` | `string` | Optional | Delivery channel for OTP: `"email"` or `"phone"`. Defaults to `"email"`. |

#### Strong Password Specifications
The password must satisfy all of the following:
* **Minimum Length:** At least 8 characters.
* **Mixed Case:** At least one uppercase letter (`A-Z`) and one lowercase letter (`a-z`).
* **Numeric Digit:** At least one number (`0-9`).
* **Special Character:** At least one symbol (e.g. `!@#$%^&*`).

*Valid Examples:* `Password123!`, `Secret2026@`, `DevPass9#`  
*Invalid Examples:* `12345678` (digits only), `abcdefgh` (lowercase only), `Password123` (missing symbol)

---

#### Success Response (`201 Created`)
```json
{
  "success": true,
  "message": "User registered successfully. Please verify the code sent to your email.",
  "data": {
    "user": {
      "id": 1,
      "name": "Ahmed Ali",
      "email": "ahmed@example.com",
      "phone": "01012345678",
      "role": "customer",
      "created_at": "2026-09-17T00:00:00.000000Z"
    },
    "verification_required": true,
    "challenge_id": "01a0ab12-e55c-7360-8752-21c275733130",
    "channel": "email",
    "destination": "a***d@example.com",
    "expires_at": "2026-09-17T00:10:00.000000Z"
  }
}
```

#### Validation Error Response (`422 Unprocessable Entity`)
```json
{
  "message": "An email address is required. (and 4 more errors)",
  "errors": {
    "name": [
      "A user name is required."
    ],
    "email": [
      "An email address is required.",
      "Enter a valid email address.",
      "This email address is already in use."
    ],
    "phone": [
      "A phone number is required.",
      "This phone number is already in use."
    ],
    "password": [
      "A password is required.",
      "The password confirmation does not match.",
      "The password field must be at least 8 characters.",
      "The password field must contain at least one uppercase and one lowercase letter.",
      "The password field must contain at least one number.",
      "The password field must contain at least one symbol."
    ],
    "terms": [
      "You must accept the policies and terms."
    ]
  }
}
```

---

## 2️⃣ Verify Registration OTP

### 🔹 `POST /api/auth/register/verify`

Verifies the OTP code submitted by the user and activates the account.

> **Important UX Flow Note:**  
> This endpoint **does NOT** issue an authentication token. Upon receiving `200 OK`, the frontend application must navigate the user to the **Login Screen (`/login`)** so they can log in using their credentials.

#### Request Body
```json
{
  "challenge_id": "01a0ab12-e55c-7360-8752-21c275733130",
  "otp": "1234"
}
```

#### Validation Rules
| Field | Type | Requirement | Constraints |
| :--- | :--- | :--- | :--- |
| `challenge_id` | `string (UUID)` | **Required** | The challenge ID received from the registration step. |
| `otp` | `string` | **Required** | The 4-digit code (use `"1234"` in dev). |

#### Success Response (`200 OK`)
```json
{
  "success": true,
  "message": "Account verified successfully. Please log in."
}
```

#### Error Response (`422 Unprocessable Entity`)
```json
{
  "message": "The verification code is invalid or has expired.",
  "errors": {
    "otp": [
      "The verification code is invalid or has expired."
    ]
  }
}
```

---

## 3️⃣ Resend Registration OTP

### 🔹 `POST /api/auth/register/resend-otp`

Requests a fresh OTP challenge if the previous one expired (TTL is 10 minutes) or was not received.

#### Request Body
```json
{
  "challenge_id": "01a0ab12-e55c-7360-8752-21c275733130"
}
```

#### Success Response (`200 OK`)
```json
{
  "success": true,
  "message": "A new verification code has been sent.",
  "data": {
    "verification_required": true,
    "challenge_id": "new-challenge-uuid-here",
    "channel": "email",
    "destination": "a***d@example.com",
    "expires_at": "2026-09-17T00:20:00.000000Z"
  }
}
```

---

## 4️⃣ User Login (Password Authentication)

### 🔹 `POST /api/auth/login`

Authenticates an existing user and returns an access token along with user profile information.

#### Request Body Options
You can authenticate using **either** `email` or `phone`:

* **Option A: Via Email**
  ```json
  {
    "email": "ahmed@example.com",
    "password": "Password123!",
    "device_name": "iPhone 15"
  }
  ```

* **Option B: Via Phone Number**
  ```json
  {
    "phone": "01012345678",
    "password": "Password123!",
    "device_name": "Chrome on Windows"
  }
  ```

#### Validation Rules
| Field | Type | Requirement | Constraints |
| :--- | :--- | :--- | :--- |
| `email` | `string` | Required without `phone` | Email address registered on the account. |
| `phone` | `string` | Required without `email` | Phone number registered on the account. |
| `password` | `string` | **Required** | User password. Max 255 chars. |
| `device_name` | `string` | **Required** | Client device identifier for Sanctum session naming. |

#### Success Response (`200 OK`)
```json
{
  "message": "Authentication successful.",
  "mfa_required": false,
  "token": "13|DSBcJgJScm5346nTa5uw2zp4E9WLJlJMC7r3QChj4bc7cbe1",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Ahmed Ali",
    "email": "ahmed@example.com",
    "phone": "01012345678",
    "role": "customer",
    "created_at": "2026-09-17T00:00:00.000000Z"
  }
}
```

#### Error Responses (`422 Unprocessable Entity`)

* **Incorrect Credentials (When logging in via Phone):**
  ```json
  {
    "message": "Invalid phone number or password. Please check your details and try again.",
    "errors": {
      "phone": [
        "Invalid phone number or password. Please check your details and try again."
      ]
    }
  }
  ```

* **Incorrect Credentials (When logging in via Email):**
  ```json
  {
    "message": "Invalid email address or password. Please check your details and try again.",
    "errors": {
      "email": [
        "Invalid email address or password. Please check your details and try again."
      ]
    }
  }
  ```

* **Unverified Account:**
  ```json
  {
    "message": "Your account is not verified yet. Please verify your account before logging in.",
    "errors": {
      "phone": [
        "Your account is not verified yet. Please verify your account before logging in."
      ]
    }
  }
  ```

---

## 5️⃣ Password Reset Flow (Forgot Password)

### Step 1: Request Reset Code (`POST /api/auth/password/forgot`)
#### Request Body
```json
{
  "email": "ahmed@example.com"
}
```
*(Alternatively, you can provide `"phone": "01012345678"`)*.

---

### Step 2: Verify Reset OTP (`POST /api/auth/password/verify-otp`)
#### Request Body
```json
{
  "challenge_id": "challenge-uuid-here",
  "otp": "1234"
}
```
#### Success Response (`200 OK`)
Returns a temporary `reset_token` required for Step 3:
```json
{
  "success": true,
  "data": {
    "challenge_id": "challenge-uuid-here",
    "reset_token": "valid-reset-token-string"
  }
}
```

---

### Step 3: Set New Password (`POST /api/auth/password/reset`)
#### Request Body
```json
{
  "challenge_id": "challenge-uuid-here",
  "reset_token": "valid-reset-token-string",
  "password": "NewStrongPassword123!",
  "password_confirmation": "NewStrongPassword123!"
}
```
* **Note:** The same **Strong Password Rules** apply here (min 8 characters, uppercase, lowercase, number, symbol).

---

## 6️⃣ Rate Limiting Policy (`429 Too Many Requests`)

To safeguard endpoints against brute-force and spamming attacks, rate limiters are enforced:

```json
{
  "message": "Too Many Attempts."
}
```

| Action / Route | Limit | Reset / Decay Window |
| :--- | :--- | :--- |
| `POST /api/auth/register` | 5 requests | 1 minute (per IP) |
| `POST /api/auth/login` | 5 requests | 1 minute (per identifier/IP) |
| `POST /api/auth/register/verify` | 5 invalid attempts | 1 minute (per challenge) |
| `POST /api/auth/register/resend-otp` | 3 requests | 1 minute (per challenge) |
| `POST /api/auth/password/forgot` | 5 requests | 1 minute (per IP) |
| `POST /api/auth/password/resend-otp` | 3 requests | 1 minute (per challenge) |
