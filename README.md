# API-CALL BY Kenji

Simple Laravel CRUD API project for students using Postman.

---

# Requirements

- PHP
- Composer
- Laravel Herd
- Postman
- SQLite or MySQL
- VSCode or VSCodium

---

# Setup

## 1. Create Laravel Project

```bash
laravel new api-call
```

```bash
code .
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
    //JJJK: Protection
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
    /**
     * Run the migrations.
     */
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

    /**
     * Reverse the migrations.
     */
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
    //JJJK: get all students
    public function index()
    {
        return response()
            ->json(Student::all())
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
     //JJJK: GET student by ID
    public function show($id)
    {   
        $student = Student::find($id);

        if(!$student){
            return response()
            ->json(['message'=> 'JJJK: Student not found'], 404)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    //JJJK: POST add new student
    public function store (Request $request)
    {
        $validated = $request -> validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string',
        ]);

        $student = Student::create($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }


    //JJJK: PUT full update
    public function update(Request $request,$id)
    {
        $student = Student::find($id);
        
        if(!$student){
            return response()
                ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request -> validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,'.$id,
            'course' => 'required|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    //JJJK: PATCH partial update
    public function patch(Request $request,$id)
    {
         $student = Student::find($id);
        
        if(!$student){
            return response()
               ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        $validated = $request -> validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $id,
            'course' => 'sometimes|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
    //JJJK: DELETE student by ID
    public function destroy($id)
    {
        $student = Student::find($id);
         if(!$student){
            return response()
               ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        $student->delete();

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
    //JJJK: DELETE all students
    public function destroyAll()
    {
       Student::truncate();

        return response()->json([
                'message'=> 'JJJK: All students deleted successfully!'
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
//get
Route::get('/students', [StudentsController::class, 'index']);
Route::get('/students/{id}', [StudentsController::class, 'show']);

//post
Route::post('/students', [StudentsController::class, 'store']);

//put
Route::put('/students/{id}', [StudentsController::class, 'update']);

//patch
Route::patch('/students/{id}', [StudentsController::class, 'patch']);

//delete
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

1
```json
{
    "name": "T1 Kenji",
    "email": "t1kenjiyr15@gmail.com",
    "course": "t1-BSIT"
}
```

2
```json
{
    "name": "T2 Kenji",
    "email": "t2kenjiyr15@gmail.com",
    "course": "t2-BSIT"
}
```

3
```json
{
    "name": "T3 Kenji",
    "email": "t3kenjiyr15@gmail.com",
    "course": "t3-BSIT"
}
```

4
```json
{
    "name": "Kenji",
    "email": "kenjiyr15@gmail.com",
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
    "name":   "modified data",
    "email":  "modifieddata@gmail.com",
    "course": "modifieddata"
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
http://127.0.0.1:8000/api/students/2
```

Body:

```json
{
    "course": "LN-BSIT"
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
http://127.0.0.1:8000/api/students/3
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

https://drive.google.com/file/d/1cbZwI2RIeem4dirY5iRqOx1Vy0UCSKMR

---

# Author

Kenjimor Celestino