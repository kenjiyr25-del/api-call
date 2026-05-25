# API-CALL

Simple Laravel CRUD API project for students using Postman.

---

# Requirements

- PHP
- Composer
- Laravel Herd
- Postman
- SQLite or MySQL

---

# Setup

## 1. Create Laravel Project

```bash
composer create-project laravel/laravel api-call
```

```bash
cd api-call
```

---

## 2. Install API

```bash
php artisan install:api
```

---

## 3. Configure Database

Example for SQLite:

Create:

```txt
database/database.sqlite
```

Update `.env`

```env
DB_CONNECTION=sqlite
```

---

## 4. Create Model

```bash
php artisan make:model Student
```

Replace `app/Models/Student.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'course',
    ];
}
```

---

## 5. Create Migration

```bash
php artisan make:migration create_students_table
```

Replace migration code:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('course');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
```

Run migration:

```bash
php artisan migrate
```

---

## 6. Create Controller

```bash
php artisan make:controller StudentsController
```

Replace `app/Http/Controllers/StudentsController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    // GET all students
    public function index()
    {
        return response()
            ->json(Student::all())
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // GET single student
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()
                ->json(['message' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // POST create student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string',
        ]);

        $student = Student::create($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // PUT update student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()
                ->json(['message' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // PATCH update student
    public function patch(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()
                ->json(['message' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $id,
            'course' => 'sometimes|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // DELETE one student
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()
                ->json(['message' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $student->delete();

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // DELETE all students
    public function destroyAll()
    {
        Student::truncate();

        return response()->json([
            'message' => 'All students deleted successfully!'
        ]);
    }
}
```

---

## 7. Add Routes

Open:

```txt
routes/api.php
```

Paste:

```php
<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/students', [StudentsController::class, 'index']);

Route::get('/students/{id}', [StudentsController::class, 'show']);

Route::post('/students', [StudentsController::class, 'store']);

Route::put('/students/{id}', [StudentsController::class, 'update']);

Route::patch('/students/{id}', [StudentsController::class, 'patch']);

Route::delete('/students', [StudentsController::class, 'destroyAll']);

Route::delete('/students/{id}', [StudentsController::class, 'destroy']);
```

---

# Run Project

```bash
php artisan serve
```

API URL:

```txt
http://127.0.0.1:8000/api/students
```

or

```txt
http://api-call.test/api/students
```

---

# Postman Guide

## GET All Students

Method:

```txt
GET
```

URL:

```txt
http://127.0.0.1:8000/api/students
```

---

## GET Student By ID

Method:

```txt
GET
```

URL:

```txt
http://127.0.0.1:8000/api/students/1
```

---

## INSERT Student

Method:

```txt
POST
```

Body → Raw → JSON

```json
{
    "name": "Ken",
    "email": "ken@example.com",
    "course": "BSIT"
}
```

---

## UPDATE Student

Method:

```txt
PUT
```

URL:

```txt
http://127.0.0.1:8000/api/students/1
```

Body:

```json
{
    "name": "Ken Updated",
    "email": "kenupdated@example.com",
    "course": "BSCS"
}
```

---

## PATCH Student

Method:

```txt
PATCH
```

URL:

```txt
http://127.0.0.1:8000/api/students/1
```

Body:

```json
{
    "course": "BSIT"
}
```

---

## DELETE Student

Method:

```txt
DELETE
```

URL:

```txt
http://127.0.0.1:8000/api/students/1
```

---

## DELETE All Students

Method:

```txt
DELETE
```

URL:

```txt
http://127.0.0.1:8000/api/students
```

---

# Notes

- Always click `Send`
- Save every request in Postman
- Check database after testing
- Make sure Laravel server is running

---

# Demo Video

https://drive.google.com/file/d/1VeliwN8gMe5__rHsS1MAmFdXXWtLwXL1

---

# Author

Kenjimor Celestino