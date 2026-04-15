# Employee API Documentation

## Endpoints

### 1. Create Employee
**POST** `/api/employee/create`

#### Request Parameters:
```json
{
  // Employee basic fields
  "empno": "required|string", // Employee number
  "image": "nullable|string", // Image filename
  "project": "nullable|string", // Project name
  
  // Personal data fields
  "first_name": "required|string|max:255",
  "last_name": "nullable|string|max:255",
  "birthday": "nullable|date", // YYYY-MM-DD format
  "birthday_place": "nullable|string|max:255",
  "sex": "nullable|in:male,female",
  "religion": "nullable|string|max:255",
  "marital_status": "nullable|string|max:255",
  "nationality": "nullable|string|max:255",
  "permanent_address": "nullable|string",
  "permanent_city": "nullable|string|max:255",
  "correspondence_address": "nullable|string",
  "correspondence_city": "nullable|string|max:255",
  "handphone": "nullable|string|max:255",
  "ktp": "nullable|string|max:255",
  "passport": "nullable|string|max:255",
  "npwp": "nullable|string|max:255",
  "jamsostek": "nullable|string|max:255",
  "tax": "nullable|string|max:255",
  "email": "nullable|email|max:255",
  
  // Additional details fields
  "mother_name": "nullable|string|max:255",
  "blood": "nullable|string|max:10", // Blood type
  "weight": "nullable|string|max:10", // Weight in kg
  "height": "nullable|string|max:10", // Height in cm
  "ethnic": "nullable|string|max:255",
  
  // Bank fields
  "bank_name": "nullable|string|max:255",
  "bank_address": "nullable|string",
  "bank_account": "nullable|string|max:255",
  "account_name": "nullable|string|max:255",
  "bank_code": "nullable|string|max:255"
}
```

### 2. Update Employee
**POST** `/api/employee/update`

#### Request Parameters:
Same as create, but `empno` is required and must exist in database.

### 3. Get Employee
**POST** `/api/employee/get`

#### Request Parameters:
```json
{
  "empno": "required|string"
}
```

### 4. Delete Employee
**POST** `/api/employee/delete`

#### Request Parameters:
```json
{
  "empno": "required|string"
}
```

### 5. List Employees
**GET** `/api/employee/list`

#### Query Parameters:
- `project`: Filter by project name
- `search`: Search in empno, first_name, last_name, email
- `per_page`: Number of items per page (default: 15)
- `page`: Page number

### 6. Generate Employee Number
**POST** `/api/employee/generateEmpno`

#### Request Parameters:
```json
{
  "project": "required|string" // Valid project from rollo.projects config
}
```

## Response Format

### Success Response:
```json
{
  "success": true,
  "message": "Operation successful",
  "result": {
    // Employee data with relations
  }
}
```

### Error Response:
```json
{
  "success": false,
  "message": "Error description",
  "result": null
}
```

## Employee Relations

The API returns employee data with the following relations:
- `personalData`: Personal information
- `additionalDetails`: Additional details like mother's name, blood type, etc.
- `bank`: Bank account information

## Headers Required:
- `Authorization`: Bearer token or API key
- `Content-Type`: application/json
- `Accept`: application/json